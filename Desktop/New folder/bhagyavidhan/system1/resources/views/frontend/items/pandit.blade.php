@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-gray-50 via-white to-gray-50 min-h-screen">
    <div class="pt-6 pb-16">

        <!-- Breadcrumb -->
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:max-w-7xl lg:px-8 mb-6">
            <nav class="flex items-center space-x-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-gray-700 transition-colors">Home</a>
                <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                <a href="{{ route('items.index') }}" class="hover:text-gray-700 transition-colors">Items</a>
                <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                <span class="text-gray-900 font-medium">{{ $item->name }}</span>
            </nav>
        </div>

        <!-- Main content -->
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:max-w-7xl lg:px-8 lg:grid lg:grid-cols-2 lg:gap-x-16">

            <!-- Header Section -->
            <div class="pb-8 border-b border-gray-200/60 lg:col-span-2">
                <div class="flex items-start justify-between flex-wrap">
                    <div>
                        <h1 class="text-4xl font-light text-gray-900 tracking-tight">{{ $item->name }}</h1>
                       
                        @if(($item->item_type ?? null) === 'SERVICE')
                            <div class="mt-2 inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-video mr-2"></i>
                                Online Service
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center space-x-3 mt-4 md:mt-0">
                        <button type="button" class="p-3 rounded-full bg-white/80 backdrop-blur-sm shadow-sm border border-gray-200/60 text-gray-500 hover:text-rose-500 hover:bg-rose-50/70 transition-all" title="Add to Wishlist">
                            <i class="far fa-heart fa-lg"></i>
                        </button>
                        <button type="button" class="p-3 rounded-full bg-white/80 backdrop-blur-sm shadow-sm border border-gray-200/60 text-gray-500 hover:text-blue-600 hover:bg-blue-50/70 transition-all" title="Share">
                            <i class="fas fa-share-alt fa-lg"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Image gallery -->
            <div class="flex justify-center m-0 p-0">
                @php
                    $imageUrl = $item->images[0]->image_url ?? 'https://placehold.co/800x600';
                @endphp
                <div class="w-full max-w-md">
                    <img src="{{ $imageUrl }}" alt="{{ $item->name }}" class="w-full h-auto object-cover m-0 p-0 border-0 rounded-none shadow-none">
                </div>
            </div>

            <!-- Item info -->
            <div class="mt-8 lg:mt-0 lg:pl-6">
                <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-sm border border-gray-200/60 p-8">
                    <h2 class="text-2xl font-light tracking-tight text-gray-900">{{ $item->name }}</h2>
                             @php
                        $guruji = json_decode($item->details); // decode as object
                    @endphp

                   @if($guruji)
                        <p class="text-lg mt-3">
                            <span class="font-bold text-gray-900">Specialization:</span>
                            <span class="font-light text-gray-700">{{ $guruji->specialization ?? 'N/A' }}</span>
                        </p>

                        <p class="text-lg mt-3">
                            <span class="font-bold text-gray-900">Experience:</span>
                            <span class="font-light text-gray-700">{{ $guruji->experience ?? 'N/A' }}</span>
                        </p>

                        <p class="text-lg mt-3">
                            <span class="font-bold text-gray-900">Languages:</span>
                            <span class="font-light text-gray-700">{{ isset($guruji->languages) ? implode(', ', $guruji->languages) : 'N/A' }}</span>
                        </p>

                        <p class="text-lg mt-3">
                            <span class="font-bold text-gray-900">Location:</span>
                            <span class="font-light text-gray-700">{{ $guruji->location ?? 'N/A' }}</span>
                        </p>

                        <p class="text-lg mt-3">
                            <span class="font-bold text-gray-900">Consultation Mode:</span>
                            <span class="font-light text-gray-700">{{ $guruji->consultation_mode ?? 'N/A' }}</span>
                        </p>
                    @endif

                    <!-- Service Features for SERVICE type -->
                    @if(($item->item_type ?? null) === 'SERVICE')
                        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <h3 class="text-sm font-semibold text-blue-900 mb-3">What You'll Receive:</h3>
                            <ul class="space-y-2 text-sm text-blue-800">
                                <li class="flex items-center">
                                    <i class="fas fa-envelope mr-2"></i>
                                    Confirmation email with all details
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-link mr-2"></i>
                                    Video consultation/darshan link
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-calendar mr-2"></i>
                                    Calendar invite for your session
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-headset mr-2"></i>
                                    24/7 support for any queries
                                </li>
                            </ul>
                        </div>
                    @endif

                    <p class="text-3xl font-light text-gray-900 mt-6">₹{{ number_format((float)($item->base_price ?? 0), 2) }}</p>

                    <!-- Reviews -->
                    <div class="mt-6 pb-6 border-b border-gray-200/60">
                        <div class="flex items-center">
                            @php
                                $avg = (float)($item->average_rating ?? 0);
                                $revCount = is_iterable($item->reviews ?? []) ? count($item->reviews) : 0;
                            @endphp
                            <div class="flex items-center" aria-label="Rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-sm {{ $i <= round($avg) ? 'text-amber-400' : 'text-gray-300' }}"></i>
                                @endfor
                            </div>
                            <p class="ml-3 text-sm font-medium text-blue-600/90 hover:text-blue-600 cursor-pointer transition-colors">
                                {{ $revCount }} {{ Str::plural('review', $revCount) }}
                            </p>
                        </div>
                    </div>

                    <!-- Add to Cart / Service Modal Trigger -->
                    <div class="mt-8">
                       @if(($item->item_type ?? null) === 'SERVICE')
                            <button type="button" id="add-service-btn"
                                class="w-full bg-gradient-to-r from-[#17467a] to-[#12365f] hover:from-[#12365f] hover:to-[#0f2b49] text-white font-medium py-4 px-8 rounded-lg shadow-sm hover:shadow-md transition-all focus:ring-2 focus:ring-[#17467a]/30 focus:outline-none">
                                <i class="fas fa-calendar-plus mr-2"></i>
                                Book Consultation
                            </button>
                        @else
                            <form action="{{ route('cart.add', $item->id) }}" method="POST" class="space-y-3">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-gradient-to-r from-[#17467a] to-[#12365f] hover:from-[#12365f] hover:to-[#0f2b49] text-white font-medium py-4 px-8 rounded-lg shadow-sm hover:shadow-md transition-all focus:ring-2 focus:ring-[#e60000]/30 focus:outline-none">
                                    <i class="fas fa-shopping-cart mr-2"></i>
                                    Add to Cart
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

         <!-- Description -->
<div class="">
    <div class="text-gray-700 leading-relaxed prose prose-gray max-w-none 
                md:mr-80 mr-4 px-2">
        {!! $item->description !!}
    </div>
</div>

        <!-- Reviews Section -->
        <div class="mt-16 max-w-2xl mx-auto px-4 sm:px-6 lg:max-w-7xl lg:px-8">
            <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-sm border border-gray-200/60 p-8">
                <h2 class="text-2xl font-light text-gray-900 mb-8">Customer Reviews</h2>

                @auth
                    <div class="bg-gradient-to-r from-gray-50/80 to-gray-100/80 backdrop-blur-sm p-8 rounded-xl border border-gray-200/60 mb-10">
                        <h3 class="text-xl font-medium text-gray-900 mb-6">Leave a Review</h3>
                        <form action="{{ route('items.reviews.store', $item->id) }}" method="POST" class="space-y-6">
                            @csrf
                            <div>
                                <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                                <select name="rating" id="rating" class="w-full px-4 py-3 border border-gray-300/70 rounded-lg shadow-sm focus:ring-2 focus:ring-gray-500/20 focus:border-gray-500/60 bg-white/90">
                                    <option value="5">⭐⭐⭐⭐⭐ 5 Stars</option>
                                    <option value="4">⭐⭐⭐⭐ 4 Stars</option>
                                    <option value="3">⭐⭐⭐ 3 Stars</option>
                                    <option value="2">⭐⭐ 2 Stars</option>
                                    <option value="1">⭐ 1 Star</option>
                                </select>
                            </div>
                            <div>
                                <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Your Review</label>
                                <textarea name="comment" id="comment" rows="4" required
                                          class="w-full px-4 py-3 border border-gray-300/70 rounded-lg shadow-sm focus:ring-2 focus:ring-gray-500/20 focus:border-gray-500/60 bg-white/90"
                                          placeholder="Share your experience with this product..."></textarea>
                            </div>
                            <button type="submit" class="bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-600 hover:to-emerald-600 text-white font-medium py-3 px-6 rounded-lg shadow-sm hover:shadow-md transition-all focus:ring-2 focus:ring-emerald-500/30 focus:outline-none">
                                <i class="fas fa-paper-plane mr-2"></i>
                                Submit Review
                            </button>
                        </form>
                    </div>
                @else
                    <div class="bg-blue-50/80 border border-blue-200/60 rounded-xl p-6 mb-10 backdrop-blur-sm">
                        <p class="text-blue-900/90">Please <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800 underline transition-colors">log in</a> to leave a review.</p>
                    </div>
                @endauth

                <!-- Reviews List -->
                <div class="space-y-6">
                    @php $reviews = is_iterable($item->reviews ?? []) ? $item->reviews : []; @endphp
                    @forelse($reviews as $review)
                        <div class="bg-gray-50/70 backdrop-blur-sm rounded-xl p-6 border border-gray-200/50">
                            <div class="flex space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="h-11 w-11 rounded-full bg-gradient-to-r from-gray-600 to-gray-700 flex items-center justify-center shadow-sm">
                                        <i class="fas fa-user text-white text-sm"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center mb-2" aria-label="User rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star text-sm {{ $i <= (int)($review->rating ?? 0) ? 'text-amber-400' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="text-gray-700 leading-relaxed mb-3">{{ $review->comment ?? '' }}</p>
                                    <p class="text-sm text-gray-500 font-medium">
                                        {{ $review->user_name ?? 'User' }} •
                                        {{ \Carbon\Carbon::parse($review->created_at ?? now())->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <i class="fas fa-comments text-3xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500 text-lg font-light">No reviews yet. Be the first to review!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

@if(($item->item_type ?? null) === 'SERVICE')
<!-- Service Details Modal -->
<div id="service-modal" class="fixed inset-0 z-50 hidden" aria-labelledby="service-modal-title" role="dialog" aria-modal="true">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-gray-900/60 transition-opacity" id="service-modal-overlay"></div>

    <!-- Panel -->
    <div class="relative mx-auto w-full max-w-lg px-4 sm:px-0 top-20">
        <div class="bg-white rounded-xl shadow-xl ring-1 ring-black/5 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-5 border-b border-gray-200">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 id="service-modal-title" class="text-xl font-semibold text-gray-900">Schedule Your Session</h3>
                        <p class="mt-1 text-sm text-gray-600">Choose your preferred date and time for the consultation</p>
                    </div>
                    <button id="close-modal-btn" class="p-2 rounded-md text-gray-400 hover:text-gray-600 hover:bg-white/50 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 transition-all" aria-label="Close">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="px-6 py-6">
                <!-- Service Info -->
                <div class="bg-blue-50 rounded-lg p-4 mb-6">
                    <h4 class="text-sm font-medium text-blue-900 mb-2">After booking, you'll receive:</h4>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle mr-2 text-blue-600"></i>
                            Email confirmation with meeting details
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle mr-2 text-blue-600"></i>
                            Direct video consultation/darshan link
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle mr-2 text-blue-600"></i>
                            Calendar reminder before your session
                        </li>
                    </ul>
                </div>

                <form id="service-details-form" class="space-y-5">
                    <div>
                        <label for="service_datetime" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar-alt mr-2 text-gray-500"></i>
                            Select Date & Time
                        </label>
                        <input type="datetime-local" id="service_datetime" name="datetime" required
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-gray-900">
                        <p class="mt-1 text-xs text-gray-500">Please select a future date and time</p>
                    </div>

                    <div>
                        <label for="service_notes" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-sticky-note mr-2 text-gray-500"></i>
                            Additional Notes (Optional)
                        </label>
                        <textarea id="service_notes" name="notes" rows="3"
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="Any specific requirements or questions for your session..."></textarea>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="px-6 pb-6 bg-gray-50">
                <button id="confirm-service-btn"
                        class="w-full mb-3 px-4 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white text-base font-medium rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/30 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                    <i class="fas fa-calendar-check mr-2"></i>
                    Confirm Booking
                </button>
                <button id="cancel-modal-btn"
                        class="w-full px-4 py-3 bg-white border border-gray-300 text-gray-700 text-base font-medium rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300/40 transition-all">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[60] hidden">
    <div id="toast-inner" class="rounded-lg px-4 py-3 shadow-lg text-white text-sm"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('service-modal');
    const overlay = document.getElementById('service-modal-overlay');
    const addBtn = document.getElementById('add-service-btn');
    const closeBtn = document.getElementById('close-modal-btn');
    const cancelBtn = document.getElementById('cancel-modal-btn');
    const confirmBtn = document.getElementById('confirm-service-btn');
    const form = document.getElementById('service-details-form');

    // Set minimum datetime to now
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    document.getElementById('service_datetime').min = now.toISOString().slice(0, 16);

    // Open/Close helpers
    const openModal = () => {
        modal.classList.remove('hidden');
        setTimeout(() => document.getElementById('service_datetime')?.focus(), 100);
        document.body.style.overflow = 'hidden';
        trapFocus(modal);
    };
    
    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        releaseFocus();
    };

    addBtn?.addEventListener('click', openModal);
    closeBtn?.addEventListener('click', closeModal);
    cancelBtn?.addEventListener('click', closeModal);
    overlay?.addEventListener('click', closeModal);
    
    document.addEventListener('keydown', (e) => {
        if (!modal.classList.contains('hidden') && e.key === 'Escape') closeModal();
    });

    // Submit SERVICE details
    confirmBtn?.addEventListener('click', async () => {
        const datetimeEl = document.getElementById('service_datetime');
        const notesEl = document.getElementById('service_notes');

        if (!datetimeEl.value) {
            showToast('Please select a date and time for your session.', 'error');
            datetimeEl.focus();
            return;
        }

        const selectedDate = new Date(datetimeEl.value);
        const currentDate = new Date();
        
        if (selectedDate <= currentDate) {
            showToast('Please select a future date and time.', 'error');
            datetimeEl.focus();
            return;
        }

        confirmBtn.disabled = true;
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';

        try {
            const response = await fetch("{{ route('cart.add', $item->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    quantity: 1,
                    service_details: {
                        datetime: datetimeEl.value,
                        notes: notesEl.value.trim()
                    }
                })
            });

            if (response.ok) {
                showToast('Service successfully added to cart! Redirecting...', 'success');
                closeModal();
                setTimeout(() => {
                    window.location.href = "{{ route('cart.index') }}";
                }, 1000);
            } else {
                const data = await safeJson(response);
                const msg = data?.message || 'Failed to add service to cart. Please try again.';
                showToast(msg, 'error');
            }
        } catch (err) {
            showToast('Network error. Please check your connection and try again.', 'error');
        } finally {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = originalText;
        }
    });

    // Toast utility
    function showToast(message, type = 'info') {
        const toast = document.getElementById('toast');
        const inner = document.getElementById('toast-inner');
        const palette = {
            success: 'bg-emerald-600',
            error: 'bg-rose-600',
            info: 'bg-gray-800',
        };
        inner.className = 'rounded-lg px-4 py-3 shadow-lg text-white text-sm font-medium ' + (palette[type] || palette.info);
        inner.textContent = message;
        toast.classList.remove('hidden');
        clearTimeout(showToast._t);
        showToast._t = setTimeout(() => toast.classList.add('hidden'), 4000);
    }

    async function safeJson(resp) {
        try { return await resp.json(); } catch { return null; }
    }

    // Focus trap functionality
    let lastFocus = null;
    function trapFocus(container) {
        lastFocus = document.activeElement;
        const focusable = container.querySelectorAll('button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])');
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        
        const handleTrap = (e) => {
            if (e.key !== 'Tab') return;
            if (e.shiftKey) {
                if (document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                }
            } else {
                if (document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        };
        
        container.addEventListener('keydown', handleTrap);
        trapFocus._handler = handleTrap;
    }
    
    function releaseFocus() {
        if (trapFocus._handler) {
            modal.removeEventListener('keydown', trapFocus._handler);
        }
        if (lastFocus) lastFocus.focus();
    }
});
</script>
@endif
@endsection