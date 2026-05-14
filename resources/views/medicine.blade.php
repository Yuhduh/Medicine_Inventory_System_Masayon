<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Medicine Management') }}
        </h2>
    </x-slot>

    <div class="flex m-6 p-6 gap-6">
        <div class="flex-1 p-6 bg-white shadow-sm rounded-lg">
            <h1 class="text-2xl font-semibold mb-6">Add Medicine</h1>
                <form method="POST" action="{{ route('medicine.store')}}">
                    @csrf
                    <div>
                        <x-input-label>Medicine Name</x-input-label>
                        <x-text-input id="medicine_name" name="medicine_name" type="text" class="mt-1 mb-4 block w-full" placeholder="e.g., Tylenol" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Generic Name</x-input-label>
                        <x-text-input id="generic_name" name="generic_name" type="text" class="mt-1 mb-4 block w-full" placeholder="e.g., Paracetamol" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Category</x-input-label>
                        <x-text-input id="category" name="category" type="text" class="mt-1 mb-4 block w-full" placeholder="e.g., Pain reliever, fever reducer" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Quantity</x-input-label>
                        <x-text-input id="quantity" name="quantity" type="number" step="1" min="0" class="mt-1 mb-4 block w-full" placeholder="e.g., 10" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Expiration Date</x-input-label>
                        <x-text-input id="expiration_date" name="expiration_date" type="date" class="mt-1 mb-4 block w-full" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Price</x-input-label>
                        <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 mb-4 block w-full" placeholder="e.g., 1.99" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Status</x-input-label>
                        <select id="status" name="status" class="mt-1 mb-4 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="">Select Status</option>
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>Save</x-primary-button>
                    </div>

                </form>
        </div>

        <div class="flex-1 p-6 bg-white shadow-sm rounded-lg">
            <h1 class="text-2xl font-semibold mb-6">Medicine List</h1>

            <table class="w-full mb-4">
                <thead>
                    <tr>
                        <th class="border text-center px-6 py-2">Medicine Name</th>
                        <th class="border text-center px-6 py-2">Generic Name</th>
                        <th class="border text-center px-6 py-2">Category</th>
                        <th class="border text-center px-6 py-2">Quantity</th>
                        <th class="border text-center px-6 py-2">Expiration Date</th>
                        <th class="border text-center px-6 py-2">Price</th>
                        <th class="border text-center px-6 py-2">Status</th>
                        <th class="border text-center px-6 py-2">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($medicine as $m)
                    <tr>
                        <td class="border text-center px-6 py-2">{{$m->medicine_name}}</td>
                        <td class="border text-center px-6 py-2">{{$m->generic_name}}</td>
                        <td class="border text-center px-6 py-2">{{$m->category}}</td>
                        <td class="border text-center px-6 py-2">{{$m->quantity}}</td>
                        <td class="border text-center px-6 py-2">{{$m->expiration_date}}</td>
                        <td class="border text-center px-6 py-2">{{$m->price}}</td>
                        <td class="border text-center px-6 py-2">{{$m->status}}</td>
                        <td class="border text-center px-6 py-2">
                            <div class="flex gap-2">
                            <a href="{{ route('medicine.edit', $m->id)}}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 ">Edit</a>
                            <form method="POST" action="{{ route('medicine.destroy', $m->id)}}" class="inline">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>Delete</x-danger-button>
                            </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
