@extends('layouts.admin')

@section('content')

<div class="fade-in">

    {{-- HEADER --}}
    <div class="flex justify-between items-start mb-10">

        <div>
            <h2 class="text-4xl font-bold text-forest-deep">
                {{ $property->name }}
            </h2>

            <p class="text-gray-500">
                {{ $property->type }} • {{ $property->address }}
            </p>
        </div>

        <div class="flex gap-3">

            <a href="{{ route('admin.properties.edit',$property->id) }}"
               class="bg-green-500 text-white px-4 py-2 rounded-xl">
                <i class="fas fa-edit mr-1"></i> Edit
            </a>

            <form method="POST"
                  action="{{ route('admin.properties.destroy',$property->id) }}">
                @csrf
                @method('DELETE')

                <button onclick="return confirm('Delete this property?')"
                        class="bg-red-500 text-white px-4 py-2 rounded-xl">
                    <i class="fas fa-trash mr-1"></i> Delete
                </button>
            </form>

        </div>

    </div>


    {{-- IMAGE + STATUS --}}
    <div class="grid md:grid-cols-2 gap-8 mb-10">

        <img src="{{ asset($property->image) }}"
             class="w-full h-[350px] object-cover rounded-2xl shadow">

        <div class="bg-white p-6 rounded-2xl shadow">

            <h3 class="text-2xl font-bold mb-4">Property Details</h3>

            <div class="space-y-3 text-sm">

                <p><b>Owner:</b> {{ $property->owner ?? '-' }}</p>
                <p><b>Manager:</b> {{ $property->manager ?? '-' }}</p>
                <p><b>Built:</b> {{ $property->built ?? '-' }}</p>
                <p><b>Status:</b> {{ $property->status }}</p>

            </div>

        </div>

    </div>


    {{-- STATS --}}
    @php
        $income = $property->occupied * $property->rent;
        $profit = $income - $property->expenses;
        $vacant = $property->units - $property->occupied;
    @endphp

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">

        <div class="stat-card p-6">
            <p class="text-xs uppercase text-gray-500">Units</p>
            <h3 class="text-3xl font-bold">{{ $property->units }}</h3>
        </div>

        <div class="stat-card p-6">
            <p class="text-xs uppercase text-gray-500">Occupied</p>
            <h3 class="text-3xl font-bold">{{ $property->occupied }}</h3>
        </div>

        <div class="stat-card p-6">
            <p class="text-xs uppercase text-gray-500">Vacant</p>
            <h3 class="text-3xl font-bold">{{ $vacant }}</h3>
        </div>

        <div class="stat-card p-6">
            <p class="text-xs uppercase text-gray-500">Rent</p>
            <h3 class="text-3xl font-bold">${{ $property->rent }}</h3>
        </div>

    </div>


    {{-- FINANCIAL --}}
    <div class="grid md:grid-cols-2 gap-6 mb-10">

        <div class="bg-white p-6 rounded-2xl shadow">

            <h4 class="font-bold mb-4">Financial Overview</h4>

            <p><b>Monthly Income:</b> ${{ $income }}</p>
            <p><b>Expenses:</b> ${{ $property->expenses }}</p>
            <p class="text-lg font-bold mt-2 text-green-600">
                Profit: ${{ $profit }}
            </p>

        </div>

        <div class="bg-white p-6 rounded-2xl shadow">

            <h4 class="font-bold mb-4">Additional Info</h4>

            <p><b>Floors:</b> {{ $property->floors ?? '-' }}</p>

            <p class="mt-3">
                <b>Amenities:</b><br>
                {{ $property->amenities ?? '-' }}
            </p>

        </div>

    </div>


    {{-- NOTES --}}
    <div class="bg-white p-6 rounded-2xl shadow">

        <h4 class="font-bold mb-2">Notes</h4>

        <p class="text-gray-600">
            {{ $property->notes ?? 'No notes available.' }}
        </p>

    </div>

</div>

@endsection