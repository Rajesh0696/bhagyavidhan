@extends('layouts.app')

@section('title', 'Kundali for ' . $kundali->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10 space-y-10">

    <!-- Header -->
    <div class="text-center space-y-2">
        <h1 class="text-4xl font-extrabold text-indigo-600">{{ $kundali->name }}'s Janam Kundali</h1>
        <p class="text-gray-500 text-lg">
            {{ $kundali->birth_datetime->format('F j, Y, g:i A') }} - {{ $kundali->birth_place }}
        </p>
    </div>

    <!-- Basic Panchang Details -->
    <div class="bg-gradient-to-r from-indigo-50 to-indigo-100 shadow-lg rounded-xl p-6">
        <h3 class="text-xl font-bold text-indigo-700 mb-4 border-b border-indigo-300 pb-2">Basic Panchang Details</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-gray-700">
            @foreach($kundali->kundali_data['basic_details'] as $key => $value)
            <div class="bg-white p-3 rounded shadow hover:shadow-lg transition">
                <span class="font-semibold">{{ ucwords(str_replace('_', ' ', $key)) }}:</span> {{ $value }}
            </div>
            @endforeach
        </div>
    </div>

    <!-- Astrological Charts -->
    <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 shadow-lg rounded-xl p-6">
        <h3 class="text-xl font-bold text-yellow-700 mb-6 border-b border-yellow-300 pb-2">Astrological Charts</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-center">
            <div class="bg-white rounded-xl shadow p-4 hover:shadow-2xl transition">
                <h4 class="font-semibold mb-2 text-yellow-800">Lagna Chart</h4>
                <img src="{{ $kundali->kundali_data['charts']['lagna'] }}" class="mx-auto rounded" alt="Lagna Chart">
            </div>
            <div class="bg-white rounded-xl shadow p-4 hover:shadow-2xl transition">
                <h4 class="font-semibold mb-2 text-yellow-800">Navamsa Chart</h4>
                <img src="{{ $kundali->kundali_data['charts']['navamsa'] }}" class="mx-auto rounded" alt="Navamsa Chart">
            </div>
        </div>
    </div>

    <!-- Planetary Positions -->
    <div class="bg-gradient-to-r from-green-50 to-green-100 shadow-lg rounded-xl p-6">
        <h3 class="text-xl font-bold text-green-700 mb-4 border-b border-green-300 pb-2">Planetary Positions</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-green-200 text-green-900">
                    <tr>
                        <th class="px-4 py-2 text-left">Planet</th>
                        <th class="px-4 py-2 text-left">Rashi (Sign)</th>
                        <th class="px-4 py-2 text-left">House</th>
                        <th class="px-4 py-2 text-left">Degree</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @foreach($kundali->kundali_data['planetary_positions'] as $planet => $details)
                    <tr class="border-b hover:bg-green-50 transition">
                        <td class="px-4 py-2">{{ $planet }}</td>
                        <td class="px-4 py-2">{{ $details['rashi'] }}</td>
                        <td class="px-4 py-2">{{ $details['house'] }}</td>
                        <td class="px-4 py-2">{{ $details['degree'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Predictions -->
    <div class="bg-gradient-to-r from-pink-50 to-pink-100 shadow-lg rounded-xl p-6">
        <h3 class="text-xl font-bold text-pink-700 mb-4 border-b border-pink-300 pb-2">Predictions</h3>
        <div class="space-y-4 text-gray-700">
            @foreach($kundali->kundali_data['predictions'] as $key => $value)
                <div class="bg-white p-4 rounded shadow hover:shadow-md transition">
                    <h5 class="font-semibold text-pink-800">{{ ucwords(str_replace('_', ' ', $key)) }}</h5>
                    <p class="mt-1">{{ $value }}</p>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
