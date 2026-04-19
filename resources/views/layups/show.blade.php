<x-app-layout>

    <div x-data="{
        openAddLayer: false,
        openEditLayer: false,
        editLayer: { id: null, thickness: '', width: '', angle: '' }
    }" 
    class="max-w-7xl mx-auto px-6 py-6">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-800">
                Layup Detail
            </h1>
            <p class="text-sm text-gray-500">
                ID: L-{{ str_pad($layup->id, 3, '0', STR_PAD_LEFT) }}
            </p>
        </div>

        <a href="{{ url()->previous() }}"
           class="px-4 py-2 border rounded-lg text-sm hover:bg-gray-100">
            ← Back
        </a>
    </div>

    <div class="bg-white border rounded-xl p-6 mb-6">

        <div class="mb-4">
            <h2 class="text-xl font-semibold text-gray-800">
                {{ $layup->name }}
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Supplier: {{ $layup->supplier->name ?? '-' }}
            </p>
        </div>

        <div class="grid grid-cols-3 gap-4 text-sm">

            <div class="p-4 border rounded-lg">
                <div class="text-gray-500">Total Thickness</div>
                <div class="text-lg font-semibold">
                    {{ $layup->layers->sum('thickness') ?? 0 }} mm
                </div>
            </div>

            <div class="p-4 border rounded-lg">
                <div class="text-gray-500">Ply Count</div>
                <div class="text-lg font-semibold">
                    {{ $layup->layers->count() }}
                </div>
            </div>

            <div class="p-4 border rounded-lg">
                <div class="text-gray-500">Status</div>
                <div class="text-lg font-semibold text-green-600">
                    Active
                </div>
            </div>

        </div>
    </div>

    <div class="flex justify-between items-center p-4 border-b">
        <h3 class="font-semibold text-gray-800">Layers</h3>

        <button
            @click="openAddLayer = true"
            class="px-3 py-1 bg-green-700 text-white rounded-lg text-sm">
            + Add Layer
        </button>
    </div>

    <div class="bg-white border rounded-xl overflow-hidden">

        <div class="p-4 border-b">
            <h3 class="font-semibold text-gray-800">Layers</h3>
        </div>

        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                <tr>
                    <th class="text-left px-6 py-3">Layer ID</th>
                    <th class="text-left px-6 py-3">Thickness</th>
                    <th class="text-left px-6 py-3">width</th>
                    <th class="text-left px-6 py-3">angle</th>
                    <th class="text-left px-6 py-3">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($layup->layers as $layer)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            LYR-{{ $layer->id }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $layer->thickness }} mm
                        </td>
                        <td class="px-6 py-4">
                            {{ $layer->width }} mm
                        </td>
                        <td class="px-6 py-4">
                            {{ $layer->angle }}°
                        </td>
                        <td class="px-6 py-4 flex gap-2">
                            <button
                                class="text-yellow-600"
                                @click="openEditLayer = true; editLayer = {
                                    id: {{ $layer->id }},
                                    thickness: {{ $layer->thickness }},
                                    width: {{ $layer->width }},
                                    angle: {{ $layer->angle }}
                                }">
                                Edit
                            </button>

                            <form action="{{ route('layers.destroy', $layer->id) }}" method="POST"
                                onsubmit="return confirm('Delete layer?')">
                                @csrf
                                @method('DELETE')

                                <button class="text-red-600">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-6 text-center text-gray-500">
                            No layers found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
    
    <div
        x-show="openAddLayer"
        x-cloak
        class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">

        <div class="bg-white w-full max-w-md rounded-xl p-6">

            <div class="flex justify-between mb-4">
                <h2 class="text-lg font-semibold">Add Layer</h2>
                <button @click="openAddLayer = false">✕</button>
            </div>

            <form action="{{ route('layers.store', $layup->id) }}" method="POST">
                @csrf

                <input type="hidden" name="layup_id" value="{{ $layup->id }}">

                <input type="number" name="thickness" placeholder="Thickness"
                    class="w-full border rounded-lg px-3 py-2 mb-3">

                <input type="number" name="width" placeholder="Width"
                    class="w-full border rounded-lg px-3 py-2 mb-3">

                <input type="number" name="angle" placeholder="Angle"
                    class="w-full border rounded-lg px-3 py-2 mb-3">

                <button type="submit" class="px-3 py-2 bg-green-700 text-white rounded-lg">
                    Save
                </button>
            </form>

        </div>
    </div>

    <div
        x-show="openEditLayer"
        x-cloak
        class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">

        <div class="bg-white w-full max-w-md rounded-xl p-6">

            <div class="flex justify-between mb-4">
                <h2 class="text-lg font-semibold">Edit Layer</h2>
                <button @click="openEditLayer = false">✕</button>
            </div>

            <form :action="`/layers/${editLayer.id}`" method="POST">
                @csrf
                @method('PUT')

                <input type="number" name="thickness"
                    x-model="editLayer.thickness"
                    class="w-full border rounded-lg px-3 py-2 mb-3">

                <input type="number" name="width"
                    x-model="editLayer.width"
                    class="w-full border rounded-lg px-3 py-2 mb-3">

                <input type="number" name="angle"
                    x-model="editLayer.angle"
                    class="w-full border rounded-lg px-3 py-2 mb-3">

                <div class="flex justify-end gap-2">
                    <button type="button" @click="openEditLayer = false"
                        class="px-3 py-2 border rounded-lg">
                        Cancel
                    </button>

                    <button class="px-3 py-2 bg-yellow-600 text-white rounded-lg">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

</x-app-layout>
