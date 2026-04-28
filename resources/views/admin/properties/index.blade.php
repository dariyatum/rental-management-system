@extends('layouts.admin')

@section('content')

<div class="fade-in">

    <header class="mb-10 flex justify-between items-center">
        <h2 class="text-4xl font-bold text-forest-deep">
            Manage Properties
        </h2>

        <button onclick="openModal()" class="btn-main">
            Add Property
        </button>
    </header>
{{-- SEARCH BAR --}}
    <div class="mb-6">
        <input 
            type="text" 
            id="searchInput"
            placeholder="Search properties..."
            class="w-full md:w-1/2 border rounded-xl px-4 py-3 shadow-sm"
            onkeyup="renderProperties()"
        >
    </div>

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="mb-6 bg-green-100 text-green-700 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif


    {{-- GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @foreach($properties as $property)

        @php
            $profit = ($property->occupied * $property->rent) - $property->expenses;
        @endphp

        <div class="bg-white rounded-2xl shadow overflow-hidden">

            <img src="{{ asset($property->image) }}"
                class="w-full h-56 object-cover">

            <div class="p-6">

                <h3 class="text-2xl font-bold text-forest-deep">
                    {{ $property->name }}
                </h3>

                <p class="text-gray-500 text-sm">
                    {{ $property->address }}
                </p>

                <div class="grid grid-cols-2 gap-3 mt-4 text-sm">
                    <div><b>Units:</b> {{ $property->units }}</div>
                    <div><b>Occupied:</b> {{ $property->occupied }}</div>
                    <div><b>Rent:</b> ${{ $property->rent }}</div>
                    <div><b>Profit:</b> ${{ $profit }}</div>
                </div>

                <div class="mt-6 flex justify-end gap-3">

                    <a href="{{ route('admin.properties.show',$property->id) }}"
                        class="text-blue-500">
                        <i class="fas fa-eye"></i>
                    </a>

                    <a href="{{ route('admin.properties.edit',$property->id) }}"
                        class="text-green-500">
                        <i class="fas fa-edit"></i>
                    </a>

                    <form method="POST"
                        action="{{ route('admin.properties.destroy',$property->id) }}">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Delete?')"
                            class="text-red-500">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>

                </div>

            </div>
        </div>

        @endforeach

    </div>

</div>



{{-- MODAL --}}
<div id="propertyModal"
class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

<div class="bg-white p-8 rounded-2xl w-full max-w-3xl">

<form method="POST"
action="{{ route('admin.properties.store') }}"
enctype="multipart/form-data"
class="grid grid-cols-2 gap-4">

@csrf

<input name="name" placeholder="Property Name" class="border p-3 rounded-xl" required>
<input name="type" placeholder="Type" class="border p-3 rounded-xl" required>

<input name="owner" placeholder="Owner" class="border p-3 rounded-xl">
<input name="address" placeholder="Address" class="border p-3 rounded-xl">

<input name="units" type="number" placeholder="Units" class="border p-3 rounded-xl">
<input name="occupied" type="number" placeholder="Occupied" class="border p-3 rounded-xl">

<input name="rent" type="number" placeholder="Rent" class="border p-3 rounded-xl">
<input name="expenses" type="number" placeholder="Expenses" class="border p-3 rounded-xl">

<input name="floors" type="number" placeholder="Floors" class="border p-3 rounded-xl">
<input name="manager" placeholder="Manager" class="border p-3 rounded-xl">

<input name="built" type="date" class="border p-3 rounded-xl">
<select name="status" class="border p-3 rounded-xl">
<option>Active</option>
<option>Maintenance</option>
<option>Inactive</option>
</select>

<textarea name="amenities" placeholder="Amenities"
class="border p-3 rounded-xl col-span-2"></textarea>

<textarea name="notes" placeholder="Notes"
class="border p-3 rounded-xl col-span-2"></textarea>

<input type="file" name="image"
class="border p-3 rounded-xl col-span-2" required>

<button class="btn-main col-span-2">
Save Property
</button>

</form>

</div>
</div>


<script>
function openModal(){
    document.getElementById('propertyModal').classList.remove('hidden');
    document.getElementById('propertyModal').classList.add('flex');
}
</script>

@endsection