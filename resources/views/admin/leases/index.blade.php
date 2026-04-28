@extends('layouts.admin')

@section('content')
<div class="fade-in">

    {{-- HEADER --}}
    <header class="mb-10 flex justify-between items-center">
        <div>
            <p class="text-moss-green font-semibold text-sm uppercase tracking-widest mb-2">
                Contracts
            </p>
            <h2 class="text-4xl font-bold text-forest-deep">
                Lease Agreements
            </h2>
        </div>

        <button onclick="openLeaseModal()" class="btn-main">
            <i class="fas fa-file-signature mr-2"></i> Draft New Lease
        </button>
    </header>

    {{-- SEARCH --}}
    <div class="mb-6">
        <input type="text"
            id="searchInput"
            placeholder="Search tenant / property / unit..."
            onkeyup="renderLeases()"
            class="w-full md:w-96 border rounded-xl px-4 py-3 shadow-sm">
    </div>

    {{-- TABLE --}}
    <div class="data-table-container overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left border-b border-gray-100">
                    <th class="p-6">Tenant & Unit</th>
                    <th class="p-6">Lease Term</th>
                    <th class="p-6">Monthly Rent</th>
                    <th class="p-6">Deposit</th>
                    <th class="p-6">Status</th>
                    <th class="p-6 text-right">Actions</th>
                </tr>
            </thead>

            <tbody id="leaseTable"></tbody>
        </table>
    </div>

    {{-- SUMMARY --}}
    <div class="mt-8 p-6 bg-linen rounded-[28px] border border-clay-warm/30 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-clay-warm shadow-sm">
                <i class="fas fa-bell"></i>
            </div>

            <div>
                <h4 class="font-bold text-forest-deep">Lease Renewals</h4>
                <p class="text-sm text-forest-deep/60" id="renewalText">
                    You have 0 leases expiring within the next 30 days.
                </p>
            </div>
        </div>

        <button onclick="showRenewals()"
            class="text-forest-deep font-bold text-sm underline hover:text-moss-green">
            View Renewal Pipeline
        </button>
    </div>

</div>



{{-- MODAL --}}
<div id="leaseModal"
class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-3xl p-8 max-h-[92vh] overflow-y-auto">

        <div class="flex justify-between items-center mb-6">
            <h3 id="modalTitle" class="text-2xl font-bold text-forest-deep">
                Draft New Lease
            </h3>

            <button onclick="closeLeaseModal()" class="text-xl text-gray-500">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="leaseForm" class="grid grid-cols-2 gap-4">

            <input id="tenant" type="text" placeholder="Tenant Name"
                class="border rounded-xl px-4 py-3" required>

            <input id="property" type="text" placeholder="Property Name"
                class="border rounded-xl px-4 py-3" required>

            <input id="unit" type="text" placeholder="Unit"
                class="border rounded-xl px-4 py-3" required>

            <input id="rent" type="number" placeholder="Monthly Rent"
                class="border rounded-xl px-4 py-3" required>

            <input id="deposit" type="number" placeholder="Deposit"
                class="border rounded-xl px-4 py-3" required>

            <input id="start_date" type="date"
                class="border rounded-xl px-4 py-3" required>

            <input id="end_date" type="date"
                class="border rounded-xl px-4 py-3" required>

            <select id="status"
                class="border rounded-xl px-4 py-3">
                <option>Active</option>
                <option>Renewing</option>
                <option>Expired</option>
            </select>

            <select id="lease_type"
                class="border rounded-xl px-4 py-3">
                <option>12 Month Fixed</option>
                <option>6 Month Fixed</option>
                <option>Month to Month</option>
            </select>

            <textarea id="notes"
                placeholder="Notes"
                class="border rounded-xl px-4 py-3 col-span-2"></textarea>

            <button type="submit" class="btn-main col-span-2">
                Save Lease
            </button>

        </form>

    </div>
</div>



<script>
let leases = JSON.parse(localStorage.getItem('leases')) || [];
let editId = null;

/* WAIT UNTIL PAGE LOAD */
window.onload = function(){

renderLeases();

}

/* ELEMENT */
function el(id){
    return document.getElementById(id);
}

/* OPEN MODAL */
function openLeaseModal(){

    editId = null;

    el('leaseForm').reset();
    el('modalTitle').innerText = 'Draft New Lease';

    el('leaseModal').classList.remove('hidden');
    el('leaseModal').classList.add('flex');
}

/* CLOSE MODAL */
function closeLeaseModal(){

    el('leaseModal').classList.add('hidden');
    el('leaseModal').classList.remove('flex');
}

/* SAVE STORAGE */
function saveLeases(){
    localStorage.setItem('leases', JSON.stringify(leases));
}

/* ADD FORM */
el('leaseForm').onsubmit = function(e){

    e.preventDefault();

    let data = {

        id: editId ? editId : Date.now().toString(),

        tenant: el('tenant').value,
        property: el('property').value,
        unit: el('unit').value,

        rent: el('rent').value,
        deposit: el('deposit').value,

        start_date: el('start_date').value,
        end_date: el('end_date').value,

        status: el('status').value,
        lease_type: el('lease_type').value,

        notes: el('notes').value
    };

    if(editId){

        let index = leases.findIndex(x => x.id == editId);
        leases[index] = data;

    }else{
        leases.push(data);
    }

    saveLeases();
    renderLeases();
    closeLeaseModal();
}

/* RENDER */
function renderLeases(){

    let table = el('leaseTable');

    table.innerHTML = '';

    if(leases.length == 0){

        table.innerHTML = `
        <tr>
            <td colspan="6" class="p-10 text-center text-gray-500">
                No leases found
            </td>
        </tr>
        `;

        return;
    }

    leases.forEach(l => {

        table.innerHTML += `
        <tr class="border-b">

            <td class="p-6">
                ${l.tenant}<br>
                <small>${l.property} - ${l.unit}</small>
            </td>

            <td class="p-6">
                ${l.start_date} - ${l.end_date}
            </td>

            <td class="p-6">$${l.rent}</td>

            <td class="p-6">$${l.deposit}</td>

            <td class="p-6">${l.status}</td>

            <td class="p-6 text-right">

                <button onclick="editLease('${l.id}')" class="text-green-500 mr-2">
                    Edit
                </button>

                <button onclick="deleteLease('${l.id}')" class="text-red-500">
                    Delete
                </button>

            </td>

        </tr>
        `;
    });
}

/* DELETE */
function deleteLease(id){

    leases = leases.filter(x => x.id != id);

    saveLeases();
    renderLeases();
}

/* EDIT */
function editLease(id){

    let l = leases.find(x => x.id == id);

    if(!l) return;

    editId = id;

    el('tenant').value = l.tenant;
    el('property').value = l.property;
    el('unit').value = l.unit;

    el('rent').value = l.rent;
    el('deposit').value = l.deposit;

    el('start_date').value = l.start_date;
    el('end_date').value = l.end_date;

    el('status').value = l.status;
    el('lease_type').value = l.lease_type;

    el('notes').value = l.notes;

    el('modalTitle').innerText = 'Edit Lease';

    openLeaseModal();
}
</script>

@endsection