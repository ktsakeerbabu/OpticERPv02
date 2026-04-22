<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Supplier;
use App\Models\PaymentVoucher;
use App\Models\Purchase;

$s = Supplier::find(2);
if ($s) {
    echo "Supplier: " . $s->name . " (ID: " . $s->id . ")\n";
    echo "Opening Balance: " . $s->opening_balance . "\n";
    echo "Current Balance (Field): " . $s->current_balance . "\n";
    
    $purchases = Purchase::where('supplier_id', $s->id)->whereIn('status', ['confirmed', 'posted'])->sum('net_amount');
    $payments = PaymentVoucher::where('pay_to_supplier_id', $s->id)->where('status', 'posted')->sum('net_amount');
    
    $calculated = $s->opening_balance + $purchases - $payments;
    echo "Total Purchases: " . $purchases . "\n";
    echo "Total Payments: " . $payments . "\n";
    echo "Calculated Balance: " . $calculated . "\n";
} else {
    echo "Supplier ID 2 not found.\n";
}
