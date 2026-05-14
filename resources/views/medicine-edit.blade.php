<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Medicine Management') }}
        </h2>
    </x-slot>

    <div class="flex m-6 p-6 gap-6">
        <div class="flex-1 p-6 bg-white shadow-sm rounded-lg">
            <h1 class="text-2xl font-semibold mb-6">Update Medicine</h1>
                <form method="POST" action="{{ route('medicine.update', $medicine->id)}}">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label>Medicine Name</x-input-label>
                        <x-text-input id="medicine_name" name="medicine_name" type="text" class="mt-1 mb-4 block w-full" placeholder="e.g., Tylenol" value="{{$medicine->medicine_name}}" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Generic Name</x-input-label>
                        <x-text-input id="generic_name" name="generic_name" type="text" class="mt-1 mb-4 block w-full" placeholder="e.g., Paracetamol" value="{{$medicine->generic_name}}" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Category</x-input-label>
                        <x-text-input id="category" name="category" type="text" class="mt-1 mb-4 block w-full" placeholder="e.g., Pain reliever, fever reducer" value="{{$medicine->category}}" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Quantity</x-input-label>
                        <x-text-input id="quantity" name="quantity" type="number" step="1" min="0" class="mt-1 mb-4 block w-full" placeholder="e.g., 10" value="{{$medicine->quantity}}" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Expiration Date</x-input-label>
                        <x-text-input id="expiration_date" name="expiration_date" type="date" class="mt-1 mb-4 block w-full" value="{{$medicine->expiration_date}}" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Price</x-input-label>
                        <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 mb-4 block w-full" placeholder="e.g., 1.99" value="{{$medicine->price}}" required autofocus/>
                    </div>

                    <div>
                        <x-input-label>Status</x-input-label>
                        <select id="status" name="status" class="mt-1 mb-4 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="">Select Status</option>
                            <option value="Available" {{$medicine->status == "Available" ? 'selected' : ""}}>Available</option>
                            <option value="Unavailable" {{$medicine->status == "Unavailable" ? 'selected' : ""}}>Unavailable</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('medicine.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">Cancel</a>
                        <x-primary-button>Update</x-primary-button>
                    </div>

                </form>
        </div>
</x-app-layout>