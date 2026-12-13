
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Financial Reports
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-6">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">
                    Select Report Period
                </h3>

                <form method="GET" action="{{ route('reports.index') }}"
                      class="flex flex-wrap gap-4 items-end">

                    <div>
                        <label class="block text-sm mb-1 text-gray-700 dark:text-gray-300">
                            Start Date
                        </label>
                        <input type="date" name="start_date"
                               value="{{ $startDate }}"
                               class="rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                    </div>

                    <div>
                        <label class="block text-sm mb-1 text-gray-700 dark:text-gray-300">
                            End Date
                        </label>
                        <input type="date" name="end_date"
                               value="{{ $endDate }}"
                               class="rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                        Generate Report
                    </button>
                </form>

                @if ($errors->any())
                    <div class="text-red-500 mt-3">
                        {{ $errors->first() }}
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                    <p class="text-gray-500 dark:text-gray-400">Total Income</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2">
                        {{ number_format($totalIncome, 2) }} €
                    </h3>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                    <p class="text-gray-500 dark:text-gray-400">Total Expenses</p>
                    <h3 class="text-2xl font-bold text-red-600 mt-2">
                        {{ number_format($totalExpense, 2) }} €
                    </h3>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                    <p class="text-gray-500 dark:text-gray-400">Balance</p>
                    <h3 class="text-2xl font-bold text-blue-600 mt-2">
                        {{ number_format($balance, 2) }} €
                    </h3>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-6">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">
                    Transaction Statistics
                </h3>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-gray-500">Transaction Count</p>
                        <p class="text-xl font-bold dark:text-white">
                            {{ $statistics->total_count ?? 0 }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Minimum Amount</p>
                        <p class="text-xl font-bold dark:text-white">
                            {{ number_format($statistics->min_amount ?? 0, 2) }} €
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Maximum Amount</p>
                        <p class="text-xl font-bold dark:text-white">
                            {{ number_format($statistics->max_amount ?? 0, 2) }} €
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Average Amount</p>
                        <p class="text-xl font-bold dark:text-white">
                            {{ number_format($statistics->average_amount ?? 0, 2) }} €
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-6">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">
                    Category Totals
                </h3>

                @forelse ($categoryTotals as $item)
                    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 py-3">
                        <div class="dark:text-white">
                            {{ $item->category->name ?? 'Uncategorized' }}
                            <span class="text-sm text-gray-500">
                                ({{ ucfirst($item->type) }})
                            </span>
                        </div>

                        <strong class="{{ $item->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($item->total, 2) }} €
                        </strong>
                    </div>
                @empty
                    <p class="text-gray-500">No category data for this period.</p>
                @endforelse
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">
                    Transactions in Selected Period
                </h3>

                @forelse ($transactions as $transaction)
                    <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-700 py-3">
                        <div>
                            <p class="font-semibold dark:text-white">
                                {{ $transaction->title }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $transaction->category->name ?? 'Uncategorized' }}
                                ·
                                {{ $transaction->transaction_date->format('d.m.Y') }}
                            </p>
                        </div>

                        <strong class="{{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $transaction->type === 'income' ? '+' : '-' }}
                            {{ number_format($transaction->amount, 2) }} €
                        </strong>
                    </div>
                @empty
                    <p class="text-gray-500">No transactions found for this period.</p>
                @endforelse
            </div>

            <div class="mt-6">
                <a href="{{ route('dashboard') }}"
                   class="bg-gray-700 text-white px-5 py-3 rounded-lg hover:bg-gray-800">
                    Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
