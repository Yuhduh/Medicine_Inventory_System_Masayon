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
                        <a href="{{ route('medicine.export', ['filter' => $filter]) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Export All to Excel</a>
                    </div>

                    <form method="GET" action="{{ route('medicine.export') }}" class="mb-6">
                        <div class="flex gap-4 items-end">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Filter by Status:</label>
                                <select name="filter" class="w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">All Status</option>
                                    <option value="Available" {{ $filter === 'Available' ? 'selected' : '' }}>Available</option>
                                    <option value="Unavailable" {{ $filter === 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
                                </select>
                            </div>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Filter</button>
                            @if($filter)
                                <a href="{{ route('medicine.export') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-400 active:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">Clear Filter</a>
                            @endif
                        </div>
                    </form>

                    @if($medicines->count() > 0)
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
                                @foreach($medicines as $medicine)
                                <tr>
                                    <td class="border text-center px-6 py-2">{{ $medicine->medicine_name }}</td>
                                    <td class="border text-center px-6 py-2">{{ $medicine->generic_name }}</td>
                                    <td class="border text-center px-6 py-2">{{ $medicine->category }}</td>
                                    <td class="border text-center px-6 py-2">{{ $medicine->quantity }}</td>
                                    <td class="border text-center px-6 py-2">{{ $medicine->expiration_date }}</td>
                                    <td class="border text-center px-6 py-2">${{ number_format($medicine->price, 2) }}</td>
                                    <td class="border text-center px-6 py-2">
                                        <span class="{{ $medicine->status === 'Available' ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold' }}">
                                            {{ $medicine->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-center text-gray-500 mt-6">No medicines found with the selected filter.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>