@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-forest-deep mb-8">Lease Details</h1>
    
    <div class="bg-white rounded-[32px] shadow-sm border border-border-soft overflow-hidden">
        <div class="p-10 space-y-12">
            <div class="grid grid-cols-2 gap-10">
                <div>
                    <label class="text-[10px] font-bold text-text-muted uppercase tracking-widest block mb-2">Property Name</label>
                    <p class="text-xl font-bold text-forest-deep">Sunset Heights</p>
                </div>
                <div class="text-right">
                    <label class="text-[10px] font-bold text-text-muted uppercase tracking-widest block mb-2">Unit Number</label>
                    <p class="text-xl font-bold text-forest-deep">Room A101</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-10 pt-10 border-t border-border-soft">
                <div>
                    <label class="text-[10px] font-bold text-text-muted uppercase tracking-widest block mb-2">Start Date</label>
                    <p class="text-lg font-semibold text-text-dark">October 01, 2025</p>
                </div>
                <div class="text-right">
                    <label class="text-[10px] font-bold text-text-muted uppercase tracking-widest block mb-2">End Date</label>
                    <p class="text-lg font-semibold text-text-dark">October 01, 2026</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-10 pt-10 border-t border-border-soft">
                <div>
                    <label class="text-[10px] font-bold text-text-muted uppercase tracking-widest block mb-2">Monthly Rent</label>
                    <p class="text-3xl font-bold text-forest-deep">$1,250.00</p>
                </div>
                <div class="text-right flex items-end justify-end">
                    <span class="bg-sage-light text-[#4A6741] px-6 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border border-[#DDE5D8]">
                        Active Status
                    </span>
                </div>
            </div>
        </div>
        <div class="bg-bg-soft px-10 py-6 border-t border-border-soft text-center">
            <p class="text-xs text-text-muted italic italic">This is a read-only official record of your lease agreement.</p>
        </div>
    </div>
</div>
@endsection