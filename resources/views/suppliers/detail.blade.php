<x-app-layout>

<div
    x-data="{
        openLayup: false,
        openEdit: false,
        openEditSupplier: false,
        editLayup: { id: null, name: '' },
        editSupplier: { id: {{ $supplier->id }}, name: '{{ $supplier->name }}' }
    }"
    class="max-w-7xl mx-auto px-6 py-6"
>

    <div class="text-sm text-gray-500 mb-4">
        Suppliers / {{ $supplier->name }}
    </div>


    <div class="bg-white rounded-xl shadow-sm border p-6 flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-semibold text-gray-800">
                {{ $supplier->name }}
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                ID: SUP-{{ $supplier->id }}
            </p>

            <span class="inline-block mt-3 px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                Active Partner
            </span>
        </div>

        <button
            @click="openEditSupplier = true"
            class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-100">
            Edit Supplier
        </button>

    </div>

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold">Associated Layups</h2>

        <div class="flex gap-2">
            <button class="px-3 py-2 border rounded-lg text-sm">Import</button>
            <button class="px-3 py-2 border rounded-lg text-sm">Export</button>

            <button
                @click="openLayup = true"
                class="px-3 py-2 bg-green-700 text-white rounded-lg text-sm">
                + Add Layup
            </button>
        </div>
    </div>

    <div class="bg-white border rounded-xl overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="text-left px-6 py-3">Layup ID</th>
                    <th class="text-left px-6 py-3">Name</th>
                    <th class="text-left px-6 py-3">Thickness</th>
                    <th class="text-left px-6 py-3">Ply Count</th>
                    <th class="text-left px-6 py-3">Status</th>
                    <th class="text-right px-6 py-3">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y">
            @foreach($supplier->layups as $layup)
            <tr class="hover:bg-gray-50">

                <td class="px-6 py-4">
                    L-{{ str_pad($layup->id, 3, '0', STR_PAD_LEFT) }}
                </td>

                <td class="px-6 py-4 font-medium text-green-700 hover:underline">
                    <a href="{{ route('layups.show', $layup->id) }}">
                    {{ $layup->name }}
                </td>

                <td class="px-6 py-4">
                    {{ $layup->layers->sum('thickness') ?? 0 }}mm
                </td>

                <td class="px-6 py-4">
                    {{ $layup->layers->count() }}
                </td>

                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                        Active
                    </span>
                </td>

                <td class="px-6 py-4 text-right">
                    <div class="flex justify-end gap-2">

                        <button
                            class="text-yellow-600 hover:underline text-sm"
                            @click="openEdit = true; editLayup = {{ Js::from($layup) }}">
                            Edit
                        </button>

                        <form action="{{ route('layups.destroy', $layup->id) }}" method="POST"
                            onsubmit="return confirm('Hapus layup ini?')">
                            @csrf
                            @method('DELETE')

                            <button class="text-red-600 hover:underline text-sm">
                                Delete
                            </button>
                        </form>

                    </div>
                </td>

            </tr>
            @endforeach
            </tbody>
        </table>

    </div>

    <!--  MODAL  -->
    <div
        x-show="openLayup"
        x-cloak
        class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">

        <div class="bg-white w-full max-w-md rounded-xl p-6 shadow-lg">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold">Add Layup</h2>
                <button @click="openLayup = false" class="text-gray-500">✕</button>
            </div>

            <form action="{{ route('layups.store', $supplier->id) }}" method="POST">
                @csrf

                <div>
                    <label class="text-sm text-gray-600">Layup Name</label>
                    <input type="text"
                           name="name"
                           required
                           class="w-full border rounded-lg px-3 py-2 mt-1"
                           placeholder="Enter layup name">
                </div>

                <div class="flex justify-end gap-2 mt-5">
                    <button type="button"
                            @click="openLayup = false"
                            class="px-4 py-2 border rounded-lg text-sm">
                        Cancel
                    </button>

                    <button class="px-4 py-2 bg-green-700 text-white rounded-lg text-sm">
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>
    <!--  EDIT MODAL  -->
    <div
        x-show="openEdit"
        x-cloak
        class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">

        <div class="bg-white w-full max-w-md rounded-xl p-6 shadow-lg">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold">Edit Layup</h2>
                <button @click="openEdit = false" class="text-gray-500">✕</button>
            </div>

            <form :action="`/layups/${editLayup.id}`" method="POST">
                @csrf
                @method('PUT')

                <div>
                    <label class="text-sm text-gray-600">Layup Name</label>

                    <input type="text"
                        name="name"
                        x-model="editLayup.name"
                        required
                        class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>

                <div class="flex justify-end gap-2 mt-5">

                    <button type="button"
                            @click="openEdit = false"
                            class="px-4 py-2 border rounded-lg text-sm">
                        Cancel
                    </button>

                    <button class="px-4 py-2 bg-yellow-600 text-white rounded-lg text-sm">
                        Update
                    </button>

                </div>

            </form>

        </div>
    </div>
    <!--  EDIT SUPPLIER MODAL  -->
    <div
        x-show="openEditSupplier"
        x-cloak
        class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">

        <div class="bg-white w-full max-w-md rounded-xl p-6 shadow-lg">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold">Edit Supplier</h2>
                <button @click="openEditSupplier = false" class="text-gray-500">✕</button>
            </div>

            <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div>
                    <label class="text-sm text-gray-600">Supplier Name</label>

                    <input type="text"
                        name="name"
                        x-model="editSupplier.name"
                        required
                        class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>

                <div class="flex justify-end gap-2 mt-5">

                    <button type="button"
                            @click="openEditSupplier = false"
                            class="px-4 py-2 border rounded-lg text-sm">
                        Cancel
                    </button>

                    <button class="px-4 py-2 bg-yellow-600 text-white rounded-lg text-sm">
                        Update
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

</x-app-layout>