    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Auth\LoginController;
    use App\Http\Livewire\AddPayment;
    use App\Http\Livewire\BrandCreate;
    use App\Http\Livewire\BrandList;
    use App\Http\Livewire\CategoryCreate;
    use App\Http\Livewire\CategoryList;
    use App\Http\Livewire\CogsInput;
    use App\Http\Livewire\ConfirmDownPayment;
    use App\Http\Livewire\CreateEvent;
    use App\Http\Livewire\CreatePackingLabel;
    use App\Http\Livewire\CreatePurchaseOrder;
    use App\Http\Livewire\CreateSalesOrder;
    use App\Http\Livewire\CustomerList;
    use App\Http\Livewire\CustomerCreate;
    use App\Http\Livewire\Dashboard;
    use App\Http\Livewire\DepositTransactionsReport;
    use App\Http\Livewire\DevSalesOrderList;
    use App\Http\Livewire\ProductCreate;
    use App\Http\Livewire\ProductList;
    use App\Http\Livewire\EventForm;
    use App\Http\Livewire\ItemFulfilmentReport;
    use App\Http\Livewire\ItemSalesReport;
    use App\Http\Livewire\SalesReport;
    use App\Http\Livewire\OutstandingItemReport;
    use App\Http\Livewire\JktReceiving;
    use App\Http\Livewire\PackingLabelList;
    use App\Http\Livewire\PackingListCogsReport;
    use App\Http\Livewire\PackingListCogsReportDetail;
    use App\Http\Livewire\PaymentRefundReport;
    use App\Http\Livewire\ProcessJktReceiving;
    use App\Http\Livewire\ProfitLossReport;
    use App\Http\Livewire\PullingStockProcess;
    use App\Http\Livewire\PurchaseOrderList;
    use App\Http\Livewire\SalesOrderList;
    use App\Http\Livewire\StockList;
    use App\Http\Livewire\StockMovementLogList;
    use App\Http\Livewire\SupplierCreate;
    use App\Http\Livewire\SupplierList;
    use App\Http\Livewire\TeamMemberList;
    use App\Http\Livewire\TeamMemberManager;
    use App\Http\Livewire\UsStockReport;
    use App\Policies\UserPolicy;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;

    /*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

    Route::view('/login', 'login')->name('login');

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::middleware([
        'auth:sanctum',
        config('jetstream.auth_session'),
        'verified'
    ])->group(function () {
        Route::get('/', function () {
            return redirect('/dashboard');
        });

        Route::get('/dashboard', Dashboard::class)->name('dashboard');

        // Define a closure to check if the user is an admin
        $isAdmin = function (Request $request, $next) {
            $user = Auth::user();
            $userPolicy = new UserPolicy();

            // If the user is not an admin, redirect to the home page
            if (!$userPolicy->isAdmin($user)) {
                return redirect('/');
            }

            // If the user is an admin, proceed to the next middleware
            return $next($request);
        };

        // Define a closure to check if the user is an admin
        $isMasterAdmin = function (Request $request, $next) {
            $user = Auth::user();
            $userPolicy = new UserPolicy();

            // If the user is not an admin, redirect to the home page
            if (!$userPolicy->isMasterAdmin($user)) {
                return redirect('/');
            }

            // If the user is an admin, proceed to the next middleware
            return $next($request);
        };

        $notWarehouse = function (Request $request, $next) {
            $user = Auth::user();
            $userPolicy = new UserPolicy();

            // If the user is not an admin, redirect to the home page
            if (!$userPolicy->notWarehouse($user)) {
                return redirect('/');
            }

            // If the user is an admin, proceed to the next middleware
            return $next($request);
        };

        $notFinance = function (Request $request, $next) {
            $user = Auth::user();
            $userPolicy = new UserPolicy();

            // If the user is not an admin, redirect to the home page
            if (!$userPolicy->notFinance($user)) {
                return redirect('/');
            }

            // If the user is an admin, proceed to the next middleware
            return $next($request);
        };

        $staffAccess = function (Request $request, $next) {
            $user = Auth::user();
            $userPolicy = new UserPolicy();

            // If the user is not an admin, redirect to the home page
            if (!$userPolicy->staffAccess($user)) {
                return redirect('/');
            }

            // If the user is an admin, proceed to the next middleware
            return $next($request);
        };

        $financeAccess = function (Request $request, $next) {
            $user = Auth::user();
            $userPolicy = new UserPolicy();

            // If the user is not an admin, redirect to the home page
            if (!$userPolicy->financeAccess($user)) {
                return redirect('/');
            }

            // If the user is an admin, proceed to the next middleware
            return $next($request);
        };

        $warehouseAccess = function (Request $request, $next) {
            $user = Auth::user();
            $userPolicy = new UserPolicy();

            // If the user is not an admin, redirect to the home page
            if (!$userPolicy->warehouseAccess($user)) {
                return redirect('/');
            }

            // If the user is an admin, proceed to the next middleware
            return $next($request);
        };

        $developerAccess = function (Request $request, $next) {
            $user = Auth::user();
            $userPolicy = new UserPolicy();

            if (!$userPolicy->developerAccess($user)) {
                return redirect('/');
            }

            return $next($request);
        };


        Route::group(['middleware' => ['auth', $isMasterAdmin]], function () {
            Route::get('/products/create/{productId?}', ProductCreate::class)->name('products.create');
        });

        Route::group(['middleware' => ['auth', $isAdmin]], function () {
            Route::get('/users/create/{userId?}', TeamMemberManager::class)->name('users.create');
            Route::get('/users', TeamMemberList::class)->name('master.user');
            Route::get('/item-fulfilment-report',  ItemFulfilmentReport::class)->name('item-fulfilment-report');
            // Route::get('/cogs-input', CogsInput::class)->name('cogs-input');
            Route::get('/us-stock-report', UsStockReport::class)->name('us-stock-report');
            Route::get('/packing-list-cogs-report', PackingListCogsReport::class)->name('packing-list-cogs-report');
            Route::get('/packing-labels/cogs-report/{id}', PackingListCogsReportDetail::class)->name('packing-labels.cogs-report');
            Route::get('/profit-loss-report', ProfitLossReport::class)->name('profit-loss-report');
            Route::get('/sales-report', SalesReport::class)->name('sales-report');
        });

        Route::group(['middleware' => ['auth', $notFinance]], function () {

            Route::get('/products', ProductList::class)->name('master.item');

            Route::get('/categories/create/{categoryId?}', CategoryCreate::class)->name('categories.create');
            Route::get('/categories', CategoryList::class)->name('master.category');

            Route::get('/brands/create/{brandId?}', BrandCreate::class)->name('brands.create');
            Route::get('/brands', BrandList::class)->name('master.brand');

            Route::get('/stocks', StockList::class)->name('stocks');
            Route::get('/stock-logs', StockMovementLogList::class)->name('stock-logs');
        });

        Route::group(['middleware' => ['auth', $staffAccess]], function () {
            Route::get('/suppliers/create/{supplierId?}', SupplierCreate::class)->name('suppliers.create');
            Route::get('/suppliers', SupplierList::class)->name('master.suppliers');

            Route::get('/packing-labels/create/{packingLabelId?}', CreatePackingLabel::class)->name('packing-labels.create');
            Route::get('/packing-labels', PackingLabelList::class)->name('packing-labels');
            Route::get('packing-labels/print-label/{packingLabelId}', [PackingLabelList::class, 'printLabel'])->name('packing-labels.print-label');

            Route::get('/purchase-orders', PurchaseOrderList::class)->name('purchase-orders');
            Route::get('/purchase-orders/create/{order_id?}', CreatePurchaseOrder::class)->name('purchase-orders.create');

            Route::get('/outstanding-report', OutstandingItemReport::class)->name('outstanding-report');
        });

        Route::group(['middleware' => ['auth', $financeAccess]], function () {
            Route::get('/confirm-down-payment', ConfirmDownPayment::class)->name('confirm-down-payment');
            Route::get('/item-sales-report', ItemSalesReport::class)->name('item-sales-report');
            Route::get('/payment-refund-report', PaymentRefundReport::class)->name('payment-refund-report');
        });

        Route::group(['middleware' => ['auth', $warehouseAccess]], function () {
            Route::get('/jkt-receivings', JktReceiving::class)->name('jkt-receivings');
            Route::get('/jkt-receivings/{packingLabelId?}', ProcessJktReceiving::class)->name('jkt-receivings.process');
        });

        Route::group(['middleware' => ['auth', $notFinance]], function () {
            Route::get('/pulling-stocks', PullingStockProcess::class)->name('pulling-stocks');
        });

        Route::group(['middleware' => ['auth', $notWarehouse]], function () {
            Route::get('/customers/create/{customerId?}', CustomerCreate::class)->name('customers.create');
            Route::get('/customers', CustomerList::class)->name('master.customer');

            Route::get('/events/create/{event_id?}', CreateEvent::class)->name('events.create');
            Route::get('/events', EventForm::class)->name('events');

            Route::get('/sales-orders/create/{event_id?}/{order_id?}', CreateSalesOrder::class)->name('sales-orders.create');
            Route::get('/sales-orders/payment/{sales_order_id?}', AddPayment::class)->name('sales-orders.payment');
            Route::get('sales-orders/print-label/{salesOrderId}', [SalesOrderList::class, 'printLabel'])->name('sales-orders.print-label');
            Route::get('/sales-orders/{event_id?}', SalesOrderList::class)->name('sales-orders');

            Route::get('/deposit-transactions-report', DepositTransactionsReport::class)->name('deposit-transactions-report');
        });

        Route::group(['middleware' => ['auth', $developerAccess]], function () {
            Route::get('/dev/sales-orders', DevSalesOrderList::class)->name('dev.sales-orders');
        });
    });
