<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;

Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// Serve uploaded public-disk files even when the hosting environment cannot create
// Laravel's public/storage symbolic link (common on Windows/shared hosting).
Route::get('/media/{path}', function (string $path) {
    $disk = Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    return response()->file($disk->path($path), [
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('path', '.*')->name('public.media');

Route::middleware('auth')->group(function () {

    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'updatePassword'])->name('password.update');

    Route::get('/user-rights/{id}', [\App\Http\Controllers\UserRightsController::class, 'edit'])->name('user-rights.edit');
    Route::post('/user-rights/{id}', [\App\Http\Controllers\UserRightsController::class, 'update'])->name('user-rights.update');

    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', function () {
        $todaySalesData = \App\Models\Sale::whereDate('invoice_date', today())->where('status','confirmed');
        $todayGross    = $todaySalesData->sum('grand_total');
        $todayReturns  = \App\Models\SaleReturn::whereDate('return_date', today())->where('status','approved')->sum('refund_amount');
        $todayNetSales = (float)$todayGross - (float)$todayReturns;

        $todayCash     = (float) $todaySalesData->sum('by_cash');
        $todayCard     = (float) $todaySalesData->sum('by_card');
        $todayBank     = (float) $todaySalesData->sum('by_bank');
        $todayInsurance= (float) $todaySalesData->sum('by_insurance');
        $todayGift     = (float) $todaySalesData->sum('by_gift');
        $todayBalance  = (float) $todaySalesData->sum('balance_amount'); // Amount still due
        $todayCollected = $todayCash + $todayCard + $todayBank + $todayInsurance + $todayGift;
        $todayRevenue = $todayCollected - (float) $todayReturns;

        $monthSalesData = \App\Models\Sale::whereMonth('invoice_date', now()->month)->whereYear('invoice_date', now()->year)->where('status','confirmed');
        $monthGross    = $monthSalesData->sum('grand_total');
        $monthReturns  = \App\Models\SaleReturn::whereMonth('return_date', now()->month)->whereYear('return_date', now()->year)->where('status','approved')->sum('refund_amount');
        $monthNetSales = (float)$monthGross - (float)$monthReturns;

        $monthCash     = (float) $monthSalesData->sum('by_cash');
        $monthCard     = (float) $monthSalesData->sum('by_card');
        $monthBank     = (float) $monthSalesData->sum('by_bank');
        $monthInsurance= (float) $monthSalesData->sum('by_insurance');
        $monthGift     = (float) $monthSalesData->sum('by_gift');
        $monthBalance  = (float) $monthSalesData->sum('balance_amount'); // Amount still due
        $monthCollected = $monthCash + $monthCard + $monthBank + $monthInsurance + $monthGift;
        $monthRevenue = $monthCollected - (float) $monthReturns;

        $lowStockCount = \App\Models\BranchProductStock::whereColumn('quantity','<=','reorder_level')->count();
        $pendingLabJobs= \App\Models\LabJob::whereNot('status','delivered')->count();
        $pendingOrders = \App\Models\Sale::where('order_type','sales_order')->whereNotIn('job_status',['delivered','cancelled'])->count();
        $recentSales   = \App\Models\Sale::with('customer')->where('status','confirmed')->latest('invoice_date')->take(10)->get();

        // Charts Data
        $salesTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayLabel = now()->subDays($i)->format('D');
            $total = \App\Models\Sale::whereDate('invoice_date', $date)->where('status','confirmed')->sum('grand_total');
            $salesTrend[] = ['label' => $dayLabel, 'total' => (float)$total];
        }

        $categoryData = \App\Models\SaleItem::query()
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('product_categories', 'products.product_category_id', '=', 'product_categories.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'confirmed')
            ->selectRaw('product_categories.name as label, SUM(sale_items.line_total) as total')
            ->groupBy('product_categories.name')
            ->get();

        return view('dashboard.index', compact(
            'todayRevenue','monthRevenue','lowStockCount','pendingLabJobs','pendingOrders','recentSales',
            'todayCash','todayCard','todayBank','todayInsurance','todayGift','todayBalance','todayReturns','todayCollected',
            'monthCash','monthCard','monthBank','monthInsurance','monthGift','monthBalance','monthReturns','monthCollected',
            'salesTrend', 'categoryData'
        ));
    })->name('dashboard');

    // Customers
    Route::resource('customers', \App\Http\Controllers\CustomerController::class)->only(['index','create','store']);
    Route::get('customers/{customer}/ledger', [\App\Http\Controllers\PartyAccountingController::class,'customerLedger'])->name('party.customer.ledger');
    Route::get('customers/{id}/ledger/export', [\App\Http\Controllers\PartyAccountingController::class,'export'])->defaults('type','customer')->name('party.customer.export');
    Route::get('customers/purchase-history', [\App\Http\Controllers\CustomerController::class,'purchaseHistory'])->name('customers.purchase-history');
    Route::get('customers/balance',          [\App\Http\Controllers\CustomerController::class,'balance'])->name('customers.balance');
    Route::get('customers/reminders',        [\App\Http\Controllers\CustomerController::class,'reminders'])->name('customers.reminders');
    Route::get('customers/search',           [\App\Http\Controllers\CustomerController::class,'search'])->name('customers.search');
    Route::get('customers/lookup-by-phone',  [\App\Http\Controllers\CustomerController::class,'lookupByPhone'])->name('customers.lookup-by-phone');
    Route::get('customers/search-products',  [\App\Http\Controllers\CustomerController::class,'searchProducts'])->name('products.search');

    // Products / Inventory
      Route::get('products/import-template', [\App\Http\Controllers\ProductController::class, 'downloadImportTemplate'])->name('products.import-template');
      Route::post('products/import-csv', [\App\Http\Controllers\ProductController::class, 'importCsv'])->name('products.import-csv');
    Route::resource('products',          \App\Http\Controllers\ProductController::class)->only(['index','create','store','edit','update','destroy']);
    Route::resource('product-categories',\App\Http\Controllers\ProductCategoryController::class)->only(['index','store']);
    Route::resource('brands',            \App\Http\Controllers\BrandController::class)->only(['index','store']);

    // Branches & Employees
    Route::resource('branches',  \App\Http\Controllers\BranchController::class)->only(['index','create','store']);
    Route::resource('employees', \App\Http\Controllers\EmployeeController::class);
    Route::get('employees/accounts',  [\App\Http\Controllers\EmployeeController::class,'accounts'])->name('employees.accounts');
    Route::get('employees/attendance',[\App\Http\Controllers\EmployeeController::class,'attendance'])->name('employees.attendance');
    Route::get('employees/leave',     [\App\Http\Controllers\EmployeeController::class,'leave'])->name('employees.leave');
    Route::get('employees/payroll',   [\App\Http\Controllers\EmployeeController::class,'payroll'])->name('employees.payroll');

    // Prescriptions
    Route::resource('prescriptions', \App\Http\Controllers\PrescriptionController::class)->only(['index','create','store']);
    Route::get('prescriptions/{prescription}/print', [\App\Http\Controllers\PrescriptionController::class, 'print'])->name('prescriptions.print');
    Route::get('prescriptions/history', [\App\Http\Controllers\PrescriptionController::class, 'history'])->name('prescriptions.history');
    Route::get('prescriptions/pd-measurements',    fn() => view('prescriptions.pd-measurements'))->name('prescriptions.pd-measurements');
    Route::get('prescriptions/lens-recommendations',fn() => view('prescriptions.lens-recommendations'))->name('prescriptions.lens-recommendations');

    // Lab Jobs
    Route::resource('lab-jobs', \App\Http\Controllers\LabJobController::class)->only(['index','create','store','update']);
    Route::post('lab-jobs/bulk-update', [\App\Http\Controllers\LabJobController::class, 'bulkUpdate'])->name('lab-jobs.bulk-update');
    Route::get('lab-jobs/assignments', fn() => view('lab-jobs.assignments'))->name('lab-jobs.assignments');
    Route::get('lab-jobs/status',      fn() => view('lab-jobs.status'))->name('lab-jobs.status');

    // Sales / POS
    Route::get('sales/pos',                [\App\Http\Controllers\SaleController::class,'pos'])->name('sales.pos');
    Route::get('sales/customer-history',   [\App\Http\Controllers\SaleController::class,'customerHistory'])->name('sales.customer-history');
    Route::get('sales/customer-prescriptions', [\App\Http\Controllers\SaleController::class,'customerPrescriptions'])->name('sales.customer-prescriptions');
    Route::get('sales/history',            [\App\Http\Controllers\SaleController::class,'history'])->name('sales.history');
    Route::get('sales/delivery',           [\App\Http\Controllers\SaleController::class,'delivery'])->name('sales.delivery');
    Route::get('sales/returns',            [\App\Http\Controllers\SaleController::class,'returns'])->name('sales.returns');
    Route::get('sales/returns/create',     [\App\Http\Controllers\SaleController::class,'createReturn'])->name('sales.returns.create');
    Route::post('sales/returns',           [\App\Http\Controllers\SaleController::class,'storeReturn'])->name('sales.returns.store');
    Route::get('sales/returns/{saleReturn}/print', [\App\Http\Controllers\SaleController::class,'printReturn'])->name('sales.returns.print');
    Route::get('sales/cancellation',       [\App\Http\Controllers\SaleController::class,'cancellation'])->name('sales.cancellation');
    Route::get('sales/orders/create',      [\App\Http\Controllers\SaleController::class,'createOrder'])->name('sales.orders.create');
    Route::post('sales/orders',            [\App\Http\Controllers\SaleController::class,'storeOrder'])->name('sales.orders.store');
    Route::get('sales/orders/{sale}/load', [\App\Http\Controllers\SaleController::class,'loadPendingOrder'])->name('sales.orders.load');
    Route::get('sales/orders/{sale}/print',[\App\Http\Controllers\SaleController::class,'printOrder'])->name('sales.orders.print');
    Route::get('sales/orders/{sale}/whatsapp',[\App\Http\Controllers\SaleController::class,'sendWhatsApp'])->name('sales.orders.whatsapp');
    Route::get('sales/orders/{sale}/collection', [\App\Http\Controllers\SaleController::class,'collection'])->name('sales.orders.collection');
    Route::post('sales/orders/{sale}/collection', [\App\Http\Controllers\SaleController::class,'storeCollection'])->name('sales.orders.collection.store');
    Route::post('sales/orders/{sale}/cancel', [\App\Http\Controllers\SaleController::class,'cancel'])->name('sales.orders.cancel');
    Route::get('sales/orders/{sale}',      [\App\Http\Controllers\SaleController::class,'showOrder'])->name('sales.orders.show');
    Route::delete('sales/orders/{sale}',   [\App\Http\Controllers\SaleController::class,'destroy'])->name('sales.orders.destroy');
    Route::resource('sales',               \App\Http\Controllers\SaleController::class)->only(['index']);

    // Reports
    Route::get('reports/daily-sales',       [\App\Http\Controllers\ReportController::class,'dailySales'])->name('reports.daily-sales');
    Route::get('reports/monthly-sales',     [\App\Http\Controllers\ReportController::class,'monthlySales'])->name('reports.monthly-sales');
    Route::get('reports/product-sales',     [\App\Http\Controllers\ReportController::class,'productSales'])->name('reports.product-sales');
    Route::get('reports/customer-purchases',[\App\Http\Controllers\ReportController::class,'customerPurchases'])->name('reports.customer-purchases');
    Route::get('reports/stock',             [\App\Http\Controllers\ReportController::class,'stock'])->name('reports.stock');
    Route::get('reports/profit-loss',       [\App\Http\Controllers\ReportController::class,'profitLoss'])->name('reports.profit-loss');
    Route::get('reports/balance-sheet',     [\App\Http\Controllers\ReportController::class,'balanceSheet'])->name('reports.balance-sheet');
    Route::get('reports/stock-detailed',    [\App\Http\Controllers\ReportController::class,'stockDetailed'])->name('reports.stock-detailed');
    Route::get('reports/stock-detailed/export', [\App\Http\Controllers\ReportController::class,'stockDetailedExport'])->name('reports.stock-detailed.export');
    Route::get('reports/low-stock',         [\App\Http\Controllers\ReportController::class,'lowStock'])->name('reports.low-stock');
    Route::get('reports/purchases',         [\App\Http\Controllers\ReportController::class,'purchases'])->name('reports.purchases');
    Route::get('reports/vendor-balance',    [\App\Http\Controllers\ReportController::class,'vendorBalance'])->name('reports.vendor-balance');
    Route::get('reports/vendor-balance/export', [\App\Http\Controllers\ReportController::class,'vendorBalanceExport'])->name('reports.vendor-balance.export');
    Route::get('reports/vendor-ledger',     [\App\Http\Controllers\ReportController::class,'vendorLedger'])->name('reports.vendor-ledger');
    Route::get('reports/profit',            [\App\Http\Controllers\ReportController::class,'profit'])->name('reports.profit');
    Route::get('reports/pending-orders',    [\App\Http\Controllers\ReportController::class,'pendingOrders'])->name('reports.pending-orders');
    Route::get('reports/sales-returns',     [\App\Http\Controllers\ReportController::class,'salesReturns'])->name('reports.sales-returns');
    Route::get('financial-reports/{report}/export', [\App\Http\Controllers\FinancialReportController::class,'export'])->name('financial-reports.export');
    Route::get('financial-reports/{report}/print', [\App\Http\Controllers\FinancialReportController::class,'print'])->name('financial-reports.print');
    Route::get('financial-reports/{report}', [\App\Http\Controllers\FinancialReportController::class,'index'])->name('financial-reports.show');

    // Sales Reports (New)
    Route::prefix('reports/sales')->name('reports.sales.')->group(function () {
        Route::get('/register',        [\App\Http\Controllers\SalesReportController::class, 'register'])->name('register');
        Route::get('/daily-details',   [\App\Http\Controllers\SalesReportController::class, 'dailyDetails'])->name('daily-details');
        // Sales Summary uses the compact sales-and-collection report layout.
        Route::get('/summary',         [\App\Http\Controllers\ReportController::class, 'dailySales'])->name('summary');
        Route::get('/items',           [\App\Http\Controllers\SalesReportController::class, 'items'])->name('items');
        Route::get('/collections',     [\App\Http\Controllers\SalesReportController::class, 'collections'])->name('collections');
        Route::get('/outstanding',     [\App\Http\Controllers\SalesReportController::class, 'outstanding'])->name('outstanding');
        Route::get('/item-collections',[\App\Http\Controllers\SalesReportController::class, 'itemCollections'])->name('item-collections');
        Route::get('/by-salesman',     [\App\Http\Controllers\SalesReportController::class, 'bySalesman'])->name('by-salesman');
        Route::get('/brands',          [\App\Http\Controllers\SalesReportController::class, 'brands'])->name('brands');
        Route::get('/categories',      [\App\Http\Controllers\SalesReportController::class, 'categories'])->name('categories');
    });

    // Inventory
    Route::get('inventory/products/search', [\App\Http\Controllers\InventorySearchController::class, 'search'])->name('inventory.products.search');
    Route::get('inventory/transfers',       [\App\Http\Controllers\StockTransferController::class, 'index'])->name('inventory.transfers.index');
    Route::get('inventory/transfers/out',   [\App\Http\Controllers\StockTransferController::class, 'createOut'])->name('inventory.transfers.create_out');
    Route::post('inventory/transfers/out',  [\App\Http\Controllers\StockTransferController::class, 'storeOut'])->name('inventory.transfers.store_out');
    Route::post('inventory/transfers/out/barcode-print',  [\App\Http\Controllers\StockTransferController::class, 'barcodePrintOut'])->name('inventory.transfers.out.barcode-print');
    Route::get('inventory/transfers/in',    [\App\Http\Controllers\StockTransferController::class, 'createIn'])->name('inventory.transfers.create_in');
    Route::get('inventory/transfers/{transfer}/items', [\App\Http\Controllers\StockTransferController::class, 'getItems'])->name('inventory.transfers.items');
    Route::get('inventory/transfers/{transfer}', [\App\Http\Controllers\StockTransferController::class, 'show'])->name('inventory.transfers.show');
    Route::get('inventory/transfers/{transfer}/print', [\App\Http\Controllers\StockTransferController::class, 'print'])->name('inventory.transfers.print');
    Route::post('inventory/transfers/{transfer}/receive', [\App\Http\Controllers\StockTransferController::class, 'receive'])->name('inventory.transfers.receive');
    
    Route::get('inventory/barcode',        [\App\Http\Controllers\InventoryController::class,'barcode'])->name('inventory.barcode');
    Route::get('inventory/adjustments',    [\App\Http\Controllers\InventoryController::class,'adjustments'])->name('inventory.adjustments');
    Route::post('inventory/adjustments',   [\App\Http\Controllers\InventoryController::class,'saveAdjustment'])->name('inventory.adjustments.save');
    Route::post('inventory/adjustments/import', [\App\Http\Controllers\InventoryController::class,'importOpening'])->name('inventory.adjustments.import');
    Route::get('inventory/transfer',       [\App\Http\Controllers\InventoryController::class,'transfer'])->name('inventory.transfer');
    Route::post('inventory/transfer',      [\App\Http\Controllers\InventoryController::class,'saveTransfer'])->name('inventory.transfer.save');
    Route::get('inventory/opening',        [\App\Http\Controllers\InventoryController::class,'opening'])->name('inventory.opening');
    Route::post('inventory/opening',       [\App\Http\Controllers\InventoryController::class,'saveOpening'])->name('inventory.opening.save');
    Route::post('inventory/opening/import', [\App\Http\Controllers\InventoryController::class,'importOpening'])->name('inventory.opening.import');

    // Suppliers
    Route::resource('suppliers', \App\Http\Controllers\SupplierController::class)->only(['index','create','store','destroy']);
    Route::get('suppliers/{supplier}/ledger', [\App\Http\Controllers\PartyAccountingController::class,'supplierLedger'])->name('party.supplier.ledger');
    Route::get('suppliers/{id}/ledger/export', [\App\Http\Controllers\PartyAccountingController::class,'export'])->defaults('type','supplier')->name('party.supplier.export');
    Route::get('suppliers/payments', fn() => view('suppliers.payments'))->name('suppliers.payments');
    Route::get('suppliers/balance',  fn() => view('suppliers.balance'))->name('suppliers.balance');
    Route::get('reports/party-aging/{type}', [\App\Http\Controllers\PartyAccountingController::class,'aging'])->name('reports.party-aging');
    Route::post('party-allocations/{payment}', [\App\Http\Controllers\PartyAccountingController::class,'allocate'])->name('party.allocations.store');
    Route::get('party-transactions/{transaction}', [\App\Http\Controllers\PartyAccountingController::class,'transaction'])->name('party.transactions.show');

    // Purchases
    Route::get('purchases/last-rate', [\App\Http\Controllers\PurchaseController::class, 'getLastRate'])->name('purchases.last-rate');
    Route::get('purchases/search', [\App\Http\Controllers\PurchaseController::class, 'search'])->name('purchases.search');
    Route::get('purchases/{purchase}/items', [\App\Http\Controllers\PurchaseController::class, 'getItems'])->name('purchases.items');
    Route::resource('purchases', \App\Http\Controllers\PurchaseController::class)->only(['index','create','store','show','edit','update']);

    // Accounting
    Route::resource('expenses', \App\Http\Controllers\ExpenseController::class)->only(['index','create','store']);
    Route::get('payment-vouchers/report', [\App\Http\Controllers\PaymentVoucherController::class, 'report'])->name('payment-vouchers.report');
    Route::get('payment-vouchers/{payment_voucher}/print', [\App\Http\Controllers\PaymentVoucherController::class, 'print'])->name('payment-vouchers.print');
    Route::resource('payment-vouchers', \App\Http\Controllers\PaymentVoucherController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::get('vouchers', [\App\Http\Controllers\VoucherController::class,'index'])->name('vouchers.index');
    Route::get('vouchers/create', [\App\Http\Controllers\VoucherController::class,'create'])->name('vouchers.create');
    Route::post('vouchers', [\App\Http\Controllers\VoucherController::class,'store'])->name('vouchers.store');
    Route::get('vouchers/{voucher}/edit', [\App\Http\Controllers\VoucherController::class,'edit'])->name('vouchers.edit');
    Route::put('vouchers/{voucher}', [\App\Http\Controllers\VoucherController::class,'update'])->name('vouchers.update');
    Route::get('vouchers/{voucher}/print', [\App\Http\Controllers\VoucherController::class,'print'])->name('vouchers.print');
    Route::post('vouchers/{voucher}/submit', [\App\Http\Controllers\VoucherController::class,'submit'])->name('vouchers.submit');
    Route::post('vouchers/{voucher}/approve', [\App\Http\Controllers\VoucherController::class,'approve'])->name('vouchers.approve');
    Route::post('vouchers/{voucher}/reject', [\App\Http\Controllers\VoucherController::class,'reject'])->name('vouchers.reject');
    Route::post('vouchers/{voucher}/post', [\App\Http\Controllers\VoucherController::class,'post'])->name('vouchers.post');
    Route::post('vouchers/{voucher}/reverse', [\App\Http\Controllers\VoucherController::class,'reverse'])->name('vouchers.reverse');
    Route::get('vouchers/{voucher}', [\App\Http\Controllers\VoucherController::class,'show'])->name('vouchers.show');
    Route::get('accounts/chart',             [\App\Http\Controllers\AccountController::class, 'chart'])->name('accounts.chart');
    Route::get('accounts/{account}/ledger',  [\App\Http\Controllers\AccountController::class, 'ledger'])->name('accounts.ledger');
    Route::patch('accounts/{account}/toggle', [\App\Http\Controllers\AccountController::class, 'toggle'])->name('accounts.toggle');
    Route::get('accounts/journal-entries', [\App\Http\Controllers\JournalEntryController::class,'index'])->name('accounts.journal-entries');
    Route::get('accounts/journal-entries/create', [\App\Http\Controllers\JournalEntryController::class,'create'])->name('accounts.journal-entries.create');
    Route::post('accounts/journal-entries', [\App\Http\Controllers\JournalEntryController::class,'store'])->name('accounts.journal-entries.store');
    Route::get('accounts/journal-entries/{journalEntry}', [\App\Http\Controllers\JournalEntryController::class,'show'])->name('accounts.journal-entries.show');
    Route::get('accounts/banks',             [\App\Http\Controllers\AccountController::class, 'banks'])->name('accounts.banks');
    Route::get('accounts/bank-reconciliation', [\App\Http\Controllers\CardReconciliationController::class, 'index'])->name('accounts.bank-reconciliation');
    Route::resource('card-reconciliations', \App\Http\Controllers\CardReconciliationController::class)->only(['index','create','store','show','destroy']);
    Route::get('accounts/petty-cash',        fn() => view('accounts.simple-placeholder',['title'=>'Petty Cash']))->name('accounts.petty-cash');
    Route::get('cash-bank', [\App\Http\Controllers\CashBankController::class,'index'])->name('cash-bank.index');
    Route::get('accounting/category-mappings', [\App\Http\Controllers\CategoryAccountMappingController::class,'index'])->name('accounting.category-mappings');
    Route::post('accounting/category-mappings', [\App\Http\Controllers\CategoryAccountMappingController::class,'store'])->name('accounting.category-mappings.store');
    Route::get('cash-bank/create', [\App\Http\Controllers\CashBankController::class,'create'])->name('cash-bank.create');
    Route::post('cash-bank', [\App\Http\Controllers\CashBankController::class,'store'])->name('cash-bank.store');
    Route::get('cash-bank/book/{type}', [\App\Http\Controllers\CashBankController::class,'book'])->name('cash-bank.book');
    Route::get('cash-bank/statements', [\App\Http\Controllers\CashBankController::class,'statements'])->name('cash-bank.statements');
    Route::get('cash-bank/statements/{statement}', [\App\Http\Controllers\CashBankController::class,'statement'])->name('cash-bank.statement');
    Route::post('cash-bank/statements/import', [\App\Http\Controllers\CashBankController::class,'importStatement'])->name('cash-bank.statements.import');
    Route::post('cash-bank/statements/{statement}/reconcile', [\App\Http\Controllers\CashBankController::class,'reconcile'])->name('cash-bank.reconcile');
    Route::post('cash-bank/statement-lines/{line}/match', [\App\Http\Controllers\CashBankController::class,'match'])->name('cash-bank.match');
    Route::get('petty-cash', [\App\Http\Controllers\PettyCashController::class,'index'])->name('petty-cash.index');
    Route::get('petty-cash/create', [\App\Http\Controllers\PettyCashController::class,'create'])->name('petty-cash.create');
    Route::post('petty-cash', [\App\Http\Controllers\PettyCashController::class,'store'])->name('petty-cash.store');
    Route::post('petty-cash/accounts', [\App\Http\Controllers\PettyCashController::class,'createAccount'])->name('petty-cash.accounts.store');
    Route::post('petty-cash/{pettyCash}/count', [\App\Http\Controllers\PettyCashController::class,'count'])->name('petty-cash.count');
    Route::resource('accounts',              \App\Http\Controllers\AccountController::class);
    Route::get('financial-years', [\App\Http\Controllers\FinancialYearController::class,'index'])->name('financial-years.index');
    Route::post('financial-years', [\App\Http\Controllers\FinancialYearController::class,'store'])->name('financial-years.store');

    // Branches
    Route::get('branches/stock',    fn() => view('branches.stock'))->name('branches.stock');
    Route::get('branches/transfer', fn() => view('branches.transfer'))->name('branches.transfer');

     // Barcode
    Route::get('barcode/setup', [\App\Http\Controllers\BarcodeController::class, 'index'])->name('barcode.setup');
    Route::post('barcode/setup', [\App\Http\Controllers\BarcodeController::class, 'store'])->name('barcode.setup.store');
    Route::put('barcode/setup/{barcodeLabel}', [\App\Http\Controllers\BarcodeController::class, 'update'])->name('barcode.setup.update');
    Route::delete('barcode/setup/{barcodeLabel}', [\App\Http\Controllers\BarcodeController::class, 'destroy'])->name('barcode.setup.destroy');
    Route::get('barcode/preview/{barcodeLabel}', [\App\Http\Controllers\BarcodeController::class, 'preview'])->name('barcode.preview');
    Route::get('barcode/print/{id}', [\App\Http\Controllers\BarcodeController::class, 'print'])->name('barcode.print');
    Route::get('barcode/generate', fn() => view('barcode.index',['title'=>'Generate Barcode']))->name('barcode.generate');
    Route::get('barcode/check',    fn() => view('barcode.index',['title'=>'Barcode Inventory Check']))->name('barcode.check');


    // Notifications
    Route::get('notifications/whatsapp',fn() => view('notifications.index',['title'=>'WhatsApp']))->name('notifications.whatsapp');
    Route::get('notifications/sms',     fn() => view('notifications.index',['title'=>'SMS Alerts']))->name('notifications.sms');
    Route::get('notifications/email',   fn() => view('notifications.index',['title'=>'Email Notifications']))->name('notifications.email');

    // Settings
    Route::get('settings/company',   fn() => view('settings.company'))->name('settings.company');
    Route::post('settings/company',  [\App\Http\Controllers\SettingController::class,'saveCompany'])->name('settings.company.save');
    Route::get('settings/currency',  [\App\Http\Controllers\SettingController::class,'currency'])->name('settings.currency');
    Route::post('settings/currency', [\App\Http\Controllers\SettingController::class,'saveCurrency'])->name('settings.currency.save');
    Route::get('settings/tax',       fn() => view('settings.tax'))->name('settings.tax');
    Route::post('settings/tax',      [\App\Http\Controllers\SettingController::class,'saveTax'])->name('settings.tax.save');
    Route::get('settings/invoices',  [\App\Http\Controllers\SettingController::class,'invoices'])->name('settings.invoices');
    Route::post('settings/invoices', [\App\Http\Controllers\SettingController::class,'saveInvoices'])->name('settings.invoices.save');
    Route::get('settings/backup',    [\App\Http\Controllers\SettingController::class,'backup'])->name('settings.backup');
    Route::post('settings/backup',   [\App\Http\Controllers\SettingController::class,'runBackup'])->name('settings.backup.run');
    Route::get('settings/logs',      fn() => view('settings.index',['title'=>'System Logs']))->name('settings.logs');

    // Extras
    Route::get('search/global', [\App\Http\Controllers\SearchController::class, 'global'])->name('search.global');
    Route::get('doctors',     fn() => view('doctors.index'))->name('doctors.index');
    Route::get('eye-tests',   fn() => view('eye-tests.index'))->name('eye-tests.index');
});
