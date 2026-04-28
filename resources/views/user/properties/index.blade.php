@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <div class="mb-10">
        <h1 class="text-3xl font-bold text-forest-deep">Account Settings</h1>
        <p class="text-text-muted text-sm mt-1">Manage your personal information and contact details.</p>
    </div>

    <div class="bg-white rounded-[32px] p-10 shadow-sm border border-border-soft">
        <form action="#" class="space-y-8">
            @csrf
            <div class="flex items-center gap-6 pb-8 border-b border-border-soft">
                <div class="w-20 h-20 bg-sage-light rounded-3xl flex items-center justify-center text-2xl font-black text-forest-deep shadow-inner">
                    AJ
                </div>
                <div>
                    <h3 class="font-bold text-forest-deep">Alex Johnson</h3>
                    <p class="text-xs text-text-muted">Tenant since Oct 2025</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="text-[10px] font-bold text-text-muted uppercase tracking-widest mb-2 block">Full Name</label>
                    <input type="text" name="name" value="Alex Johnson" 
                           class="w-full bg-bg-soft border-none rounded-2xl p-4 text-sm font-medium text-text-dark outline-none focus:ring-2 focus:ring-moss-green transition-all">
                </div>

                <div>
                    <label class="text-[10px] font-bold text-text-muted uppercase tracking-widest mb-2 block">Email Address</label>
                    <input type="email" name="email" value="alex.j@example.com" 
                           class="w-full bg-bg-soft border-none rounded-2xl p-4 text-sm font-medium text-text-dark outline-none focus:ring-2 focus:ring-moss-green transition-all">
                </div>

                <div>
                    <label class="text-[10px] font-bold text-text-muted uppercase tracking-widest mb-2 block">Phone Number</label>
                    <input type="text" name="phone" value="+1 (555) 012-3456" 
                           class="w-full bg-bg-soft border-none rounded-2xl p-4 text-sm font-medium text-text-dark outline-none focus:ring-2 focus:ring-moss-green transition-all">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-forest-deep text-white py-4 rounded-2xl font-bold uppercase text-[10px] tracking-[0.2em] shadow-lg hover:opacity-90 transition-all active:scale-95">
                    Update Profile Info
                </button>
            </div>
        </form>
    </div>
</div>
@endsection