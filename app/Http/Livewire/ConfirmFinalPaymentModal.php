<?php

namespace App\Http\Livewire;

use Livewire\WithFileUploads;
use App\Models\SalesOrder;
use App\Models\SalesOrderLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use LivewireUI\Modal\ModalComponent;

class ConfirmFinalPaymentModal extends ModalComponent
{
    use WithFileUploads;

    public $salesOrderId;
    public $proofOfPayment;
    public $pageStatus = 'Confirm Final Payment';

    protected $rules = [
        'proofOfPayment' => 'nullable|image|max:2048', // Adjusting max file size to 2MB
    ];

    public function mount($salesOrderId)
    {
        $this->salesOrderId = $salesOrderId;
    }

    public function render()
    {
        return view('livewire.confirm-final-payment-modal');
    }

    public function confirmPayment()
    {
        $this->validate();

        // Retrieve the payment record
        $salesOrder = SalesOrder::findOrFail($this->salesOrderId);
        $payment = $salesOrder->payments()->orderBy('created_at', 'desc')->first();

        // Handle file upload if provided
        if ($this->proofOfPayment) {
            $path = $this->proofOfPayment->store('payment_pictures', 'public');
            $payment->proof_of_payment_url = Storage::url($path);
        }

        // Mark the payment as confirmed
        $salesOrder->is_confirmed_paid = true;
        $payment->confirmed_at = now();
        $payment->confirmed_by = auth()->user()->id;
        $payment->save();
        $salesOrder->save();

        $this->logSalesOrder($salesOrder->id, 'Final Payment with id: ' . $payment->id . ' is confirmed');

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
