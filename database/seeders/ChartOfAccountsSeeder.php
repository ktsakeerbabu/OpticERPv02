<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Account;
use App\Models\Expense;
use App\Models\Branch;

class ChartOfAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coa = [
            [
                'name' => 'Assets',
                'code' => '1000',
                'type' => 'asset',
                'children' => [
                    [
                        'name' => 'Current Assets',
                        'code' => '1100',
                        'type' => 'asset',
                        'subtype' => 'Current Asset',
                        'children' => [
                            ['name' => 'Cash', 'code' => '1110', 'type' => 'asset', 'subtype' => 'Current Asset'],
                            ['name' => 'Bank Accounts', 'code' => '1120', 'type' => 'asset', 'subtype' => 'Current Asset'],
                            ['name' => 'Accounts Receivable', 'code' => '1130', 'type' => 'asset', 'subtype' => 'Current Asset'],
                        ]
                    ],
                    [
                        'name' => 'Fixed Assets',
                        'code' => '1200',
                        'type' => 'asset',
                        'subtype' => 'Fixed Asset',
                    ]
                ]
            ],
            [
                'name' => 'Liabilities',
                'code' => '2000',
                'type' => 'liability',
                'children' => [
                    [
                        'name' => 'Current Liabilities',
                        'code' => '2100',
                        'type' => 'liability',
                        'subtype' => 'Current Liability',
                        'children' => [
                            ['name' => 'Accounts Payable', 'code' => '2110', 'type' => 'liability', 'subtype' => 'Current Liability'],
                            ['name' => 'Short-Term Loans', 'code' => '2120', 'type' => 'liability', 'subtype' => 'Current Liability'],
                        ]
                    ]
                ]
            ],
            [
                'name' => 'Equity',
                'code' => '3000',
                'type' => 'equity',
                'children' => [
                    ['name' => 'Owner’s Equity', 'code' => '3100', 'type' => 'equity'],
                    ['name' => 'Retained Earnings', 'code' => '3200', 'type' => 'equity'],
                ]
            ],
            [
                'name' => 'Revenue',
                'code' => '4000',
                'type' => 'revenue',
                'children' => [
                    ['name' => 'Sales Revenue', 'code' => '4100', 'type' => 'revenue'],
                    ['name' => 'Service Income', 'code' => '4200', 'type' => 'revenue'],
                ]
            ],
            [
                'name' => 'Expenses',
                'code' => '5000',
                'type' => 'expense',
                'children' => [
                    ['name' => 'Cost of Goods Sold', 'code' => '5100', 'type' => 'expense'],
                    [
                        'name' => 'Operating Expenses',
                        'code' => '5200',
                        'type' => 'expense',
                        'children' => [
                            ['name' => 'Salaries', 'code' => '5210', 'type' => 'expense'],
                            ['name' => 'Rent', 'code' => '5220', 'type' => 'expense'],
                            ['name' => 'Utilities', 'code' => '5230', 'type' => 'expense'],
                        ]
                    ]
                ]
            ],
        ];

        foreach ($coa as $accountData) {
            $this->createAccountRecursive($accountData);
        }

        $this->seedSampleExpenses();
    }

    private function seedSampleExpenses()
    {
        $branch = Branch::where('code', 'MAIN')->first();
        $rentAccount = Account::where('code', '5220')->first();
        $utilitiesAccount = Account::where('code', '5230')->first();

        if ($branch && $rentAccount && $utilitiesAccount) {
            Expense::create([
                'branch_id' => $branch->id,
                'account_id' => $rentAccount->id,
                'amount' => 5000,
                'description' => 'Monthly Office Rent',
                'expense_date' => now()->startOfMonth(),
            ]);

            Expense::create([
                'branch_id' => $branch->id,
                'account_id' => $utilitiesAccount->id,
                'amount' => 450,
                'description' => 'Electricity and Water',
                'expense_date' => now()->subDays(5),
            ]);
        }
    }

    private function createAccountRecursive(array $data, $parentId = null)
    {
        $children = $data['children'] ?? [];
        unset($data['children']);
        
        $data['parent_id'] = $parentId;
        $data['is_system'] = true; // These are base system accounts

        $account = Account::create($data);

        foreach ($children as $childData) {
            $this->createAccountRecursive($childData, $account->id);
        }
    }
}
