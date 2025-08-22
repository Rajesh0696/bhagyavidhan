@extends('layouts.app')

@section('title', 'Home')
@section('content')

    <!-- Main -->
    <main class="flex-1 py-10 px-4 sm:px-8 lg:px-16 bg-gray-50">
    <!-- Card Start -->
    <div class="max-w-4xl mx-auto">
        <div class="group relative flex flex-col rounded-2xl border border-gray-200 overflow-hidden bg-white shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
            <!-- Image -->
            <div class="relative h-64 sm:h-72 md:h-80 lg:h-96 overflow-hidden bg-gray-100">
                <img src="{{ asset('/images/Elite.png') }}" alt="{{ $Elite->name }}"
                    class="w-full h-full object-cover object-center transition-transform duration-300 group-hover:scale-105">
                @if(isset($Elite->avg_rating) && $Elite->avg_rating > 4.5)
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-sm text-amber-700 text-xs font-semibold px-3 py-1 rounded-full border border-amber-200 shadow-sm">
                        <i class="fas fa-crown text-amber-500 mr-1"></i> Top Rated
                    </span>
                @endif
            </div>

            <!-- Content -->
            <div class="p-6 flex flex-col space-y-4">
                <div class="text-sm uppercase tracking-wide text-slate-500 font-medium">{{ $Elite->item_type }}</div>
                <h3 class="text-2xl font-semibold text-slate-800">
                    <a href="{{ route('items.show', $Elite->slug) }}" class="hover:text-slate-600 transition">
                        {{ $Elite->name }}
                    </a>
                </h3>

                <div class="flex items-center justify-between text-slate-700">
                    <div class="flex items-center space-x-1">
                        @if(isset($Elite->avg_rating))
                            <i class="fas fa-star text-yellow-400"></i>
                            <span class="text-sm font-medium">{{ number_format($Elite->avg_rating, 1) }}</span>
                        @else
                            <span class="text-xs font-medium bg-slate-100 px-2 py-1 rounded">New</span>
                        @endif
                    </div>
                    <p class="text-xl font-bold text-slate-900">₹{{ number_format($Elite->base_price, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Benefits Section -->
        <div class="mt-10 bg-white rounded-2xl shadow-lg p-6 sm:p-10 border border-gray-200">
            <h2 class="text-2xl font-bold text-slate-800 mb-4">🌟 Elite Tier Benefits Include:</h2>
            <ul class="space-y-3 text-slate-700">
                <li>✅ <strong>Priority Astrological Consultations</strong> — One-on-one sessions with top astrologers, prioritized just for you.</li>
                <li>✅ <strong>Personalized Monthly Forecasts</strong> — Get tailored insights based on your birth chart, not generic predictions.</li>
                <li>✅ <strong>Exclusive Pooja & Ritual Access</strong> — Be the first to book personalized Poojas, Homams & more.</li>
                <li>✅ <strong>Gemstone & Remedy Guidance</strong> — Curated spiritual tools to match your astrological needs.</li>
                <li>✅ <strong>Spiritual Content Library</strong> — Access to premium Vedic content, mantras, meditations, and more.</li>
                <li>✅ <strong>Special Festival & Transit Reports</strong> — Get updates customized for your personal impact.</li>
                <li>✅ <strong>Exclusive Discounts</strong> — Save on services, products, and temple bookings.</li>
            </ul>

            <div class="mt-8">
                <h3 class="text-xl font-semibold text-slate-800 mb-2">💫 Who Should Join the Elite Tier?</h3>
                <ul class="list-disc pl-6 text-slate-700 space-y-2">
                    <li>Seekers of spiritual depth and self-awareness</li>
                    <li>Individuals facing ongoing challenges in life</li>
                    <li>Devotees desiring priority access to rituals and consultations</li>
                    <li>Those serious about transforming their destiny</li>
                </ul>
            </div>

            <div class="mt-6 text-slate-700">
                <p><strong>Join the Bhagya Vidhan Elite Tier</strong> and experience astrology at its most powerful and personal. Where your insights are not just predictive — they're transformational.</p>
            </div>
        </div>
    </div>
</main>


@endsection