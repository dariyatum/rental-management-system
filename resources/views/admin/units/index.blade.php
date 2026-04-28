@extends('layouts.admin')

@section('content')
<div class="fade-in">

    {{-- Header --}}
    <header class="mb-10 flex justify-between items-center">
        <div>
            <p class="text-moss-green font-semibold text-sm uppercase tracking-widest mb-2">
                Inventory
            </p>
            <h2 class="text-4xl font-bold text-forest-deep">
                Unit Management
            </h2>
        </div>

        <button onclick="openModal()" class="btn-main">
            <i class="fas fa-plus"></i> Add Unit
        </button>
    </header>
{{-- SEARCH BAR --}}
    <div class="mb-6">
        <input 
            type="text" 
            id="searchInput"
            placeholder="Search units..."
            class="w-full md:w-1/2 border rounded-xl px-4 py-3 shadow-sm"
            onkeyup="renderProperties()"
        >
    </div>
    {{-- Unit Cards --}}
    <div id="unitContainer"
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    </div>

</div>

{{-- ADD UNIT MODAL --}}
<div id="unitModal"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-xl p-6 max-h-screen overflow-y-auto">

        <div class="flex justify-between items-center mb-5">
            <h2 class="text-2xl font-bold">Add New Unit</h2>

            <button onclick="closeModal()" class="text-gray-500 hover:text-red-500">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <form id="unitForm" class="space-y-4">

            <input type="number" id="property_id" placeholder="Property ID"
                class="w-full border rounded-lg p-3" name="number" required>

            <input type="text" id="unit_number" placeholder="Unit Number"
                class="w-full border rounded-lg p-3" name="unit_number">

            <input type="text" id="floor" placeholder="Floor"
                class="w-full border rounded-lg p-3" name="floor" required>

            <input type="number" id="price" placeholder="Price"
                class="w-full border rounded-lg p-3" name="price">

            <input type="text" id="type" placeholder="Type (Studio / 2BHK)"
                class="w-full border rounded-lg p-3" name="type" required>

            <select id="status" class="w-full border rounded-lg p-3" name="status">
                <option value="Available">Available</option>
                <option value="Occupied">Occupied</option>
                <option value="Maintenance">Maintenance</option>
            </select>

            <input type="file" id="image" accept="image/*"
                class="w-full border rounded-lg p-3" required name="file">

            <div class="flex justify-end gap-3 pt-3">
                <button type="button"
                    onclick="closeModal()"
                    class="px-5 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">
                    Cancel
                </button>

                <button type="submit" class="btn-main">
                    Save Unit
                </button>
            </div>

        </form>

    </div>
</div>

{{-- DETAIL MODAL --}}
<div id="detailModal"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-4xl p-6 max-h-screen overflow-y-auto">

        <div class="flex justify-between items-center mb-5">
            <h2 class="text-3xl font-bold text-forest-deep">Unit Details</h2>

            <button onclick="closeDetailModal()" class="text-gray-500 hover:text-red-500">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <div id="detailContent"></div>

    </div>
</div>

{{-- SCRIPT --}}
<script>
let units = JSON.parse(localStorage.getItem('units')) || [];

function saveData() {
    localStorage.setItem('units', JSON.stringify(units));
}

function openModal() {
    document.getElementById('unitModal').classList.remove('hidden');
    document.getElementById('unitModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('unitModal').classList.add('hidden');
    document.getElementById('unitModal').classList.remove('flex');
}

function openDetailModal() {
    document.getElementById('detailModal').classList.remove('hidden');
    document.getElementById('detailModal').classList.add('flex');
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
    document.getElementById('detailModal').classList.remove('flex');
}

function renderUnits() {

    let container = document.getElementById('unitContainer');
    container.innerHTML = '';

    if(units.length === 0){
        container.innerHTML = `
            <div class="col-span-4 bg-white rounded-xl p-8 text-center shadow">
                <i class="fas fa-building text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">No units found.</p>
            </div>
        `;
        return;
    }

    units.forEach((unit,index)=>{

        container.innerHTML += `
        <div class="bg-white rounded-2xl shadow overflow-hidden hover:shadow-xl transition cursor-pointer">

            <div onclick="showDetail(${index})">
                <img src="${unit.image}" class="w-full h-48 object-cover">

                <div class="p-5">

                    <div class="flex justify-between mb-3">
                        <h3 class="font-bold text-xl text-forest-deep">
                            ${unit.unit_number}
                        </h3>

                        <span class="text-xs px-3 py-1 rounded-full bg-green-100 text-green-700">
                            ${unit.status}
                        </span>
                    </div>

                    <p class="text-sm text-gray-500 mb-2">
                        Floor: ${unit.floor}
                    </p>

                    <p class="text-sm text-gray-500 mb-2">
                        Type: ${unit.type}
                    </p>

                    <p class="font-bold text-moss-green mt-3">
                        $${unit.price}/mo
                    </p>

                </div>
            </div>

            <div class="px-5 pb-5">
                <button onclick="deleteUnit(${index})"
                    class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg">
                    Delete
                </button>
            </div>

        </div>
        `;
    });
}

function showDetail(index){

    let unit = units[index];

    document.getElementById('detailContent').innerHTML = `
        <img src="${unit.image}"
            class="w-full h-96 object-cover rounded-2xl mb-6">

        <div class="grid md:grid-cols-2 gap-6">

            <div class="bg-gray-50 rounded-xl p-5">
                <h3 class="font-bold text-lg mb-4">Basic Info</h3>

                <p class="mb-2"><strong>ID:</strong> ${unit.id}</p>
                <p class="mb-2"><strong>Property ID:</strong> ${unit.property_id}</p>
                <p class="mb-2"><strong>Unit Number:</strong> ${unit.unit_number}</p>
                <p class="mb-2"><strong>Floor:</strong> ${unit.floor}</p>
            </div>

            <div class="bg-gray-50 rounded-xl p-5">
                <h3 class="font-bold text-lg mb-4">Rental Info</h3>

                <p class="mb-2"><strong>Type:</strong> ${unit.type}</p>
                <p class="mb-2"><strong>Status:</strong> ${unit.status}</p>
                <p class="mb-2"><strong>Price:</strong> $${unit.price}/month</p>
            </div>

        </div>
    `;

    openDetailModal();
}

function deleteUnit(index){

    if(confirm('Delete this unit?')){
        units.splice(index,1);
        saveData();
        renderUnits();
    }
}

document.getElementById('unitForm').addEventListener('submit',function(e){

    e.preventDefault();

    let file = document.getElementById('image').files[0];

    if(!file){
        alert('Please choose image');
        return;
    }

    let reader = new FileReader();

    reader.onload = function(){

        let newUnit = {
            id: document.getElementById('id').value,
            property_id: document.getElementById('property_id').value,
            unit_number: document.getElementById('unit_number').value,
            floor: document.getElementById('floor').value,
            price: document.getElementById('price').value,
            type: document.getElementById('type').value,
            status: document.getElementById('status').value,
            image: reader.result
        };

        units.push(newUnit);

        saveData();
        renderUnits();

        closeModal();
        this.reset();
    }

    reader.readAsDataURL(file);

});

renderUnits();
</script>

@endsection