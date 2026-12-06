<?php

namespace App\Http\Livewire;

use App\Models\Payment;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class DevSalesOrderList extends Component
{
    use \App\Support\RemembersFilters;
    use WithPagination;

    public $search = '';

    public $sortBy = 'id';

    public $sortDirection = 'desc';

    public function render()
    {
        $orders = SalesOrder::query()
            ->with(['customer:id,name', 'event:id,name'])
            ->withCount('payments')
            ->withMax('payments', 'payment_date')
            ->where('sales_order_number', 'like', '%'.$this->search.'%')
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(config('settings.pagination'));

        return view('livewire.dev-sales-order-list', [
            'orders' => $orders,
        ]);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function toggleCanceled($orderId)
    {
        $order = SalesOrder::findOrFail($orderId);

        $payload = [
            'is_canceled' => ! $order->is_canceled,
            'updated_by' => Auth::id(),
        ];

        if ($payload['is_canceled']) {
            $payload['canceled_at'] = $order->canceled_at ?? now();
        } else {
            $payload['canceled_at'] = null;
            $payload['canceled_reason'] = null;
        }

        $order->update($payload);

        $this->dispatchBrowserEvent('showToast', [
            'type' => 'success',
            'message' => $payload['is_canceled']
                ? 'Sales order marked as canceled.'
                : 'Sales order cancel status removed.',
        ]);
    }

    public function togglePaid($orderId)
    {
        $order = SalesOrder::findOrFail($orderId);

        $payload = [
            'is_paid' => ! $order->is_paid,
            'updated_by' => Auth::id(),
        ];

        if ($payload['is_paid']) {
            $payload['is_confirmed_paid'] = true;
            $payload['paid_at'] = $order->paid_at ?? now();
        } else {
            $payload['is_confirmed_paid'] = false;
            $payload['paid_at'] = null;
        }

        $order->update($payload);

        $this->dispatchBrowserEvent('showToast', [
            'type' => 'success',
            'message' => $payload['is_paid']
                ? 'Sales order marked as paid.'
                : 'Sales order paid status removed.',
        ]);
    }

    public function deleteLastPayment($orderId)
    {
        $order = SalesOrder::findOrFail($orderId);
        $payment = Payment::where('sales_order_id', $order->id)
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->first();

        if (! $payment) {
            $this->dispatchBrowserEvent('showToast', [
                'type' => 'error',
                'message' => 'No payment found for this sales order.',
            ]);

            return;
        }

        DB::transaction(function () use ($payment) {
            $payment->delete();
        });

        $this->dispatchBrowserEvent('showToast', [
            'type' => 'success',
            'message' => 'Last payment deleted.',
        ]);
    }
}
