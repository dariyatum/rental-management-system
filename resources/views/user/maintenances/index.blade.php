@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <div class="lg:col-span-1">
        <div class="bg-white p-8 rounded-[32px] shadow-sm border border-border-soft sticky top-10">
            <h3 class="text-xl font-bold text-forest-deep mb-6">Submit Request</h3>
            <form action="#" class="space-y-5">
                <div>
                    <label class="text-[10px] font-bold text-text-muted uppercase tracking-widest mb-2 block">Title</label>
                    <input type="text" class="w-full bg-bg-soft border-none rounded-2xl p-4 text-sm outline-none focus:ring-2 focus:ring-moss-green" placeholder="What needs fixing?">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-text-muted uppercase tracking-widest mb-2 block">Description</label>
                    <textarea class="w-full bg-bg-soft border-none rounded-2xl p-4 text-sm outline-none focus:ring-2 focus:ring-moss-green h-32" placeholder="Describe the issue..."></textarea>
                </div>
                <button class="w-full bg-forest-deep text-white py-4 rounded-2xl font-bold uppercase text-[10px] tracking-widest transition-all active:scale-95">Send Request</button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <h3 class="text-xl font-bold text-forest-deep mb-6">Request History</h3>
        <div class="space-y-4">
            <div class="bg-white p-6 rounded-[24px] border border-border-soft flex justify-between items-center">
                <div class="flex items-center gap-6">
                    <div class="w-2 h-10 bg-moss-green rounded-full"></div>
                    <div>
                        <h4 class="font-bold text-forest-deep">Broken Window Lock</h4>
                        <p class="text-xs text-text-muted">Submitted: Apr 20, 2026</p>
                    </div>
                </div>
                <span class="bg-[#E9F2E9] text-[#4A6741] px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest">Completed</span>
            </div>

            <div class="bg-white p-6 rounded-[24px] border border-border-soft flex justify-between items-center">
                <div class="flex items-center gap-6">
                    <div class="w-2 h-10 bg-orange-400 rounded-full"></div>
                    <div>
                        <h4 class="font-bold text-forest-deep">Kitchen Sink Leak</h4>
                        <p class="text-xs text-text-muted">Submitted: Apr 27, 2026</p>
                    </div>
                </div>
                <span class="bg-orange-50 text-orange-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border border-orange-100">In Progress</span>
            </div>
        </div>
    </div>
</div>
@endsection