@extends('layouts.app')

@section('title', 'Free Kundali Generation - BhagyVidhan')

@section('content')
<section class="py-16 bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="container mx-auto px-4">
        
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-indigo-700">
                Generate Your Free Janam Kundali
            </h1>
            <p class="mt-4 text-lg sm:text-xl text-gray-600 max-w-xl mx-auto">
                Enter your birth details to get a detailed astrological report instantly.
            </p>
        </div>

        <!-- Form Card -->
        <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-2xl p-8 sm:p-12">
            <form action="{{ route('kundali.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Full Name -->
                <div>
                    <label for="name" class="block text-gray-700 font-semibold mb-2">Full Name</label>
                    <input type="text" id="name" name="name" required
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        class="w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                <!-- Date & Time -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="birth_date" class="block text-gray-700 font-semibold mb-2">Date of Birth</label>
                        <input type="date" id="birth_date" name="birth_date" required
                            value="{{ old('birth_date') }}"
                            class="w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="birth_time" class="block text-gray-700 font-semibold mb-2">Time of Birth</label>
                        <input type="time" id="birth_time" name="birth_time" required
                            value="{{ old('birth_time') }}"
                            class="w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>

                <!-- Birth Place -->
                <div>
                    <label for="birth_place" class="block text-gray-700 font-semibold mb-2">Place of Birth</label>
                    <input type="text" id="birth_place" name="birth_place" required
                        value="{{ old('birth_place') }}"
                        placeholder="City, State, Country"
                        class="w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit"
                        class="bg-gradient-to-r from-indigo-500 to-indigo-700 text-white font-bold px-8 py-4 rounded-2xl shadow-lg hover:scale-105 hover:shadow-xl transition-transform duration-300">
                        Generate Kundali
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>
@endsection
