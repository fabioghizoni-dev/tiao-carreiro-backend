<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'admin@example.com')->first();

        if ($user) {
            Expense::create([
                'amount' => 50.00,
                'description' => 'Groceries',
                'expense_date' => '2023-10-01',
                'category' => 'Food',
                'user_id' => $user->id,
            ]);

            Expense::create([
                'amount' => 100.00,
                'description' => 'Gas',
                'expense_date' => '2023-10-02',
                'category' => 'Transportation',
                'user_id' => $user->id,
            ]);

            Expense::create([
                'amount' => 200.00,
                'description' => 'Electricity bill',
                'expense_date' => '2023-10-03',
                'category' => 'Utilities',
                'user_id' => $user->id,
            ]);
        }
    }
}
