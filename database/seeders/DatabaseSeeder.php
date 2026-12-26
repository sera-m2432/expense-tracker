<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@expensetracker.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password123'),
                'monthly_budget' => 10000,
            ]
        );

        $currentMonth = now()->format('Y-m');

        $transactions = [
            ['title' => 'Freelance Web Project', 'amount' => 8500, 'type' => 'income', 'category' => 'Freelance / Salary', 'date' => "{$currentMonth}-02"],
            ['title' => 'Monthly Retainer', 'amount' => 4000, 'type' => 'income', 'category' => 'Freelance / Salary', 'date' => "{$currentMonth}-10"],
            ['title' => 'Grocery Shopping', 'amount' => 1650, 'type' => 'expense', 'category' => 'Food', 'date' => "{$currentMonth}-04"],
            ['title' => 'Online Course Subscription', 'amount' => 950, 'type' => 'expense', 'category' => 'Courses', 'date' => "{$currentMonth}-06"],
            ['title' => 'Internet & Utilities', 'amount' => 600, 'type' => 'expense', 'category' => 'Bills', 'date' => "{$currentMonth}-09"],
            ['title' => 'Transportation & Uber', 'amount' => 750, 'type' => 'expense', 'category' => 'Transport', 'date' => "{$currentMonth}-14"],
            ['title' => 'Dinner with Friends', 'amount' => 480, 'type' => 'expense', 'category' => 'Food', 'date' => "{$currentMonth}-18"],
            ['title' => 'New Keyboard & Accessories', 'amount' => 1400, 'type' => 'expense', 'category' => 'Shopping', 'date' => "{$currentMonth}-21"],
        ];

        foreach ($transactions as $tx) {
            Transaction::create(array_merge($tx, ['user_id' => $user->id]));
        }
    }
}