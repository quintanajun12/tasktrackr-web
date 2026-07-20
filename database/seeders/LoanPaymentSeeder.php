<?php

namespace Database\Seeders;

use App\Models\Loan;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class LoanPaymentSeeder extends Seeder
{
    public function run(): void
    {
        // Adjust to match how your User (student) factory/table is seeded
        $users = User::take(3)->get();

        foreach ($users as $user) {
            $loan = Loan::create([
                'user_id'  => $user->id,
                'loan_amount' => 15000,
                'loan_type'   => 'Tuition',
                'status'      => 'Disbursed',
            ]);

            Payment::create([
                'loan_id'        => $loan->id,
                'payment_amount' => 5000,
                'payment_date'   => now()->subDays(20),
                'payment_method' => 'Cash',
            ]);

            Payment::create([
                'loan_id'        => $loan->id,
                'payment_amount' => 3000,
                'payment_date'   => now()->subDays(5),
                'payment_method' => 'Online Payment',
            ]);

            $loan2 = Loan::create([
                'user_id'  => $user->id,
                'loan_amount' => 3000,
                'loan_type'   => 'Books',
                'status'      => 'Pending',
            ]);
        }
    }
}
