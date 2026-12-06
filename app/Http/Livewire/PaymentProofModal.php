<?php

namespace App\Http\Livewire;

use LivewireUI\Modal\ModalComponent;

class PaymentProofModal extends ModalComponent
{
    public $isOpen = false;
    public $proofOfPaymentUrl;

    public function render()
    {
        return view('livewire.payment-proof-modal');
    }
}
