@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <img src="{{ asset('storage/'.$unit->image) }}"
         class="w-full h-96 object-cover rounded-2xl mb-8">

    <h1 class="text-4xl font-bold mb-6">
        Unit {{ $unit->unit_number }}
    </h1>

    <div class="grid grid-cols-2 gap-6">

        <div class="bg-white p-6 rounded-xl shadow">
            <p><strong>ID:</strong> {{ $unit->id }}</p>
            <p><strong>Property ID:</strong> {{ $unit->property_id }}</p>
            <p><strong>Floor:</strong> {{ $unit->floor }}</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <p><strong>Type:</strong> {{ $unit->type }}</p>
            <p><strong>Status:</strong> {{ $unit->status }}</p>
            <p><strong>Price:</strong> ${{ $unit->price }}</p>
        </div>

    </div>

</div>

@endsection