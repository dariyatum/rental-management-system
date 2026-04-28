@extends('layouts.admin')

@section('content')
<div class="fade-in">

    {{-- HEADER --}}
    <header class="mb-10 flex justify-between items-end">
        <div>
            <p class="text-moss-green font-semibold text-sm uppercase tracking-widest mb-2">
                Overview
            </p>

            <h2 class="text-4xl font-bold text-forest-deep">
                Portfolio Summary
            </h2>
        </div>

        <div class="text-right">
            <p class="text-forest-deep/60 font-medium">
                {{ now()->format('F, Y') }}
            </p>

            <p class="text-2xl font-bold text-forest-deep">
                Good Morning, Admin 🌿
            </p>
        </div>
    </header>


    {{-- STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

        <div class="stat-card p-8 relative overflow-hidden">
            <p class="text-forest-deep/50 font-bold text-xs uppercase tracking-widest">
                Total Properties
            </p>

            <h3 id="totalProperties"
                class="text-4xl font-extrabold mt-2 text-forest-deep">
                0
            </h3>

            <i class="fas fa-building absolute -right-4 -bottom-4 text-8xl text-clay-warm/10"></i>
        </div>


        <div class="stat-card p-8 relative overflow-hidden">
            <p class="text-forest-deep/50 font-bold text-xs uppercase tracking-widest">
                Active Leases
            </p>

            <h3 id="activeLeases"
                class="text-4xl font-extrabold mt-2 text-forest-deep">
                0
            </h3>

            <i class="fas fa-file-signature absolute -right-4 -bottom-4 text-8xl text-clay-warm/10"></i>
        </div>


        <div class="stat-card p-8 bg-[#1B2B2B] text-white relative overflow-hidden">
            <p class="text-white/50 font-bold text-xs uppercase tracking-widest">
                Est. Revenue
            </p>

            <h3 id="totalRevenue"
                class="text-4xl font-extrabold mt-2">
                $0
            </h3>
        </div>

    </div>



    {{-- CONTENT --}}
    <div class="grid lg:grid-cols-2 gap-8">

        {{-- PROPERTY LIST --}}
        <div class="data-table-container p-6">

            <div class="flex justify-between items-center mb-6">
                <h4 class="font-bold text-lg">
                    Property List
                </h4>

                <span id="propertyCount"
                    class="text-sm text-gray-500">
                    0 Items
                </span>
            </div>

            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3">Property</th>
                        <th class="text-left py-3">Units</th>
                        <th class="text-left py-3">Address</th>
                    </tr>
                </thead>

                <tbody id="propertyTable"></tbody>
            </table>

        </div>



        {{-- QUICK ACTIONS --}}
        <div class="data-table-container p-6">

            <h4 class="font-bold text-lg mb-6">
                Quick Actions
            </h4>

            <div class="grid grid-cols-2 gap-4">

                <button onclick="window.location.href='/admin/properties'"
                    class="p-4 rounded-2xl bg-[#E8F0E5] text-[#1B2B2B] flex flex-col items-center gap-2">

                    <i class="fas fa-building text-2xl"></i>
                    <span class="text-xs font-bold uppercase">
                        Manage Property
                    </span>
                </button>


                <button onclick="window.location.href='/admin/leases'"
                    class="p-4 rounded-2xl bg-[#FFF5E8] text-[#1B2B2B] flex flex-col items-center gap-2">

                    <i class="fas fa-file-signature text-2xl"></i>
                    <span class="text-xs font-bold uppercase">
                        Lease
                    </span>
                </button>


                <button onclick="window.location.href='/admin/tenants'"
                    class="p-4 rounded-2xl bg-[#F2F2F2] text-[#1B2B2B] flex flex-col items-center gap-2">

                    <i class="fas fa-users text-2xl"></i>
                    <span class="text-xs font-bold uppercase">
                        Tenants
                    </span>
                </button>


                <button onclick="refreshDashboard()"
                    class="p-4 rounded-2xl bg-[#1B2B2B] text-white flex flex-col items-center gap-2">

                    <i class="fas fa-rotate text-2xl"></i>
                    <span class="text-xs font-bold uppercase">
                        Refresh
                    </span>
                </button>

            </div>

        </div>

    </div>
</div>



<script>

/* LOAD DATA */
function getProperties(){
    return JSON.parse(localStorage.getItem('properties')) || [];
}

function getLeases(){
    return JSON.parse(localStorage.getItem('leases')) || [];
}


/* DASHBOARD */
function refreshDashboard(){

    let properties = getProperties();
    let leases = getLeases();

    /* PROPERTY COUNT */
    document.getElementById('totalProperties').innerText = properties.length;

    /* ACTIVE LEASES */
    let active = leases.filter(x => x.status === 'Active').length;
    document.getElementById('activeLeases').innerText = active;

    /* REVENUE */
    let revenue = 0;

    leases.forEach(x => {
        if(x.status === 'Active'){
            revenue += Number(x.rent || 0);
        }
    });

    document.getElementById('totalRevenue').innerText =
        '$' + revenue.toLocaleString();

    /* PROPERTY TABLE */
    let table = document.getElementById('propertyTable');
    table.innerHTML = '';

    if(properties.length === 0){

        table.innerHTML = `
        <tr>
            <td colspan="3" class="py-6 text-center text-gray-500">
                No properties found
            </td>
        </tr>
        `;

    }else{

        properties.forEach(p => {

            table.innerHTML += `
            <tr class="border-b">

                <td class="py-4 font-semibold">
                    ${p.name}
                </td>

                <td class="py-4">
                    ${p.units}
                </td>

                <td class="py-4 text-sm text-gray-500">
                    ${p.address}
                </td>

            </tr>
            `;
        });
    }

    document.getElementById('propertyCount').innerText =
        properties.length + ' Items';
}

/* INIT */
refreshDashboard();

</script>

@endsection