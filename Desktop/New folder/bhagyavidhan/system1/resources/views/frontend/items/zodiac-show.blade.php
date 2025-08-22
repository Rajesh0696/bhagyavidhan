@extends('layouts.app')

@section('title', 'Home')
@section('content')
<div class="max-w-4xl mx-auto py-12 px-6 bg-white rounded-lg shadow-md">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">{{ $zodiac->name }}</h1>
        <p class="text-sm text-gray-500">{{ $zodiac->date_range }}</p>
    </div>

    <div class="prose max-w-none prose-p:mb-4 prose-li:marker:text-purple-500 prose-h3:text-purple-700">
        {!! $zodiac->description !!}
    </div>

    <div class="mt-10 text-center">
        <a href="{{ url('/') }}" class="text-purple-600 underline hover:text-purple-800 transition">← Back to Zodiac List</a>
    </div>
</div>

@endsection