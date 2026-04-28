@extends('layouts.admin')

@section('content')
<div class="fade-in">

    {{-- HEADER --}}
    <header class="mb-10">
        <p class="text-moss-green font-semibold text-sm uppercase tracking-widest mb-2">
            Finance
        </p>

        <h2 class="text-4xl font-bold text-forest-deep">
            Payments Overview
        </h2>
    </header>


    {{-- STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10 round-12">

        <div class="stat-card p-8 bg-forest-deep text-forest-deep">
            <p class="text-forest-deep text-xs font-bold uppercase mb-1">
                Received This Month
            </p>

            <h3 id="receivedTotal"
                class="text-4xl font-black">
                $0
            </h3>
        </div>


        <div class="stat-card p-8 border-2  round-13 bg-forest-deep-900">
            <p class="text-terracotta text-xs font-bold uppercase mb-1">
                Pending Balance
            </p>

            <h3 id="pendingTotal"
                class="text-4xl font-black text-forest-deep">
                $0
            </h3>
        </div>

    </div>



    {{-- TABLE --}}
    <div class="data-table-container p-6">

        <div class="flex justify-between items-center mb-6">

            <h4 class="font-bold">
                Recent Transactions
            </h4>

            <button onclick="refreshPayments()"
                class="text-sm font-bold text-moss-green hover:underline">
                Refresh
            </button>

        </div>

        <table class="w-full">

            <thead>
                <tr class="text-left text-xs text-moss-green uppercase border-b border-gray-100">
                    <th class="pb-4">Date</th>
                    <th class="pb-4">Tenant</th>
                    <th class="pb-4">Amount</th>
                    <th class="pb-4">Method</th>
                    <th class="pb-4">Status</th>
                </tr>
            </thead>

            <tbody id="paymentTable"></tbody>

        </table>

    </div>

</div>



<script>

/*
Expected localStorage:

leases = [
 {
   tenant:"Sarah",
   rent:"1200",
   payment:"Paid"
 }
]

Optional manual payment data:
payments = []
*/


function getLeases(){
    return JSON.parse(localStorage.getItem('leases')) || [];
}

function getPayments(){
    return JSON.parse(localStorage.getItem('payments')) || [];
}


/* FORMAT DATE */
function todayDate(){
    return new Date().toLocaleDateString('en-US',{
        month:'short',
        day:'numeric',
        year:'numeric'
    });
}


/* REFRESH */
function refreshPayments(){

    let leases = getLeases();
    let payments = getPayments();

    let received = 0;
    let pending = 0;

    let rows = [];

    /* AUTO GENERATE FROM LEASES */
    leases.forEach(x => {

        let rent = Number(x.rent || 0);

        if(x.payment === 'Paid'){
            received += rent;
        }else{
            pending += rent;
        }

        rows.push({
            date: todayDate(),
            tenant: x.tenant || '-',
            amount: rent,
            method: 'Lease Payment',
            status: x.payment || 'Pending'
        });

    });

    /* EXTRA MANUAL PAYMENTS */
    payments.forEach(x => {

        let amt = Number(x.amount || 0);

        if(x.status === 'Paid'){
            received += amt;
        }else{
            pending += amt;
        }

        rows.push({
            date: x.date,
            tenant: x.tenant,
            amount: amt,
            method: x.method,
            status: x.status
        });

    });


    /* TOTALS */
    document.getElementById('receivedTotal').innerText =
        '$' + received.toLocaleString();

    document.getElementById('pendingTotal').innerText =
        '$' + pending.toLocaleString();


    /* TABLE */
    let table = document.getElementById('paymentTable');
    table.innerHTML = '';

    if(rows.length === 0){

        table.innerHTML = `
        <tr>
            <td colspan="5" class="py-8 text-center text-gray-500">
                No transactions found
            </td>
        </tr>
        `;

        return;
    }

    rows.reverse();

    rows.forEach(r => {

        let badge = '';

        if(r.status === 'Paid'){
            badge = `
                <span class="text-emerald-600 font-bold">
                    <i class="fas fa-check-circle mr-1"></i> Paid
                </span>
            `;
        }else if(r.status === 'Pending'){
            badge = `
                <span class="text-yellow-600 font-bold">
                    <i class="fas fa-clock mr-1"></i> Pending
                </span>
            `;
        }else{
            badge = `
                <span class="text-red-500 font-bold">
                    <i class="fas fa-circle-exclamation mr-1"></i> Overdue
                </span>
            `;
        }

        table.innerHTML += `
        <tr class="text-sm border-b">

            <td class="py-4">${r.date}</td>

            <td class="font-bold">
                ${r.tenant}
            </td>

            <td class="font-bold text-forest-deep">
                $${r.amount.toLocaleString()}
            </td>

            <td>${r.method}</td>

            <td>${badge}</td>

        </tr>
        `;
    });

}


/* INIT */
refreshPayments();

</script>

@endsection