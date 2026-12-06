<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\PackingLabel;
use App\Models\PackingLabelItem;
use Illuminate\Support\Facades\Auth;

class PackingListCogsReportDetail extends Component
{
    public $packingLabel;
    public $packingLabelId;
    public $items = [];
    public $subtotal_cogs = 0;
    public $total_tax = 0;
    public $total_cogs = 0;
    public $conversion_rate = 0;
    public $total_cogs_in_idr = 0;
    public $access = true;


    public function mount($id)
    {
        $this->packingLabelId = $id;
        $this->packingLabel = PackingLabel::findOrFail($id);
        $this->conversion_rate = $this->packingLabel->conversion_rate;
        $this->subtotal_cogs = $this->packingLabel->subtotal_cogs;
        $this->total_tax = $this->packingLabel->total_tax;
        $this->total_cogs = $this->packingLabel->total_cogs;

        $this->items = $this->packingLabel->packingLabelItems->map(function ($item) {
            $product = $item->product;
            $us_price_tag = $product->price;
            $subtotal_cogs = $item->subtotal_cogs;
            $total_tax = $item->total_tax;
            $total_cogs = $item->total_cogs;

            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'upc' => $product->upc,
                'category' => $product->category->name,
                'brand' => $product->brand->name,
                'name' => $product->name,
                'color' => $product->color,
                'size' => $product->size,
                'quantity' => $item->quantity,
                'box' => $item->box,
                'us_price_tag' => $us_price_tag,
                'subtotal_cogs' => $subtotal_cogs ?? 0,
                'total_tax' => $total_tax ?? 0,
                'total_cogs' => $total_cogs ?? 0,
            ];
        })->toArray();

        $this->calculateTotalCogs();
    }

    public function updatedItems($value, $name)
    {
        list($index, $field) = explode('.', $name);
        $item = $this->items[$index];


        if ($value && $value != '') {
            if ($field === 'subtotal_cogs' || $field === 'total_tax') {
                // Recalculate the total_cogs for the item
                $this->items[$index]['total_cogs'] = (int)$this->items[$index]['subtotal_cogs'] + $this->items[$index]['total_tax'];

                // Optionally, you can also update the total COGS for the entire packing label
                $this->calculateTotalCogs();

                PackingLabelItem::where('id', $item['id'])
                    ->update([
                        $field => $value,
                        'total_cogs' => $this->items[$index]['total_cogs'], // Save total_cogs if updated
                    ]);
            }
        }
    }

    public function calculateTotalCogs()
    {
        $this->subtotal_cogs = array_sum(array_column($this->items, 'subtotal_cogs'));
        $this->total_tax = array_sum(array_column($this->items, 'total_tax'));
        $this->total_cogs = array_sum(array_column($this->items, 'total_cogs'));
        $this->calculateTotalIDR();
    }


    public function calculateTotalIDR()
    {
        $this->total_cogs_in_idr = $this->total_cogs * $this->conversion_rate;
        $this->packingLabel->update([
            'conversion_rate' => $this->conversion_rate,
            'total_price_in_idr' => $this->total_cogs_in_idr,
        ]);
    }

    public function markAsPaid()
    {
        $this->packingLabel->update([
            'is_paid' => true,
            'paid_at' => now(),
            'paid_by' => Auth::user()->id,
        ]);

        $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Packing List marked as paid.']);
    }

    public function render()
    {
        return view('livewire.packing-list-cogs-report-detail');
    }
}
