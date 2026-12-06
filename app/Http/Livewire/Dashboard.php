<?php

namespace App\Http\Livewire;

use App\Models\Payment;
use App\Models\SalesOrder;
use App\Models\SalesRefund;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    public $startDate;
    public $endDate;
    protected $revenue = 0;
    protected $salesRefund = 0;
    protected $totalReceivables = 0;
    protected $inventoryValueUS = 0;
    protected $inventoryValueJKT = 0;

    public function mount()
    {
        // Set default date
        $this->startDate = now()->firstOfMonth()->format('Y-m-d');
        $this->endDate = now()->endOfMonth()->format('Y-m-d');
    }
    public function render()
    {
        $this->getData();

        return view('livewire.dashboard', [
            'revenue' => $this->revenue,
            'salesRefund' => $this->salesRefund,
            'totalReceivables' => $this->totalReceivables,
            'inventoryValueUS' => $this->inventoryValueUS,
            'inventoryValueJKT' => $this->inventoryValueJKT,
        ]);
    }

    public function getData()
    {
        $startDate = $this->startDate;
        $endDate = $this->endDate;
        $this->revenue = SalesOrder::where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate)
            ->where('is_canceled', false)
            ->sum('total_amount');

        $this->salesRefund = SalesRefund::where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate)
            ->sum('amount');

        $totalUnpaidSalesOrders = SalesOrder::where('is_paid', false)
            ->where('is_canceled', false)
            ->sum('total_amount');

        $totalPayments = Payment::whereIn('sales_order_id', function ($query) {
            $query->select('id')
                ->from('sales_orders')
                ->where('is_paid', false)
                ->where('is_canceled', false);
        })->sum('amount');

        $this->inventoryValueUS = Stock::where('warehouse_id', 1)
            ->join('products', 'stocks.product_id', '=', 'products.id')
            ->sum(DB::raw('stock_in_hand * price_ig'));

        $this->inventoryValueJKT = Stock::where('warehouse_id', 2)
            ->join('products', 'stocks.product_id', '=', 'products.id')
            ->sum(DB::raw('stock_in_hand * price_ig'));

        $this->totalReceivables = $totalUnpaidSalesOrders - $totalPayments;
    }
}
