<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Personal Finance Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                    <p class="text-gray-500">Total Income</p>
                    <h3 class="text-2xl font-bold text-green-600">
                        {{ number_format(auth()->user()->transactions()->where('type', 'income')->sum('amount'), 2) }} €
                    </h3>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                    <p class="text-gray-500">Total Expenses</p>
                    <h3 class="text-2xl font-bold text-red-600">
                        {{ number_format(auth()->user()->transactions()->where('type', 'expense')->sum('amount'), 2) }} €
                    </h3>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                    <p class="text-gray-500">Balance</p>
                    <h3 class="text-2xl font-bold text-blue-600">
                        {{ number_format(
                            auth()->user()->transactions()->where('type', 'income')->sum('amount')
                            - auth()->user()->transactions()->where('type', 'expense')->sum('amount'), 2
                        ) }} €
                    </h3>
                </div>

            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200">
                        Recent Transactions
                    </h3>

                    <a href="{{ route('transactions.index') }}"
                       class="text-blue-600 hover:underline">
                        View All
                    </a>
                </div>

                @forelse(auth()->user()->transactions()->latest('transaction_date')->take(5)->get() as $transaction)
                    <div class="flex justify-between border-b border-gray-200 dark:border-gray-700 py-3">
                        <div>
                            <p class="font-semibold text-gray-800 dark:text-gray-200">
                                {{ $transaction->title }}
                            </p>
                            <p class="text-sm text-gray-500">
                                {{ $transaction->transaction_date->format('d.m.Y') }}
                            </p>
                        </div>

                        <p class="font-bold {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $transaction->type === 'income' ? '+' : '-' }}
                            {{ number_format($transaction->amount, 2) }} €
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500">No transactions yet.</p>
                @endforelse
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('transactions.index') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white text-center p-4 rounded-lg">
                    Manage Transactions
                </a>

                <a href="{{ route('categories.index') }}"
                   class="bg-purple-600 hover:bg-purple-700 text-white text-center p-4 rounded-lg">
                    Manage Categories
                </a>

                <a href="{{ route('reports.index') }}"
                   class="bg-green-600 hover:bg-green-700 text-white text-center p-4 rounded-lg">
                    Financial Reports
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
