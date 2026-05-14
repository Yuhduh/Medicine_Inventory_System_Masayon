<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Medicine Export') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">Medicine List & Export</h3>
                        <a href="{{ route('medicine.export') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Export All to Excel</a>
                    </div>

                    <div class="mb-6" x-data="{ filter: '' }">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Filter by Status:</label>
                        <select x-model="filter" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">All Status</option>
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                    </div>

                    <div x-data="{ 
                        filter: '', 
                        medicines: {{ json_encode($medicines) }},
                        get filteredMedicines() {
                            if (!this.filter) return this.medicines;
                            return this.medicines.filter(m => m.status === this.filter);
                        }
                    }">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border text-center px-6 py-2">Medicine Name</th>
                                    <th class="border text-center px-6 py-2">Generic Name</th>
                                    <th class="border text-center px-6 py-2">Category</th>
                                    <th class="border text-center px-6 py-2">Quantity</th>
                                    <th class="border text-center px-6 py-2">Expiration Date</th>
                                    <th class="border text-center px-6 py-2">Price</th>
                                    <th class="border text-center px-6 py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="medicine in filteredMedicines" :key="medicine.id">
                                    <tr>
                                        <td class="border text-center px-6 py-2" x-text="medicine.medicine_name"></td>
                                        <td class="border text-center px-6 py-2" x-text="medicine.generic_name"></td>
                                        <td class="border text-center px-6 py-2" x-text="medicine.category"></td>
                                        <td class="border text-center px-6 py-2" x-text="medicine.quantity"></td>
                                        <td class="border text-center px-6 py-2" x-text="medicine.expiration_date"></td>
                                        <td class="border text-center px-6 py-2" x-text="'$' + parseFloat(medicine.price).toFixed(2)"></td>
                                        <td class="border text-center px-6 py-2">
                                            <span x-text="medicine.status" :class="medicine.status === 'Available' ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold'"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <p x-show="filteredMedicines.length === 0" class="text-center text-gray-500 mt-4">No medicines found with selected filter.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @endpush
</x-app-layout>