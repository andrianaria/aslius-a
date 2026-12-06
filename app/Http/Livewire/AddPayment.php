<?php

namespace App\Http\Livewire;

use App\Models\Customer;
use App\Models\DepositTransaction;
use App\Models\MasterDeposit;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\SalesOrderLog;
use App\Models\SalesRefund;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddPayment extends Component
{
    use WithFileUploads;

    public $salesOrderId; // This will store the Sales Order model
    public $proofOfPayment;
    public $amount;
    public $paymentDate;
    public $remainingAmount;
    public $salesOrderNumber;
    public $customerName;
    public $totalAmount;
    public $paymentType;
    public $payments;
    public $salesOrder;
    public $remarks;
    public $processing = false;
    public $activeTab = 'payment'; // default
    public $refundToDeposit = false;
    public $paymentFromDeposit = false;
    public $depositBalance = 0;
    public $pageStatus = 'Add Payment';

    public function mount($sales_order_id)
    {
        $this->salesOrderId = $sales_order_id;

        // Load Sales Order and Customer information
        $this->salesOrder = SalesOrder::find($this->salesOrderId);
        $customer = Customer::find($this->salesOrder->customer_id);
        $this->payments =  PaymentType::all();

        // Retrieve the total amount of the Sales Order.
        $this->totalAmount = $this->salesOrder->total_amount;

        // // Calculate the sum of all previous payments for this Sales Order.
        // $sumPayments = Payment::where('sales_order_id', $this->salesOrderId)->sum('amount');

        // Calculate the remaining amount.
        $this->remainingAmount =  $this->salesOrder->remainingBill();
        $this->depositBalance = $customer->getDepositBalance();

        $this->salesOrderNumber = $this->salesOrder->sales_order_number;
        $this->customerName = $customer->name;
        $this->paymentDate = now()->format('Y-m-d'); // Sets the payment date to today
    }

    public function render()
    {
        return view('livewire.add-payment');
    }

    protected function rules()
    {
        return [
            'proofOfPayment' => 'nullable|image|mimes:jpeg,png,gif|max:1024', // 1 MB limit
            'amount' => 'required|numeric|min:0.00',
            'paymentDate' => 'required|date',
        ];
    }

    public function savePayment()
    {
        if ($this->processing) {
            return; // Prevent further execution if the button is already processing
        }

        $this->processing = true;

        // Validation logic here
        $this->validate();
        $paymentUrl = "";

        // Check if a payment with the same date and amount already exists
        $existingPayment = Payment::where('sales_order_id', $this->salesOrderId)
            ->where('amount', $this->amount)
            ->whereDate('payment_date', $this->paymentDate)
            ->first();

        if ($existingPayment) {
            $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => "A payment with the same amount and date already exists for this sales order."]);
            $this->processing = false; // Reset after processing
            return;
        }
        // Update the remaining amount
        $this->remainingAmount = $this->salesOrder->remainingBill() - $this->amount;


        if ($this->remainingAmount <= 0) {
            // Check if all items in the sales order are fulfilled
            $unfulfilledItems = SalesOrderItem::where('sales_order_id', $this->salesOrderId)
                ->where('is_fulfilled', false)
                ->where('is_canceled', false)
                ->exists();

            if ($unfulfilledItems) {
                $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => "All sales order items must be fulfilled/pulled before making a payment"]);
                $this->processing = false;
                return;
            }
        }

        if ($this->paymentFromDeposit && $this->amount > 0) {
            // After creating SalesRefund...
            $customerId = $this->salesOrder->customer_id;

            // Check if customer already has a master deposit
            $masterDeposit = MasterDeposit::firstOrCreate(
                ['customer_id' => $customerId],
                ['total_in' => 0, 'total_out' => 0, 'balance' => 0]
            );

            if ($this->amount > $masterDeposit->balance) {
                $this->dispatchBrowserEvent('showToast', [
                    'type' => 'error',
                    'message' => 'Deposit balance is only Rp. ' . number_format($masterDeposit->balance, 0, ',', '.') . '. You cannot pay more than this.'
                ]);
                $this->processing = false;
                return;
            }

            // Update master deposit
            $masterDeposit->total_out += $this->amount;
            $masterDeposit->balance -= $this->amount;
            $masterDeposit->save();

            // Create deposit transaction
            DepositTransaction::create([
                'master_deposit_id' => $masterDeposit->id,
                'sales_order_id' => $this->salesOrderId,
                'type' => 'out',
                'source' => 'payment',
                'description' => 'Payment for SO #' . $this->salesOrder->sales_order_number,
                'amount' => $this->amount,
                'balance_after' => $masterDeposit->balance,
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::user()->id,
            ]);
        }

        // Handle file upload and save payment details to the database
        if ($this->proofOfPayment) {
            $paymentPicturePath = $this->proofOfPayment->store('payment_pictures', 'public');
            $paymentUrl = Storage::url($paymentPicturePath);
        }

        $payment = Payment::create([
            'sales_order_id' => $this->salesOrderId, // Reference to the Sales Order
            'proof_of_payment_url' => $paymentUrl, // Handle file upload
            'amount' => $this->amount,
            'is_deposit' => $this->paymentFromDeposit,
            'payment_date' => $this->paymentDate,
            'remarks' => $this->remarks,
            'payment_type_id' => $this->paymentType,
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
            'deposit_amount' => $this->paymentFromDeposit ? $this->amount : 0,
        ]);

        $this->logSalesOrder($this->salesOrderId, 'Payment added for Sales order, amount: ' . $this->amount);

        // Update the remaining amount
        $this->remainingAmount = $this->salesOrder->remainingBill();

        // Check if the remaining amount is zero and change the status
        if ($this->remainingAmount <= 0) {
            $salesOrder = SalesOrder::find($this->salesOrderId);
            $salesOrder->is_paid = true;
            $salesOrder->paid_at = $this->paymentDate;
            $salesOrder->save();
            $this->logSalesOrder($this->salesOrderId, 'Sales order is fully paid');
        }

        $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Payment is successfully added for this sales order.']);

        $this->refreshDepositBalance();
        $this->processing = false; // Reset after processing
        // return redirect()->route('sales-orders');
    }

    public function saveRefund()
    {
        if ($this->processing) {
            return; // Prevent further execution if the button is already processing
        }

        $this->processing = true;

        // Validation logic here
        $this->validate();
        $paymentUrl = "";

        // Check if a payment with the same date and amount already exists
        $existingPayment = SalesRefund::where('sales_order_id', $this->salesOrderId)
            ->where('amount', $this->amount)
            ->whereDate('refunded_at', $this->paymentDate)
            ->first();

        if ($existingPayment) {
            $this->dispatchBrowserEvent('showToast', ['type' => 'error', 'message' => "A refund with the same amount and date already exists for this sales order."]);
            $this->amount = null;
            $this->paymentDate = now();
            $this->proofOfPayment = null;
            $this->remarks = '';
            $this->refundToDeposit = false;

            $this->processing = false; // Reset after processing
            return;
        } else {
            // Update the remaining amount
            $this->remainingAmount = $this->salesOrder->remainingBill();

            // Handle file upload and save payment details to the database
            if ($this->proofOfPayment) {
                $paymentPicturePath = $this->proofOfPayment->store('payment_pictures', 'public');
                $paymentUrl = Storage::url($paymentPicturePath);
            }

            if ($this->amount) {
                // Create a new sales refund record
                $salesRefund = SalesRefund::create([
                    'sales_order_id' => $this->salesOrderId,
                    'customer_id' => $this->salesOrder->customer_id,
                    'is_refunded' => true,
                    'is_deposit' => $this->refundToDeposit,
                    'refunded_at' => $this->paymentDate,
                    'proof_of_refund_url' => $paymentUrl,
                    'amount' => $this->amount,
                    'remarks' => $this->remarks,
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                    'deposit_amount' => $this->refundToDeposit ? $this->amount : 0,
                ]);

                $this->logSalesOrder($this->salesOrderId, 'Refund added for Sales order, amount: ' . $this->amount);
            }

            if ($this->refundToDeposit && $this->amount > 0) {
                // After creating SalesRefund...
                $customerId = $this->salesOrder->customer_id;

                // Check if customer already has a master deposit
                $masterDeposit = MasterDeposit::firstOrCreate(
                    ['customer_id' => $customerId],
                    ['total_in' => 0, 'total_out' => 0, 'balance' => 0]
                );

                // Update master deposit
                $masterDeposit->total_in += $this->amount;
                $masterDeposit->balance += $this->amount;
                $masterDeposit->save();

                // Create deposit transaction
                DepositTransaction::create([
                    'master_deposit_id' => $masterDeposit->id,
                    'sales_order_id' => $this->salesOrderId,
                    'type' => 'in',
                    'source' => 'refund',
                    'description' => 'Refund from SO #' . $this->salesOrder->sales_order_number,
                    'amount' => $this->amount,
                    'balance_after' => $masterDeposit->balance,
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                ]);
            }

            $this->dispatchBrowserEvent('showToast', ['type' => 'success', 'message' => 'Refund is successfully added for this sales order.']);
            $this->amount = null;
            $this->paymentDate = now();
            $this->proofOfPayment = null;
            $this->remarks = '';
            $this->refundToDeposit = false;
            $this->processing = false; // Reset after processing
            // Update the remaining amount
            $this->remainingAmount = $this->salesOrder->remainingBill();

            $this->refreshDepositBalance();
        }
    }

    public function refreshDepositBalance()
    {
        $customer = Customer::find($this->salesOrder->customer_id);
        $this->depositBalance = $customer->getDepositBalance();
    }

    public function getPayments()
    {
        $payments = [];
        if ($this->salesOrderId) {
            $payments = Payment::where('sales_order_id', $this->salesOrderId)
                ->orderBy('payment_date', 'desc')
                ->get()
                ->map(function ($payment) {
                    return (object)[
                        'id' => $payment->id,
                        'type' => 'payment',
                        'proof_of_payment_url' => $payment->proof_of_payment_url,
                        'date' => $payment->payment_date,
                        'is_deposit' => $payment->is_deposit,
                        'amount' => $payment->amount,
                        'created_by' => optional($payment->user)->name,
                        'confirmed_by' => optional($payment->confirmedBy)->name,
                        'remarks' => $payment->remarks,
                        'deposit_amount' => $payment->deposit_amount,
                    ];
                });

            $refunds = SalesRefund::where('sales_order_id', $this->salesOrderId)
                ->orderBy('refunded_at', 'desc')
                ->get()
                ->map(function ($refund) {
                    return (object)[
                        'id' => $refund->id,
                        'type' => 'refund',
                        'proof_of_payment_url' => $refund->proof_of_refund_url,
                        'date' => $refund->refunded_at,
                        'is_deposit' => $refund->is_deposit,
                        'amount' => -1 * $refund->amount, // Make refund amount negative
                        'created_by' => optional($refund->user)->name ?? '-', // assuming creator relation
                        'confirmed_by' => '-', // if refunds aren't confirmed
                        'remarks' => $refund->remarks,
                        'deposit_amount' => $refund->deposit_amount,
                    ];
                });

            $payments = $payments->merge($refunds)->sortByDesc('date');
        }

        return $payments;
    }

    public function deleteHistoryItem($type, $id)
    {
        abort_unless(app(UserPolicy::class)->developerAccess(Auth::user()), 403);

        if ($type === 'payment') {
            $payment = Payment::where('sales_order_id', $this->salesOrderId)->findOrFail($id);
            $payment->delete();
            $this->logSalesOrder($this->salesOrderId, 'Payment deleted by developer, amount: ' . $payment->amount);
        } elseif ($type === 'refund') {
            $refund = SalesRefund::where('sales_order_id', $this->salesOrderId)->findOrFail($id);
            $refund->delete();
            $this->logSalesOrder($this->salesOrderId, 'Refund deleted by developer, amount: ' . $refund->amount);
        } else {
            abort(404);
        }

        $this->salesOrder->refresh();
        $remaining = $this->salesOrder->remainingBill();
        $latestPaymentDate = Payment::where('sales_order_id', $this->salesOrderId)
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->value('payment_date');

        $this->salesOrder->update([
            'is_paid' => $remaining <= 0,
            'is_confirmed_paid' => $remaining <= 0 ? $this->salesOrder->is_confirmed_paid : false,
            'paid_at' => $remaining <= 0 ? $latestPaymentDate : null,
            'updated_by' => Auth::id(),
        ]);

        $this->salesOrder->refresh();
        $this->remainingAmount = $this->salesOrder->remainingBill();
        $this->refreshDepositBalance();

        $this->dispatchBrowserEvent('showToast', [
            'type' => 'success',
            'message' => ucfirst($type) . ' deleted.',
        ]);
    }

    public function viewProofOfPayment($proofOfPaymentUrl)
    {
        $this->emit('openModal', $proofOfPaymentUrl);
    }

    public function payAll()
    {
        $this->amount = $this->remainingAmount;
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
