<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Welcome Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 font-medium text-lg">
                    {{ __('Welcome back, ') . Auth::user()->name . '!' }}
                </div>
            </div>

            <!-- Fruit Management Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900">{{ __('Fruit Management') }}</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        {{ __('Add, edit, view, and delete fruit records in the inventory.') }}
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('fruits.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-slate-700 active:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('Manage Fruits') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reports Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900">{{ __('Reports') }}</h3>
                    <p class="mt-2 text-sm text-gray-600">
                        {{ __('Generate and export fruit inventory reports.') }}
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-slate-700 active:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            {{ __('View Reports') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
