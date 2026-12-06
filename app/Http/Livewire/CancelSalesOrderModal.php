<?php

namespace App\Http\Livewire;

use App\Models\DepositTransaction;
use App\Models\MasterDeposit;
use App\Models\Product;
use App\Models\PullingStock;
use App\Models\SalesOrder;
use App\Models\SalesOrderLog;
use App\Models\SalesRefund;
use App\Models\Stock;
use App\Models\StockMovementLog;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use LivewireUI\Modal\ModalComponent;

class CancelSalesOrderModal extends ModalComponent
{
    use WithFileUploads;

    public $reason;
    public $refundAmount;
    public $proofOfPayment;
    public $paidAmount;
    public $isPaid;
    public $orderId;
    public $customerId;
    public $refundToDeposit = false;
    public $pageStatus = 'Cancel Order';

    protected $rules = [
        'reason' => 'nullable|string|max:255',
        'refundAmount' => 'nullable|numeric|min:0',
        'proofOfPayment' => 'nullable|image|max:1024', // Example rule for file upload
    ];


    public function render()
    {
        $this->refundAmount = $this->paidAmount;
        return view('livewire.cancel-sales-order-modal');
    }

    public function cancelOrder()
    {
        abort_unless($this->canCancelOrder(), 403);

        $this->validate(); // Validate input based on the defined rules
        $paymentUrl = "";

        // Start a database transaction for atomicity

        if ($this->proofOfPayment) {
            $paymentPicturePath = $this->proofOfPayment->store('refund_pictures', 'public');
            $paymentUrl = Storage::url($paymentPicturePath);
        }

        if ($this->refundAmount) {
            // Create a new sales refund record
            $salesRefund = SalesRefund::create([
                'sales_order_id' => $this->orderId,
                'customer_id' => $this->customerId,
                'is_refunded' => true,
                'is_deposit' => $this->refundToDeposit,
                'refunded_at' => now(),
                'proof_of_refund_url' => $paymentUrl,
                'amount' => $this->refundAmount,
                'remarks' => $this->reason,
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::user()->id,
                'deposit_amount' => $this->refundToDeposit ? $this->refundAmount : 0,
            ]);

            if ($this->refundToDeposit && $this->refundAmount > 0) {
                // After creating SalesRefund...
                $customerId = $this->customerId;
                $salesOrder = SalesOrder::find($this->orderId);

                // Check if customer already has a master deposit
                $masterDeposit = MasterDeposit::firstOrCreate(
                    ['customer_id' => $customerId],
                    ['total_in' => 0, 'total_out' => 0, 'balance' => 0]
                );

                // Update master deposit
                $masterDeposit->total_in += $this->refundAmount;
                $masterDeposit->balance += $this->refundAmount;
                $masterDeposit->save();

                // Create deposit transaction
                DepositTransaction::create([
                    'master_deposit_id' => $masterDeposit->id,
                    'sales_order_id' => $salesOrder->id,
                    'type' => 'in',
                    'source' => 'refund',
                    'description' => 'Refund Cancel from SO #' . $salesOrder->sales_order_number,
                    'amount' => $this->refundAmount,
                    'balance_after' => $masterDeposit->balance,
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                ]);
            }
        }

        // Update the sales order with cancellation details
        $order =  SalesOrder::where('id', $this->orderId)->first();

        // Additional logic or actions after cancellation
        // check if the stock already fulfilled, and cancel the stock booked

        foreach ($order->salesOrderItems as $existingItem) {
            if ($existingItem->stock_fulfilled > 0) {
                $productID = $existingItem->product_id;
                $product = Product::where('id', $productID)->first();
                $stockFulfilled = $existingItem->stock_fulfilled;

                // Find the Stock record based on the product ID
                $stock = Stock::where('product_id', $productID)->where('warehouse_id', 2)->first();

                // Update stock_booked and return stock in hand
                if ($stock) {
                    $stock->stock_in_hand += $stockFulfilled;
                    if ($stock->stock_booked > 0) {
                        $stock->stock_booked -= $stockFulfilled;
                    }
                    $stock->save();
                }
                //Update existing item
                $existingItem->stock_fulfilled = 0;
                $existingItem->is_fulfilled = false;
                $existingItem->save();

                //Add stock
                $remarks = 'Stock ' . $product->name . ' are canceled from order : ' . $order->sales_order_number . ' and ' . $stockFulfilled . ' pcs will be returned to Stock ';

                StockMovementLog::create([
                    'warehouse_id' => 2,
                    'destination_warehouse_id' => 2,
                    'product_id' => $productID, // Use the product ID for one of the items
                    'quantity' => $stockFulfilled, // Calculate total quantity
                    'status' => 'canceled',
                    'remarks' => $remarks,
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                ]);

                $pullingStocks = PullingStock::where('sales_order_item_id', $existingItem->id)->get();
                // dd($pullingStocks);
                foreach ($pullingStocks as $pullingStock) {
                    $pullingStock->update(['sales_order_item_id' => null]);
                }
            }
        }

        $order->update([
            'is_canceled' => true,
            'canceled_at' => now(),
            'canceled_reason' => $this->reason,
            'updated_by' => Auth::user()->id,
        ]);

        $this->logSalesOrder($order->id, 'Sales order is canceled with reason: ' . $this->reason);

        // Close the modal after processing
        $this->emit('cancelOrder');
        $this->closeModal();
    }

    public function canCancelOrder()
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        return (new UserPolicy())->isFinance($user);
    }

    private function logSalesOrder($salesOrderId, $description)
    {
        SalesOrderLog::create([
            'sales_order_id' => $salesOrderId,
            'description' => $description,
            'status' => $this->pageStatus,
            'user_id' => Auth::id(),
        ]);
    }
}
