<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class VendorBalanceExport implements FromCollection, WithHeadings, WithStrictNullComparison
{
    public function __construct(private readonly Collection $vendors)
    {
    }

    public function headings(): array
    {
        return ['Vendor', 'Opening', 'Purchases', 'Payments', 'Balance'];
    }

    public function collection(): Collection
    {
        return $this->vendors->map(function ($v) {
            return [
                $v->name,
                (float)$v->opening_total,
                (float)$v->purchase_total,
                (float)$v->paid_total,
                (float)$v->ledger_balance,
            ];
        });
    }
}
