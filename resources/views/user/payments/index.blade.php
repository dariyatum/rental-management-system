@extends('layouts.app')

@section('content')
<div class="flex justify-between items-end mb-10">
    <h1 class="text-3xl font-bold text-forest-deep">Payment History</h1>
    <button class="bg-moss-green text-white px-8 py-3 rounded-xl font-bold text-sm shadow-md hover:opacity-90">
        Pay Now
    </button>
</div>

<div class="bg-white rounded-[32px] overflow-hidden shadow-sm border border-border-soft">
    <table class="w-full text-left">
        <thead class="bg-bg-soft/50">
            <tr class="text-[10px] uppercase tracking-widest text-text-muted">
                <th class="px-8 py-5">Date</th>
                <th class="px-8 py-5">Method</th>
                <th class="px-8 py-5">Status</th>
                <th class="px-8 py-5 text-right">Amount</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border-soft">
            <tr class="hover:bg-bg-soft/20 transition-colors">
                <td class="px-8 py-6 text-sm text-text-dark">Apr 01, 2026</td>
                <td class="px-8 py-6 text-sm text-text-muted">Direct Deposit</td>
                <td class="px-8 py-6">
                    <span class="bg-[#E9F2E9] text-[#4A6741] px-3 py-1 rounded-full text-[10px] font-bold border border-[#DDE5D8]">PAID</span>
                </td>
                <td class="px-8 py-6 text-right font-bold text-forest-deep font-mono">$1,250.00</td>
            </tr>
            <tr class="hover:bg-bg-soft/20 transition-colors">
                <td class="px-8 py-6 text-sm text-text-dark">May 01, 2026</td>
                <td class="px-8 py-6 text-sm text-text-muted">Credit Card</td>
                <td class="px-8 py-6">
                    <span class="bg-orange-50 text-orange-600 px-3 py-1 rounded-full text-[10px] font-bold border border-orange-100 uppercase">Pending</span>
                </td>
                <td class="px-8 py-6 text-right font-bold text-forest-deep font-mono">$1,250.00</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection