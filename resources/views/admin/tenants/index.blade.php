@extends('layouts.admin')

@section('content')

<div class="fade-in">

    {{-- HEADER --}}
    <header class="mb-10 flex justify-between items-center">
        <h2 class="text-4xl font-bold text-forest-deep">
            Tenant Directory
        </h2>

        <button type="button" onclick="openTenantModal()" class="btn-main">
            <i class="fas fa-plus mr-2"></i> Add Tenant
        </button>
    </header>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="mb-6 bg-green-100 text-green-700 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABLE (BLADE ONLY) --}}
    <div class="bg-white rounded-2xl shadow overflow-x-auto">

        <table class="w-full">

            <thead>
                <tr>
                    <th class="text-left p-4">Full Name</th>
                    <th class="text-left">Phone</th>
                    <th class="text-left">Email</th>


                </tr>
            </thead>

            <tbody>

                @forelse($tenants as $tenant)

                <tr class="border-t">

                    {{-- NAME --}}
                    <td class="p-4">
                        <div class="font-bold text-forest-deep align-left">
                            {{ $tenant->full_name }}
                        </div>
                    </td>

                    <td>{{ $tenant->phone }}</td>
                    <td>{{$tenant->email}}


                      

                </tr>

                @empty

                <tr>
                    <td colspan="7" class="text-center p-6 text-gray-500">
                        No tenants found.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- MODAL (ONLY FORM, NO JS DATA LOGIC) --}}
<div id="tenantModal"
class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl p-8">

        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-forest-deep">
                Add New Tenant
            </h3>

            <button type="button"
                onclick="closeTenantModal()"
                class="text-gray-500 text-xl">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- FORM --}}
        <form method="POST" action="{{ route('admin.tenants.store') }}"
              class="grid grid-cols-2 gap-4">

            @csrf

            <input name="name" placeholder="Full Name"
                class="border rounded-xl p-3" required>

            <input name="email" placeholder="Email"
                class="border rounded-xl p-3">

            <input name="phone" placeholder="Phone"
                class="border rounded-xl p-3">

            <button class="btn-main col-span-2">
                Save Tenant
            </button>

        </form>
        

    </div>

</div>


{{-- ONLY UI JS --}}
<script>
function openTenantModal() {
    document.getElementById('tenantModal').classList.remove('hidden');
    document.getElementById('tenantModal').classList.add('flex');
}

function closeTenantModal() {
    document.getElementById('tenantModal').classList.add('hidden');
    document.getElementById('tenantModal').classList.remove('flex');
}
</script>


@endsection