<x-app-layout>

<div x-data="supplierApp()" class="max-w-7xl mx-auto px-6 py-6">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">Suppliers</h1>
            <p class="text-sm text-gray-500">Manage timber suppliers and material sourcing.</p>
        </div>

        <button @click="openAdd = true"
            class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded-lg text-sm font-medium">
            + Add Supplier
        </button>
    </div>

    <div class="bg-white border rounded-xl shadow-sm overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="text-left px-6 py-3">Name</th>
                    <th class="text-left px-6 py-3">Total Layups</th>
                    <th class="text-left px-6 py-3">Created At</th>
                    <th class="text-right px-6 py-3">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach ($suppliers as $supplier)
                <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4 flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center font-semibold">
                            {{ strtoupper(substr($supplier->name,0,2)) }}
                        </div>

                        <div>
                            <a href="{{ route('suppliers.detail', $supplier->id) }}"
                            class="font-semibold text-gray-800 hover:text-green-700">
                                {{ $supplier->name }}
                            </a>
                            <div class="text-xs text-gray-500">ID: SUP-{{ $supplier->id }}</div>
                        </div>
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $supplier->layups->count() }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $supplier->created_at->format('M d, Y') }}
                    </td>

                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">

                            <button
                                @click="openEdit({{ Js::from($supplier) }})"
                                class="text-yellow-600 hover:underline text-sm">
                                Edit
                            </button>

                            <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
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

    <!-- ADD MODAL -->
    <div x-show="openAdd" x-cloak class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">

        <div class="bg-white w-full max-w-md rounded-xl p-6">

            <div class="flex justify-between mb-4">
                <h2 class="text-lg font-semibold">Add Supplier</h2>
                <button @click="openAdd = false">✕</button>
            </div>

            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf

                <input type="text" name="name"
                    class="w-full border rounded-lg px-3 py-2"
                    placeholder="Supplier name">

                <div class="flex justify-end gap-2 mt-5">
                    <button type="button" @click="openAdd = false" class="px-4 py-2 border rounded">
                        Cancel
                    </button>

                    <button class="px-4 py-2 bg-green-700 text-white rounded">
                        Save
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!--  EDIT MODAL -->
    <div x-show="openEditModal" x-cloak class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">

        <div class="bg-white w-full max-w-md rounded-xl p-6">

            <div class="flex justify-between mb-4">
                <h2 class="text-lg font-semibold">Edit Supplier</h2>
                <button @click="openEditModal = false">✕</button>
            </div>

            <form :action="`/suppliers/${form.id}`" method="POST">
                @csrf
                @method('PUT')

                <input type="text"
                    name="name"
                    x-model="form.name"
                    class="w-full border rounded-lg px-3 py-2">

                <div class="flex justify-end gap-2 mt-5">
                    <button type="button" @click="openEditModal = false" class="px-4 py-2 border rounded">
                        Cancel
                    </button>

                    <button class="px-4 py-2 bg-yellow-600 text-white rounded">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
function supplierApp() {
    return {
        openAdd: false,
        openEditModal: false,

        form: {
            id: null,
            name: ''
        },

        openEdit(data) {
            this.form.id = data.id;
            this.form.name = data.name;
            this.openEditModal = true;
        }
    }
}
</script>

</x-app-layout>