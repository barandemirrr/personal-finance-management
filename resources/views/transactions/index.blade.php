<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Income and Expense Management
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow mb-8">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">
                    Add New Transaction
                </h3>

                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="block mb-2 text-gray-700 dark:text-gray-300">Type</label>
                            <select name="type" required
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                                <option value="expense">Expense</option>
                                <option value="income">Income</option>
                            </select>
                        </div>

                        <div>
                            <label class="block mb-2 text-gray-700 dark:text-gray-300">Title</label>
                            <input type="text" name="title" required
                                placeholder="e.g. Grocery Shopping"
                                value="{{ old('title') }}"
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label class="block mb-2 text-gray-700 dark:text-gray-300">Amount (€)</label>
                            <input type="number" name="amount" step="0.01" min="0.01" required
                                placeholder="e.g. 25.50"
                                value="{{ old('amount') }}"
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label class="block mb-2 text-gray-700 dark:text-gray-300">Date</label>
                            <input type="date" name="transaction_date" required
                                value="{{ old('transaction_date', date('Y-m-d')) }}"
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label class="block mb-2 text-gray-700 dark:text-gray-300">Category</label>
                            <select name="category_id"
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                                <option value="">Uncategorized</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }} ({{ ucfirst($category->type) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-2 text-gray-700 dark:text-gray-300">Description</label>
                            <input type="text" name="description"
                                placeholder="Optional description"
                                value="{{ old('description') }}"
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                        </div>

                    </div>

                    <button type="submit"
                        class="mt-5 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                        Add Transaction
                    </button>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">
                    Transaction History
                </h3>

                @forelse($transactions as $transaction)
                    <div class="border-b border-gray-200 dark:border-gray-700 py-5">

                        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-gray-200">
                                    {{ $transaction->title }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    {{ $transaction->category->name ?? 'Uncategorized' }}
                                    · {{ ucfirst($transaction->type) }}
                                    · {{ $transaction->transaction_date->format('d.m.Y') }}
                                </p>
                                <p class="font-bold mt-1 {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $transaction->type === 'income' ? '+' : '-' }}
                                    {{ number_format($transaction->amount, 2) }} €
                                </p>
                            </div>

                            <form action="{{ route('transactions.destroy', $transaction) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this transaction?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                                    Delete
                                </button>
                            </form>
                        </div>

                        <form action="{{ route('transactions.update', $transaction) }}" method="POST"
                              class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @csrf
                            @method('PUT')

                            <select name="type" required
                                class="rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                                <option value="expense" {{ $transaction->type === 'expense' ? 'selected' : '' }}>Expense</option>
                                <option value="income" {{ $transaction->type === 'income' ? 'selected' : '' }}>Income</option>
                            </select>

                            <input type="text" name="title" value="{{ $transaction->title }}" required
                                class="rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">

                            <input type="number" name="amount" step="0.01" min="0.01"
                                value="{{ $transaction->amount }}" required
                                class="rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">

                            <input type="date" name="transaction_date"
                                value="{{ $transaction->transaction_date->format('Y-m-d') }}" required
                                class="rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">

                            <select name="category_id"
                                class="rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                                <option value="">Uncategorized</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $transaction->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }} ({{ ucfirst($category->type) }})
                                    </option>
                                @endforeach
                            </select>

                            <input type="text" name="description"
                                value="{{ $transaction->description }}"
                                placeholder="Optional description"
                                class="rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">

                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg md:col-span-2">
                                Update Transaction
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-500">No transactions added yet.</p>
                @endforelse
            </div>

            <div class="mt-6">
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
