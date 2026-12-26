<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-900 tracking-tight">
                    Financial Overview
                </h2>
                <p class="text-sm text-slate-500">Track your monthly cash flow, budgets, and transactions</p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('dashboard') }}">
                    <input type="month" name="month" value="{{ $month }}"
                        class="rounded-xl border-slate-200 bg-white text-sm font-medium text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        onchange="this.form.submit()">
                </form>
                <a href="{{ route('transactions.export', ['month' => $month]) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-900 text-white text-xs font-semibold uppercase tracking-wider rounded-xl hover:bg-slate-800 shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V3"/>
                    </svg>
                    Export CSV
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white p-6 rounded-2xl shadow-md flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-300 uppercase tracking-wider">Net Balance</p>
                        <p class="mt-2 text-3xl font-bold tracking-tight">
                            {{ number_format($balance, 2) }} <span class="text-sm font-medium text-slate-300">EGP</span>
                        </p>
                    </div>
                    <div class="p-3 bg-white/10 rounded-xl">
                        <svg class="w-6 h-6 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 1v8m0 0v1m9-9a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Income</p>
                        <p class="mt-2 text-3xl font-bold text-emerald-600 tracking-tight">
                            +{{ number_format($totalIncome, 2) }} <span class="text-sm font-medium text-slate-400">EGP</span>
                        </p>
                    </div>
                    <div class="p-3 bg-emerald-50 rounded-xl">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Expenses</p>
                        <p class="mt-2 text-3xl font-bold text-rose-600 tracking-tight">
                            -{{ number_format($totalExpense, 2) }} <span class="text-sm font-medium text-slate-400">EGP</span>
                        </p>
                    </div>
                    <div class="p-3 bg-rose-50 rounded-xl">
                        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"/>
                        </svg>
                    </div>
                </div>
            </div>

            @php
                $budget = auth()->user()->monthly_budget;
                $percent = $budget > 0 ? min(100, round(($totalExpense / $budget) * 100)) : 0;
                $barColor = $percent >= 90 ? 'bg-rose-500' : ($percent >= 70 ? 'bg-amber-500' : 'bg-emerald-500');
                $badgeColor = $percent >= 90 ? 'bg-rose-50 text-rose-700' : ($percent >= 70 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700');
            @endphp
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <h3 class="font-bold text-slate-800">Monthly Budget Limit</h3>
                            @if($budget > 0)
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $badgeColor }}">
                                    {{ $percent }}% used
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-slate-500 mt-0.5">
                            Spent <span class="font-semibold text-slate-700">{{ number_format($totalExpense, 2) }} EGP</span> of <span class="font-semibold text-slate-700">{{ number_format($budget, 2) }} EGP</span>
                        </p>
                    </div>
                    <form method="POST" action="{{ route('budget.update') }}" class="flex items-center gap-2">
                        @csrf
                        <input type="number" step="0.01" min="0" name="monthly_budget" value="{{ $budget }}"
                            placeholder="Set budget"
                            class="w-36 rounded-xl border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase tracking-wider rounded-xl hover:bg-indigo-700 transition">
                            Update
                        </button>
                    </form>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                    <div class="{{ $barColor }} h-3 rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
                        <h3 class="font-bold text-slate-800 text-lg mb-4">Add Transaction</h3>
                        <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Description</label>
                                <input type="text" name="title" required placeholder="e.g. Freelance Project, Groceries"
                                    class="w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Amount (EGP)</label>
                                    <input type="number" name="amount" step="0.01" min="0.01" required placeholder="500"
                                        class="w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Type</label>
                                    <select name="type"
                                        class="w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <option value="expense">Expense</option>
                                        <option value="income">Income</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Category</label>
                                    <select name="category"
                                        class="w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <option value="Food">Food</option>
                                        <option value="Transport">Transport</option>
                                        <option value="Courses">Courses</option>
                                        <option value="Freelance / Salary">Freelance / Salary</option>
                                        <option value="Shopping">Shopping</option>
                                        <option value="Bills">Bills</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Date</label>
                                    <input type="date" name="date" value="{{ now()->format('Y-m-d') }}" required
                                        class="w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full py-2.5 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 shadow-sm transition text-sm">
                                Save Transaction
                            </button>
                        </form>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
                        <h3 class="font-bold text-slate-800 text-lg mb-4">Cash Flow Breakdown</h3>
                        <div class="max-w-[230px] mx-auto">
                            <canvas id="summaryChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                        <h3 class="font-bold text-slate-800 text-lg">Transaction History</h3>
                        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2">
                            <input type="hidden" name="month" value="{{ $month }}">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search description..."
                                class="rounded-xl border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 w-44">
                            <select name="type" onchange="this.form.submit()"
                                class="rounded-xl border-slate-200 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>All Types</option>
                                <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Income</option>
                                <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                            </select>
                            <button type="submit"
                                class="px-3.5 py-2 bg-slate-100 text-slate-700 font-medium rounded-xl text-sm hover:bg-slate-200 transition">
                                Filter
                            </button>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs font-semibold text-slate-500 uppercase bg-slate-50 rounded-xl">
                                <tr>
                                    <th class="px-4 py-3 rounded-l-lg">Date</th>
                                    <th class="px-4 py-3">Description</th>
                                    <th class="px-4 py-3">Category</th>
                                    <th class="px-4 py-3 text-right">Amount</th>
                                    <th class="px-4 py-3 text-center rounded-r-lg">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($transactions as $tx)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="px-4 py-3.5 text-slate-500 whitespace-nowrap">{{ $tx->date }}</td>
                                        <td class="px-4 py-3.5 font-semibold text-slate-800">{{ $tx->title }}</td>
                                        <td class="px-4 py-3.5">
                                            <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-700">
                                                {{ $tx->category }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5 text-right font-bold whitespace-nowrap {{ $tx->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                            {{ $tx->type === 'income' ? '+' : '-' }}{{ number_format($tx->amount, 2) }} EGP
                                        </td>
                                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                            <div class="inline-flex items-center gap-3">
                                                <button type="button"
                                                    onclick='openEditModal(@json($tx))'
                                                    class="text-indigo-600 hover:text-indigo-800 text-xs font-semibold">
                                                    Edit
                                                </button>
                                                <form method="POST" action="{{ route('transactions.destroy', $tx) }}" onsubmit="return confirm('Delete this transaction?')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-semibold">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-10 text-center text-slate-400">
                                            No transactions found for {{ $month }}.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-lg text-slate-800">Edit Transaction</h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Description</label>
                    <input type="text" id="editTitle" name="title" required
                        class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Amount (EGP)</label>
                        <input type="number" id="editAmount" name="amount" step="0.01" min="0.01" required
                            class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Type</label>
                        <select id="editType" name="type"
                            class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="expense">Expense</option>
                            <option value="income">Income</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Category</label>
                        <select id="editCategory" name="category"
                            class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="Food">Food</option>
                            <option value="Transport">Transport</option>
                            <option value="Courses">Courses</option>
                            <option value="Freelance / Salary">Freelance / Salary</option>
                            <option value="Shopping">Shopping</option>
                            <option value="Bills">Bills</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Date</label>
                        <input type="date" id="editDate" name="date" required
                            class="w-full rounded-xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-sm text-slate-600 bg-slate-100 rounded-xl hover:bg-slate-200">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function openEditModal(tx) {
            document.getElementById('editForm').action = `/transactions/${tx.id}`;
            document.getElementById('editTitle').value = tx.title;
            document.getElementById('editAmount').value = tx.amount;
            document.getElementById('editType').value = tx.type;
            document.getElementById('editCategory').value = tx.category;
            document.getElementById('editDate').value = tx.date;
            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        const ctx = document.getElementById('summaryChart').getContext('2d');
        const income = {{ $totalIncome }};
        const expense = {{ $totalExpense }};

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Income', 'Expenses'],
                datasets: [{
                    data: (income === 0 && expense === 0) ? [1] : [income, expense],
                    backgroundColor: (income === 0 && expense === 0) ? ['#e2e8f0'] : ['#10b981', '#f43f5e'],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                cutout: '70%',
                plugins: {
                    legend: {
                        display: !(income === 0 && expense === 0),
                        position: 'bottom',
                        labels: { usePointStyle: true, padding: 16 }
                    }
                }
            }
        });
    </script>
</x-app-layout>