<?php

namespace App\Http\Livewire;

use Livewire\WithFileUploads;
use App\Models\Payment;
use App\Models\SalesOrderLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use LivewireUI\Modal\ModalComponent;

class ConfirmPaymentModal extends ModalComponent
{
    use WithFileUploads;

    public $paymentId;
    public $proofOfPayment;
    public $pageStatus = 'Confirm Down Payment';

    protected $rules = [
        'proofOfPayment' => 'nullable|image|max:2048', // Adjusting max file size to 2MB
    ];

    public function mount($paymentId)
    {
        $this->paymentId = $paymentId;
    }

    public function render()
    {
        return view('livewire.confirm-payment-modal');
    }

    public function confirmPayment()
    {
        $this->validate();

        // Retrieve the payment record
        $payment = Payment::findOrFail($this->paymentId);

        // Handle file upload if provided
        if ($this->proofOfPayment) {
            $path = $this->proofOfPayment->store('payment_pictures', 'public');
            $payment->proof_of_payment_url = Storage::url($path);
        }

        // Mark the payment as confirmed
        $payment->is_confirmed = true;
        $payment->confirmed_at = now();
        $payment->confirmed_by = auth()->user()->id;
        $payment->save();

        $this->logSalesOrder($payment->sales_order_id, 'Payment with id:' . $payment->id . ' for this sales order is confirmed');

        // Emit an event for the frontend to react, e.g., show a success message, refresh a table, etc.
        $this->emit('paymentConfirmed');

        // Close the modal
        $this->closeModal();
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
