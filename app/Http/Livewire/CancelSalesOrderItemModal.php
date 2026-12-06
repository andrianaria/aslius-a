<?php

namespace App\Http\Livewire;

use App\Models\JktReceiving;
use App\Models\PullingStock;
use App\Models\SalesOrderItem;
use App\Models\SalesOrderItemLog;
use App\Models\SalesOrderItemPullStock;
use App\Models\Stock;
use App\Models\StockMovementLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use LivewireUI\Modal\ModalComponent;

class CancelSalesOrderItemModal extends ModalComponent
{

    public $reason = '';
    public $orderId;
    public $itemId;
    public $productName;

    protected $rules = [
        'reason' => 'nullable|string|max:255',
    ];


    public function render()
    {
        return view('livewire.cancel-sales-order-item-modal');
    }

    public function cancelItem()
    {
        $this->validate(); // Validate input based on the defined rules

        // Update the sales order with cancellation details
        $item =  SalesOrderItem::where('id', $this->itemId)->first();
        $item->is_canceled = true;
        $item->cancel_reason = $this->reason;
        if ($item->stock_fulfilled > 0) {
            $pulls = SalesOrderItemPullStock::where('sales_order_item_id', $item->id)->get();
            $totalPulled = $item->stock_fulfilled;

            foreach ($pulls as $pull) {
                if ($pull->jkt_receiving_id) {
                    $jktReceiving = JktReceiving::find($pull->jkt_receiving_id);
                    if ($jktReceiving) {
                        $jktReceiving->is_pulled = false;
                        $jktReceiving->save();
                    }

                    // Delete PullingStock
                    if ($pull->pulling_stock_id) {
                        PullingStock::where('id', $pull->pulling_stock_id)->delete();
                    }

                    // Delete SalesOrderItemPullStock
                    $pull->delete();
                }
            }

            // Update stock levels
            $stock = Stock::where('product_id', $item->product_id)
                ->where('warehouse_id', 2)
                ->first();

            if ($stock) {
                $stock->stock_in_hand += $totalPulled;
                $stock->stock_booked -= $totalPulled;
                $stock->save();
            }

            StockMovementLog::create([
                'warehouse_id' => 2,
                'destination_warehouse_id' => 2,
                'product_id' => $item->product_id,
                'quantity' => $totalPulled,
                'status' => 'stock_reversed',
                'remarks' => 'Stock reversed for canceled order: ' . $item->salesOrder->sales_order_number . ' for product ' . $item->product->name,
            ]);

            // Reset item fulfillment
            $item->stock_fulfilled = 0;
            $item->is_fulfilled = false;
        }
        $item->save();

        SalesOrderItemLog::create([
            'sales_order_id' => $this->orderId,
            'sales_order_item_id' => $item->id,
            'product_id' => $item->product_id, // Use the product ID for one of the items
            'action' => 'canceled',
            'reason' => $this->reason,
            'user_id' => Auth::user()->id,
        ]);

        // Recalculate total_amount for the sales order
        $salesOrder = $item->salesOrder;

        // 1. Sum item totals where is_canceled = false
        $itemTotal = $salesOrder->salesOrderItems()
            ->where('is_canceled', false)
            ->sum(DB::raw('price * quantity'));

        // 2. Add shipping and insurance
        $shipping = $salesOrder->shipping_price ?? 0;
        $insurance = $salesOrder->insurance ?? 0;

        $salesOrder->total_amount = $itemTotal + $shipping + $insurance;
        $salesOrder->save();


        // Close the modal after processing
        $this->emit('cancelItem');
        $this->closeModal();
    }
}
