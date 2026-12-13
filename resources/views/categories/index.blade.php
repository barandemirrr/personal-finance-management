<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Category Management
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
                    Add New Category
                </h3>

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block mb-2 text-gray-700 dark:text-gray-300">
                                Category Name
                            </label>
                            <input type="text" name="name" required
                                value="{{ old('name') }}"
                                placeholder="e.g. Groceries"
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                        </div>

                        <div>
                            <label class="block mb-2 text-gray-700 dark:text-gray-300">
                                Category Type
                            </label>
                            <select name="type" required
                                class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                                <option value="expense">Expense</option>
                                <option value="income">Income</option>
                            </select>
                        </div>

                        <div class="flex items-end">
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg w-full">
                                Add Category
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">
                    My Categories
                </h3>

                @forelse($categories as $category)
                    <div class="border-b border-gray-200 dark:border-gray-700 py-4">
                        <div class="flex flex-wrap justify-between items-center gap-3 mb-3">
                            <div>
                                <p class="font-semibold text-gray-800 dark:text-gray-200">
                                    {{ $category->name }}
                                </p>

                                <span class="text-sm {{ $category->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ ucfirst($category->type) }}
                                </span>
                            </div>

                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this category?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                                    Delete
                                </button>
                            </form>
                        </div>

                        <form action="{{ route('categories.update', $category) }}" method="POST"
                              class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            @csrf
                            @method('PUT')

                            <input type="text" name="name" value="{{ $category->name }}" required
                                class="rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">

                            <select name="type" required
                                class="rounded-lg border-gray-300 dark:bg-gray-700 dark:text-white">
                                <option value="expense" {{ $category->type === 'expense' ? 'selected' : '' }}>
                                    Expense
                                </option>
                                <option value="income" {{ $category->type === 'income' ? 'selected' : '' }}>
                                    Income
                                </option>
                            </select>

                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                Update Category
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400">
                        No categories added yet.
                    </p>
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
