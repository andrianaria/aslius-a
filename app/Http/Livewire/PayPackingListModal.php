<?php

namespace App\Http\Livewire;

use App\Models\PackingLabel;
use Illuminate\Support\Facades\Auth;
use LivewireUI\Modal\ModalComponent;

class PayPackingListModal extends ModalComponent
{
    public $packingLabelId;
    public $packingLabel;
    public $conversionRate;
    public $totalInIDR;

    public function mount($packingLabelId)
    {
        $this->packingLabelId = $packingLabelId;
        $this->packingLabel = PackingLabel::find($packingLabelId);
        $this->conversionRate = $this->packingLabel->conversion_rate ?? 16000; // Default conversion rate
        $this->calculateTotalInIDR();
    }

    public function updatedConversionRate()
    {
        $this->calculateTotalInIDR();
    }

    public function calculateTotalInIDR()
    {
        $this->totalInIDR = $this->packingLabel->total_cogs * $this->conversionRate;
    }

    public function markAsPaid()
    {
        $this->packingLabel->update([
            'is_paid' => true,
            'paid_at' => now(),
            'conversion_rate' => $this->conversionRate,
            'total_price_in_idr' => $this->totalInIDR,
            'paid_by' => Auth::user()->id,
        ]);

        foreach ($this->packingLabel->packingLabelItems as $item) {
            $item->update([
                'subtotal_cogs_in_idr' => $item->subtotal_cogs * $this->conversionRate,
                'total_tax_in_idr' => $item->total_tax * $this->conversionRate,
                'total_cogs_in_idr' => $item->total_cogs * $this->conversionRate,
                'total_us_price_in_idr' => $item->total_us_price * $this->conversionRate,
            ]);
        }

        $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Packing List marked as paid.']);
        $this->emit('closeModal');
    }

    public function render()
    {
        return view('livewire.pay-packing-list-modal');
    }
}
