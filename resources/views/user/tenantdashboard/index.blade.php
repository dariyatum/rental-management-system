@extends('layouts.app')

@section('content')
<div class="mb-10">
    <p class="text-[10px] font-bold text-text-muted uppercase tracking-widest mb-1">Welcome Back</p>
    <h1 class="text-3xl font-bold text-forest-deep">Tenant Dashboard</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-border-soft">
        <p class="text-[10px] font-bold text-text-muted uppercase tracking-widest">My Unit</p>
        <p class="text-2xl font-bold text-forest-deep mt-2">Room A101</p>
        <p class="text-xs text-moss-green font-medium mt-1">Sunset Heights</p>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border border-border-soft">
        <p class="text-[10px] font-bold text-text-muted uppercase tracking-widest">Lease Period</p>
        <p class="text-lg font-bold text-forest-deep mt-2">Oct 2025 → Oct 2026</p>
        <p class="text-xs text-text-muted mt-1 italic">Active Agreement</p>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border border-border-soft">
        <p class="text-[10px] font-bold text-text-muted uppercase tracking-widest">Last Payment</p>
        <p class="text-2xl font-bold text-forest-deep mt-2">$1,250.00</p>
        <p class="text-xs text-text-muted mt-1">April 01, 2026</p>
    </div>

    <div class="bg-[#E9F2E9] p-6 rounded-3xl border border-[#DDE5D8]">
        <p class="text-[10px] font-bold text-[#4A6741] uppercase tracking-widest">Status</p>
        <p class="text-2xl font-bold text-[#4A6741] mt-2">Paid</p>
        <p class="text-xs text-[#4A6741]/70 mt-1">No pending dues</p>
    </div>
</div>

<div class="bg-forest-deep rounded-[32px] p-10 text-white flex justify-between items-center shadow-lg">
    <div>
        <h3 class="text-xl font-bold">Need assistance?</h3>
        <p class="text-slate-400 text-sm mt-2">Submit a maintenance request for any issues in your unit.</p>
    </div>
    <button class="bg-moss-green px-8 py-4 rounded-2xl font-bold uppercase text-[10px] tracking-widest hover:scale-105 transition-transform">
        New Request
    </button>
</div>
@endsection