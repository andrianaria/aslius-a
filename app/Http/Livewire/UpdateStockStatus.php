<?php

namespace App\Http\Livewire;

use App\Models\Stock;
use App\Models\StockMovementLog;
use Illuminate\Support\Facades\Auth;
use LivewireUI\Modal\ModalComponent;

class UpdateStockStatus extends ModalComponent
{
    public $quantity;
    public $status = 'broken';
    public $warehouseId = 1;
    public $productId;
    public $usStock = 0;
    public $jktStock = 0;

    // Initialize the component
    public function mount($productId, $usStock = 0, $jktStock = 0)
    {
        $this->productId = $productId;
        $this->usStock = $usStock;
        $this->jktStock = $jktStock;
        $this->warehouseId = $this->usStock > 0 ? 1 : 2;
    }

    public function render()
    {
        return view('livewire.update-stock-status');
    }

    public function updatedQuantity()
    {
        $this->validate([
            'quantity' => 'required|numeric|min:0.01|max:' . $this->getAvailableStock(),
        ]);
    }

    public function updateStockStatus()
    {
        $this->validate([
            'quantity' => 'required|numeric|min:0.01|max:' . $this->getAvailableStock(),
            'warehouseId' => 'required|in:1,2',
            'status' => 'required|in:lost,broken,expired,entry_mistake',
        ]);

        $stock = Stock::where('product_id', $this->productId)
            ->where('warehouse_id', $this->warehouseId)
            ->first();

        if ($stock) {
            $stockField = match ($this->status) {
                'lost' => 'stock_lost',
                'broken' => 'stock_broken',
                'entry_mistake' => 'stock_rejected',
                default => 'stock_expired',
            };

            $statusLabel = match ($this->status) {
                'lost' => 'lost',
                'broken' => 'damaged',
                'entry_mistake' => 'entry mistake',
                default => 'expired',
            };

            $stock->$stockField += $this->quantity;
            $stock->stock_in_hand -= $this->quantity;

            $stock->save();

            StockMovementLog::create([
                'warehouse_id' => $stock->warehouse_id,
                'destination_warehouse_id' => $stock->warehouse_id,
                'product_id' => $stock->product_id,
                'quantity' => $this->quantity,
                'status' => $this->status,
                'remarks' => 'Stock marked as ' . $statusLabel . ' from ' . $stock->warehouse->name,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            $this->close();
            return;
        }

        $this->addError('warehouseId', 'Stock record for the selected warehouse was not found.');
    }

    public function close()
    {
        $this->emit('stockStatusUpdated');
        $this->closeModal();
    }

    public function getAvailableStock()
    {
        return $this->warehouseId == 1 ? $this->usStock : $this->jktStock;
    }
}
