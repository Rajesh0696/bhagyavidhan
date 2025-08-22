@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-6">Free Kundali Generator</h1>

    <!-- Kundali Form -->
    <form action="{{ route('kundali.generate') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow-md">
        @csrf
        <div>
            <label class="block text-gray-700 font-semibold mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-1">Date of Birth</label>
            <input type="date" name="dob" value="{{ old('dob') }}" class="w-full border rounded px-3 py-2">
            @error('dob') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-1">Time of Birth</label>
            <input type="time" name="time" value="{{ old('time') }}" class="w-full border rounded px-3 py-2">
            @error('time') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-gray-700 font-semibold mb-1">Place of Birth</label>
            <input type="text" name="place" value="{{ old('place') }}" class="w-full border rounded px-3 py-2">
            @error('place') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 transition">
            Generate Kundali
        </button>
    </form>

    <!-- Display Kundali -->
    @isset($kundali)
        @foreach($kundali as $section => $details)
            <div class="bg-gray-50 p-6 rounded shadow-md">
                <h2 class="text-2xl font-semibold mb-4">{{ ucfirst($section) }} Details</h2>
                <ul class="list-disc list-inside space-y-1 text-gray-700">
                    @foreach($details as $key => $value)
                        <li><strong>{{ $key }}:</strong> {{ $value }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    @endisset

</div>
@endsection
