<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Dashboard
                </h2>
                <p class="text-sm text-gray-500">
                    Welcome back, {{ Auth::user()->name }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-6">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                <div class="bg-white border rounded-xl p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Total Suppliers</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">
                        {{ \App\Models\Supplier::count() }}
                    </div>
                </div>

                <div class="bg-white border rounded-xl p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Total Layups</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">
                        {{ \App\Models\CltLayup::count() }}
                    </div>
                </div>

                <div class="bg-white border rounded-xl p-5 shadow-sm">
                    <div class="text-sm text-gray-500">Total Layers</div>
                    <div class="text-2xl font-bold text-gray-800 mt-1">
                        {{ \App\Models\CltLayer::count() }}
                    </div>
                </div>

            </div>

            <div class="bg-white border rounded-xl p-6 shadow-sm">

                <h3 class="text-lg font-semibold text-gray-800 mb-2">
                    CLT Engineering System
                </h3>

                <p class="text-sm text-gray-600 leading-relaxed">
                    Manage suppliers, layups, and layers efficiently in one system.
                    Use the navigation menu to access data and manage your engineering workflow.
                </p>

                <div class="mt-4 flex gap-3">
                    <a href="{{ route('suppliers.index') }}"
                       class="px-4 py-2 bg-green-700 text-white rounded-lg text-sm hover:bg-green-800">
                        Go to Suppliers
                    </a>

                    <a href="{{ route('layups.show', 1) }}"
                       class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-100">
                        View Sample Layup
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>