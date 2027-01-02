<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Expense Categories') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-900">{{ __('Expense Categories') }}</h3>
                    <p class="text-sm text-gray-500">{{ __('Create, rename, or deactivate the groups and subcategories expenses are recorded against.') }}</p>
                </div>

                <a href="{{ route('expenses.index') }}" class="inline-flex items-center gap-2 rounded-lg ring-1 ring-gray-300 hover:bg-gray-50 px-4 py-2 text-sm font-semibold text-gray-700 transition">
                    {{ __('Back to Expenses') }}
                </a>
            </div>

            @if (session('status') === 'category-created')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Category created.') }}</p>
            @elseif (session('status') === 'category-updated')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Category renamed.') }}</p>
            @elseif (session('status') === 'category-toggled')
                <p class="mb-4 text-sm font-medium text-green-600">{{ __('Category updated.') }}</p>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 ring-1 ring-red-200 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="post" action="{{ route('expenses.categories.store') }}" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl p-4 mb-6 flex flex-wrap items-end gap-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">{{ __('New Group Name') }}</label>
                    <input type="text" name="name" required placeholder="{{ __('e.g. Vehicle Operations & Maintenance') }}" class="w-72 rounded-lg border-gray-300 text-sm">
                </div>
                <button type="submit" class="inline-flex items-center gap-1 rounded-full bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-4 py-2 text-xs font-bold text-navy-900 transition hover:brightness-105">
                    {{ __('Add Group') }}
                </button>
            </form>

            <div class="space-y-6">
                @foreach ($groups as $group)
                    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-xl overflow-hidden" x-data="{ renaming: false, addingChild: false }">
                        <div class="flex flex-wrap items-center justify-between gap-3 bg-navy-900 px-5 py-3">
                            <div class="flex items-center gap-2" x-show="!renaming">
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gold-100 text-gold-600">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 3h6m-6 3h6M6 21h12a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 18 4.5h-7.5L6 9v9.75A2.25 2.25 0 0 0 8.25 21H6Z" /></svg>
                                </span>
                                <span class="font-bold text-white">{{ $group->name }}</span>
                                @unless ($group->is_active)
                                    <span class="inline-flex items-center rounded-full bg-gray-200 px-2 py-0.5 text-xs font-semibold text-gray-600">{{ __('Inactive') }}</span>
                                @endunless
                                <button type="button" @click="renaming = true" class="text-xs font-semibold text-gold-300 hover:text-gold-200">{{ __('Rename') }}</button>
                            </div>

                            <form method="post" action="{{ route('expenses.categories.update', $group) }}" x-show="renaming" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="name" value="{{ $group->name }}" class="rounded-lg border-gray-300 text-sm">
                                <button type="submit" class="text-xs font-semibold text-gold-300 hover:text-gold-200">{{ __('Save') }}</button>
                                <button type="button" @click="renaming = false" class="text-xs font-semibold text-white/70 hover:text-white">{{ __('Cancel') }}</button>
                            </form>

                            <div class="flex items-center gap-3">
                                <button type="button" @click="addingChild = !addingChild" class="inline-flex items-center gap-1 rounded-full bg-gradient-to-br from-gold-200 via-gold-300 to-gold-500 px-3 py-1.5 text-xs font-bold text-navy-900 transition hover:brightness-105">
                                    {{ __('Add Subcategory') }}
                                </button>
                                <form method="post" action="{{ route('expenses.categories.toggle', $group) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold {{ $group->is_active ? 'text-red-300 hover:text-red-200' : 'text-green-300 hover:text-green-200' }}">
                                        {{ $group->is_active ? __('Deactivate') : __('Reactivate') }}
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div x-show="addingChild" x-cloak class="bg-gold-50 px-5 py-3 border-b border-gold-200">
                            <form method="post" action="{{ route('expenses.categories.store') }}" class="flex flex-wrap items-center gap-3">
                                @csrf
                                <input type="hidden" name="parent_id" value="{{ $group->id }}">
                                <input type="text" name="name" required placeholder="{{ __('Subcategory name') }}" class="w-64 rounded-lg border-gray-300 text-sm">
                                <label class="flex items-center gap-1.5 text-xs text-gray-600">
                                    <input type="checkbox" name="is_income" value="1" class="rounded border-gray-300">
                                    {{ __('Counts as income (money in, not an expense)') }}
                                </label>
                                <button type="submit" class="text-xs font-semibold text-gold-700 hover:underline">{{ __('Save') }}</button>
                            </form>
                        </div>

                        <ul class="divide-y divide-gray-100">
                            @forelse ($group->children as $child)
                                <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3" x-data="{ renaming: false }">
                                    <div class="flex items-center gap-2" x-show="!renaming">
                                        <span class="text-sm text-gray-800">{{ $child->name }}</span>
                                        @if ($child->is_income)
                                            <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-700">{{ __('Income') }}</span>
                                        @endif
                                        @unless ($child->is_active)
                                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-500">{{ __('Inactive') }}</span>
                                        @endunless
                                        <button type="button" @click="renaming = true" class="text-xs font-semibold text-gold-600 hover:underline">{{ __('Rename') }}</button>
                                    </div>

                                    <form method="post" action="{{ route('expenses.categories.update', $child) }}" x-show="renaming" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="name" value="{{ $child->name }}" class="rounded-lg border-gray-300 text-sm">
                                        <button type="submit" class="text-xs font-semibold text-gold-600 hover:underline">{{ __('Save') }}</button>
                                        <button type="button" @click="renaming = false" class="text-xs font-semibold text-gray-500 hover:underline">{{ __('Cancel') }}</button>
                                    </form>

                                    <form method="post" action="{{ route('expenses.categories.toggle', $child) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold {{ $child->is_active ? 'text-red-600 hover:underline' : 'text-green-600 hover:underline' }}">
                                            {{ $child->is_active ? __('Deactivate') : __('Reactivate') }}
                                        </button>
                                    </form>
                                </li>
                            @empty
                                <li class="px-5 py-3 text-sm text-gray-400">{{ __('No subcategories yet.') }}</li>
                            @endforelse
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
