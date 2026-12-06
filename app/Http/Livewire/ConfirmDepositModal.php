<?php

namespace App\Http\Livewire;

use App\Models\Customer;
use App\Models\DepositTransaction;
use App\Models\MasterDeposit;
use Livewire\WithFileUploads;
use App\Models\Payment;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use LivewireUI\Modal\ModalComponent;

class ConfirmDepositModal extends ModalComponent
{
    use WithFileUploads;

    public $customer;
    public $totalAmount;
    public $remainingPayment;
    public $depositBalance;


    public function mount($customerId, $totalAmount)
    {
        $this->customer = Customer::findOrFail($customerId);
        $this->depositBalance = $this->customer->getDepositBalance();
        $this->totalAmount = $totalAmount;
        $this->remainingPayment = $totalAmount - $this->depositBalance;
    }

    public function render()
    {
        return view('livewire.confirm-deposit-modal');
    }

    public function confirmPayment()
    {

        // Emit an event for the frontend to react,and then emit addDeposit
        $this->emit('depositConfirmed');

        // Close the modal
        $this->closeModal();
    }
}
