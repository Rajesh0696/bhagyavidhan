@extends('layouts.app')

@section('title', 'Home')
@section('content')


<div class="slider-area relative">
    <div class="swiper banner-slider">
        <div class="swiper-wrapper">
            <!-- First Slide -->
            {{--<div class="swiper-slide slide-bg" style="background-image: url('https://ik.imagekit.io/1ehkx0nq6/1751741711_6869750f59070.webp?updatedAt=1755673004924');">
                <div class="overlay">
                    <div class="container text-center text-white">
                        <h1 class="text-4xl font-bold">Welcome To</h1>
                        <h2 class="text-3xl font-semibold mb-6">
                            the <span class="text-yellow-300">BhagyaVidhan</span> Astrology
                        </h2>
                        <p class="mb-6">Proin gravida nibh vel velit auctor aliquet. Aenean sollicitudin, lorem quis bibendum auctor.</p>
                        <a href="#" class="inline-block px-6 py-3 text-white bg-blue-500 rounded-lg hover:bg-blue-700 transition">Read More</a>
                    </div>
                    <!-- Icons at the bottom -->
                    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-4">
                        <a href="#" class="bg-purple-700 text-white p-4 rounded-full hover:bg-purple-600">
                            <i class="fa fa-home"></i>
                        </a>
                        <a href="#" class="bg-purple-700 text-white p-4 rounded-full hover:bg-purple-600">
                            <i class="fa fa-user"></i>
                        </a>
                        <a href="#" class="bg-purple-700 text-white p-4 rounded-full hover:bg-purple-600">
                            <i class="fa fa-briefcase"></i>
                        </a>
                        <a href="#" class="bg-purple-700 text-white p-4 rounded-full hover:bg-purple-600">
                            <i class="fa fa-heart"></i>
                        </a>
                        <a href="#" class="bg-purple-700 text-white p-4 rounded-full hover:bg-purple-600">
                            <i class="fa fa-calculator"></i>
                        </a>
                    </div>
                </div>
            </div>--}}

           <div class="swiper-slide slide-bg" style="background-image: url('https://ik.imagekit.io/1ehkx0nq6/1751741711_6869750f59070.webp?updatedAt=1755673004924');">
    <div class="overlay">
        <div class="container text-center text-white">
            <h1 class="text-4xl font-bold fade-item">Welcome To</h1>
            <h2 class="text-3xl font-semibold mb-6 fade-item">
                the <span class="text-yellow-300">BhagyaVidhan</span> Astrology
            </h2>
            <p class="mb-0 fade-item">• Sacred Pooja Products for Every Ritual</p>
            <br>
            <p class="mb-0 fade-item">• Experience Divine Presence with Divya Darshan</p>
            <br>
            <p class="mb-0 fade-item">• Discover Your Destiny through Zodiac Insights</p>
            <br>
            <a href="#" class="inline-block px-6 py-3 text-white bg-[#e60000] rounded-lg hover:bg-[#133c6b] transition fade-item">Read More</a>
        </div>
    </div>
</div>

<style>
.fade-item {
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.8s ease-in-out;
}
.fade-item.show {
    opacity: 1;
    transform: translateY(0);
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const items = document.querySelectorAll(".fade-item");
    items.forEach((el, i) => {
        setTimeout(() => {
            el.classList.add("show");
        }, i * 600); // हर element 600ms बाद show होगा
    });
});
</script>


            <!-- Third Slide -->
            {{--<div class="swiper-slide slide-bg" style="background-image: url('https://ik.imagekit.io/1ehkx0nq6/slide3.jpg?updatedAt=1755500141780');">
                <div class="overlay">
                    <div class="container text-center text-white">
                        <h1 class="text-4xl font-bold">Welcome To</h1>
                        <h2 class="text-3xl font-semibold mb-6">
                            the <span class="text-yellow-300">BhagyaVidhan</span> Astrology
                        </h2>
                        <p class="mb-6">Proin gravida nibh vel velit auctor aliquet. Aenean sollicitudin, lorem quis bibendum auctor.</p>
                        <a href="#" class="inline-block px-6 py-3 text-white bg-blue-500 rounded-lg hover:bg-blue-700 transition">Read More</a>
                    </div>
                    <!-- Icons at the bottom -->
                    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-4">
                        <a href="#" class="bg-purple-700 text-white p-4 rounded-full hover:bg-purple-600">
                            <i class="fa fa-home"></i>
                        </a>
                        <a href="#" class="bg-purple-700 text-white p-4 rounded-full hover:bg-purple-600">
                            <i class="fa fa-user"></i>
                        </a>
                        <a href="#" class="bg-purple-700 text-white p-4 rounded-full hover:bg-purple-600">
                            <i class="fa fa-briefcase"></i>
                        </a>
                        <a href="#" class="bg-purple-700 text-white p-4 rounded-full hover:bg-purple-600">
                            <i class="fa fa-heart"></i>
                        </a>
                        <a href="#" class="bg-purple-700 text-white p-4 rounded-full hover:bg-purple-600">
                            <i class="fa fa-calculator"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>--}}

        <!-- Pagination (Optional) -->
        <div class="swiper-pagination"></div>
    </div>
</div>

<!-- Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

<script>
    const swiper = new Swiper('.banner-slider', {
        slidesPerView: 1,
        spaceBetween: 10,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        autoplay: {
            delay: 5000, // Change slide every 5 seconds
            disableOnInteraction: false,
        },
        loop: true, // Optional: if you want to loop the slides
    });
</script>




 <div class="hs_sign_main_wrapper">
  <div class="py-12"
       style="background-image: url('https://ik.imagekit.io/1ehkx0nq6/ChatGPT%20Image%20Aug%2018,%202025,%2010_19_28%20PM.png?updatedAt=1755535792387');
              background-size: cover;
              background-position: center;
              min-height: 100vh;">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-white text-center text-3xl font-bold mb-8 drop-shadow-lg">
        <i class="fa fa-clock mr-2"></i>Choose Your <span class="text-yellow-300">Zodiac Sign</span>
      </h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
        @foreach($data as $zodiac)
          <a href="{{ route('zodiac.show', $zodiac->id) }}" class="block">
            <div class="bg-white/20 text-white rounded-xl p-4 flex flex-col items-center
                        shadow-lg hover:shadow-2xl hover:scale-105 transition duration-300
                        backdrop-blur-md border border-white/30">
              <img src="{{ $zodiac->icon_url }}"
                   alt="{{ $zodiac->name }}"
                   class="w-16 h-16 rounded-full mb-4 shadow-md border-2 border-white/40">
              <h3 class="text-lg font-semibold">{{ $zodiac->name }}</h3>
              <p class="text-sm">{{ $zodiac->date_range }}</p>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </div>
</div>


<section class="relative flex items-center justify-center text-center min-h-screen bg-cover bg-center" 
   style="background-image: url('https://ik.imagekit.io/1ehkx0nq6/1751742095_6869768f045d1.jpeg?updatedAt=1755622583722');">
    <!-- Your content here -->


    <!-- Dark overlay -->
    <div class="absolute inset-0 bg-black/50"></div>

    <div class="relative z-10 px-4 sm:px-6 lg:px-8">
        <!-- Headline -->
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white drop-shadow-xl">
            Find Clarity in the Stars
        </h1>

        <!-- Subtext -->
        <p class="mt-4 text-white/80 text-lg sm:text-xl max-w-xl mx-auto">
            Connect with India's best pandits, generate your detailed Kundali, and uncover your destiny. Your cosmic journey begins now.
        </p>

        <!-- Buttons -->
        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{url('/categories/talk-astrologer')}}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-yellow-400 to-orange-500 text-white font-semibold rounded-lg shadow-lg hover:scale-105 transition-transform">
                <i class="fas fa-phone-alt"></i> Talk to Pandit
            </a>
            <a href="{{ route('kundali.create') }}" class="inline-flex items-center gap-2 px-6 py-3 border-2 border-yellow-400 text-yellow-400 font-semibold rounded-lg hover:bg-gradient-to-r hover:from-yellow-400 hover:to-orange-500 hover:text-white shadow-lg transition-all transform hover:scale-105">
                <i class="fas fa-scroll"></i> Free Kundali
            </a>
        </div>
    </div>
</section>







    <!-- Hero Section -->
    {{--@if(isset($pageSections['hero']))
        @include('frontend.partials._hero_section', ['section' => $pageSections['hero']])
    @endif--}}

    <!-- Featured Services Section -->
    @if(isset($featuredServices) && count($featuredServices) > 0)
    <div class="py-20 bg-gradient-to-br from-slate-50 to-blue-50/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-slate-900 tracking-tight">Featured Services</h2>
                <p class="mt-4 text-xl text-slate-600 max-w-2xl mx-auto">Discover our premium services crafted for excellence</p>
                <div class="w-24 h-1 bg-gradient-to-r from-slate-600 to-slate-800 mx-auto mt-6 rounded-full"></div>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                
                @foreach($TalkServices as $talk)
                   
                    @include('frontend.partials.talk', ['talk' => $talk, 'short' => true])
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Featured Products Section -->
    @if(isset($featuredProducts) && count($featuredProducts) > 0)
    <div class="py-20 bg-white relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-slate-50/30 to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-slate-900 tracking-tight">Featured Products</h2>
                <p class="mt-4 text-xl text-slate-600 max-w-2xl mx-auto">Handpicked products that define quality and innovation</p>
                <div class="w-24 h-1 bg-gradient-to-r from-slate-600 to-slate-800 mx-auto mt-6 rounded-full"></div>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($featuredProducts as $item)
                
                    @include('frontend.partials._item_card', ['item' => $item, 'short' => true])
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- How It Works Section -->
    @if(isset($pageSections['how-it-works']))
        @include('frontend.partials._how_it_works_section', ['section' => $pageSections['how-it-works']])
    @endif

    <style>
.banner-container {
  position: relative;
  width: 100%;
}

.banner-img {
  width: 100%;
  height: auto;
  display: block;
}

.hero-content {
  position: absolute;
  top: 50%;
  right: 5%;
  transform: translateY(-50%);
  padding: 30px;
  max-width: 40%;
  text-align: left;
  border-radius: 10px;
  color: #000;
}

.subtitle {
  font-size: 20px;
  color: #555;
  margin: 0;
}

.title {
  font-size: 40px;
  color: #17467a;
  margin: 10px 0;
}

.description {
  font-size: 16px;
  color: #333;
  margin-bottom: 20px;
}

.btn-subscribe {
  background-color: #e60000;
  color: #fff;
  padding: 12px 24px;
  border-radius: 50px;
  text-decoration: none;
  font-weight: bold;
  position: relative; /* allow offset */
  top: 30px;           /* move down 3px */
}


/* ✅ Mobile view: Center content over image */
@media (max-width: 768px) {
  .hero-content {
    position: absolute;
    top: 50%;                         /* vertical center */
    left: 50%;                        /* horizontal center */
    transform: translate(-50%, -50%); /* center both directions */
    width: 90%;                       /* balanced width on mobile */
    max-width: 350px;                 /* prevent too wide */
    padding: 20px;
    text-align: center;               /* center text inside */
    background: rgba(255, 255, 255, 0.9); /* attractive semi-transparent bg */
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.25); /* stronger shadow for pop effect */
  }

  .title {
    font-size: 22px;
    margin-bottom: 8px;
  }

  .subtitle {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 6px;
  }

  .description {
    font-size: 13px;
    line-height: 1.5;
    margin-bottom: 12px;
  }

  .btn-subscribe {
    display: inline-block;
    padding: 10px 22px;
    font-size: 14px;
    background-color: #e60000;
    color: #fff;
    border-radius: 50px;
    text-decoration: none;
    font-weight: bold;
    transition: transform 0.2s ease, background 0.2s ease;
    top: 10px; 
  }

  .btn-subscribe:hover {
    background-color: #cc0000;
    transform: scale(1.05);
  }
}


</style>

<div class="banner-container">
  <picture>
    <!-- Mobile Image -->
    <source srcset="https://divydarshan.in/cdn/shop/files/Untitled_design_4_9bf6b2de-6d84-4854-b21c-a11d8dfb57e3.png?v=1698565760" media="(max-width: 768px)">
    <!-- Desktop Image -->
    <img src="https://divydarshan.in/cdn/shop/files/Untitled_design_4.png?v=1698422908" alt="Banner" class="banner-img">
  </picture>

    <div class="hero-content">
        <p class="subtitle">Welcome To</p>
        <h1 class="title">Divay Darshan</h1>
        <p class="description">
        <h4>Divy Darshan brings the serene beauty of famous Hindu temples and the blessings of their deities right to your WhatsApp, every single morning. Immerse yourself in spirituality, devotion, and inner peace as we take you on a journey through the sacred.</h4>
        </p>
        <a href="{{url('/temples')}}" class="btn-subscribe">Book Now</a>
    </div>
</div>

  @if(isset($PoojaServices) && count($PoojaServices) > 0)
    <div class="py-20 bg-gradient-to-br from-slate-50 to-blue-50/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-slate-900 tracking-tight">Pujas</h2>
                <p class="mt-4 text-xl text-slate-600 max-w-2xl mx-auto">Archana Pujas</p>
                <div class="w-24 h-1 bg-gradient-to-r from-slate-600 to-slate-800 mx-auto mt-6 rounded-full"></div>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($PoojaServices as $item)
               
                    @include('frontend.partials.pooja-service', ['item' => $item, 'short' => true])
                @endforeach
            </div>
        </div>
    </div>
    @endif


    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: #f8f8f8;
    }
    .elite-section {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        padding: 40px;
        background: #fff;
        max-width: 1200px;
        margin: auto;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        border-radius: 10px;
    }
    .elite-text {
        flex: 1;
        padding: 20px;
    }
    .elite-text h1 {
        color: #8b0000;
        font-size: 2rem;
        margin-bottom: 20px;
    }
    .elite-text h2 {
        color: #444;
        margin-top: 30px;
        font-size: 1.4rem;
    }
    .elite-text p {
        line-height: 1.6;
        color: #555;
        margin-bottom: 15px;
    }
    .elite-text ul {
        margin-left: 20px;
        color: #333;
    }
    .elite-image {
        flex: 1;
        text-align: center;
    }
    .elite-image img {
        max-width: 100%;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    @media (max-width: 768px) {
        .elite-section {
            flex-direction: column;
            text-align: center;
        }
        .elite-text {
            padding: 10px;
        }
    }
</style>



<section class="elite-section">
    <div class="elite-text">
        <h1>Bhagya Vidhan Elite Tier User Access – Where Astrology Meets Exclusivity</h1>
        <p>Step into a world where your time and insights are valued at the highest level. Our Elite Tier membership is designed for seekers who want more than just predictions—they want priority, personalization, and premium guidance.</p>
        
        <h2>Why Choose Elite Tier?</h2>
        <ul>
            <li><strong>Direct Access to Top-Tier Astrologers:</strong> Handpick from our exclusive panel of the most sought-after astrologers with proven expertise and years of trusted guidance.</li>
            <li><strong>Seamless, Repeat Consultations:</strong> Build an ongoing relationship with your preferred astrologer for deeper, more accurate insights.</li>
            <li><strong>Queue-Skipping Privilege:</strong> Your sessions are fast-tracked for immediate answers.</li>
            <li><strong>Complete Session Recordings & Notes:</strong> Revisit your guidance anytime.</li>
        </ul>

        <h2>How It Works</h2>
        <ol>
            <li>Choose Your Elite Plan – Unlock exclusive features instantly.</li>
            <li>Select Your Astrologer – Browse profiles, reviews, and specializations.</li>
            <li>Book Instantly – No waiting. No delays.</li>
            <li>Access Anytime – Recordings and notes are in your secure profile.</li>
        </ol>
        <br>
        <a href="{{url('/elite')}}" class="btn-subscribe">Book Now</a>
    </div>
    <br>
    <div class="elite-image">
        <img src="https://ik.imagekit.io/1ehkx0nq6/elite1.png?updatedAt=1755674673865" alt="Bhagya Vidhan Elite Tier">
    </div>
</section>

    <!-- Testimonials Section -->
    @if(isset($testimonials) && count($testimonials) > 0)
        @include('frontend.partials._testimonials_section', ['testimonials' => $testimonials])
    @endif

    @if(isset($blogs) && count($blogs) > 0)
        @include('frontend.partials._blogs', ['blogs' => $blogs])
    @endif

    <!-- FAQ Section -->
    @if(isset($faqs) && count($faqs) > 0)
    <div class="py-20 bg-gradient-to-br from-slate-50 to-slate-100/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-slate-900 tracking-tight">Frequently Asked Questions</h2>
                    <p class="mt-4 text-xl text-slate-600">Everything you need to know about our services</p>
                    <div class="w-24 h-1 bg-gradient-to-r from-slate-600 to-slate-800 mx-auto mt-6 rounded-full"></div>
                </div>
                
                <div class="space-y-4">
                    @foreach($faqs as $faq)
                    <div x-data="{ open: false }" 
                        class="group bg-white/70 backdrop-blur-sm border border-white/20 rounded-2xl shadow-sm hover:shadow-xl hover:shadow-slate-200/20 transition-all duration-300 hover:border-slate-200/50">
                        <button 
                            @click="open = !open" 
                            class="w-full flex justify-between items-center px-6 py-5 text-left focus:outline-none focus:ring-2 focus:ring-slate-500/20 rounded-2xl"
                        >
                            <span class="text-lg font-semibold text-slate-900 group-hover:text-slate-700 transition-colors">{{ $faq->question }}</span>
                            <div class="flex-shrink-0 ml-4">
                                <div class="w-8 h-8 bg-[#17467a] rounded-full flex items-center justify-center transform transition-all duration-200 group-hover:scale-110" 
                                :class="{ 'rotate-180': open }">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>

                            </div>
                        </button>
                        <div 
                            x-show="open" 
                            x-transition:enter="transition ease-out duration-300" 
                            x-transition:enter-start="opacity-0 max-h-0" 
                            x-transition:enter-end="opacity-100 max-h-96"
                            x-transition:leave="transition ease-in duration-200" 
                            x-transition:leave-start="opacity-100 max-h-96" 
                            x-transition:leave-end="opacity-0 max-h-0"
                            x-cloak
                            class="overflow-hidden"
                        >
                            <div class="px-6 pb-6 text-slate-700 leading-relaxed border-t border-slate-100/50 pt-4">
                                {!! $faq->answer !!}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="text-center mt-12">
                    <a href="{{ route('faq.index') }}" 
                    class="inline-flex items-center px-6 py-3 bg-[#17467a] text-white font-semibold rounded-xl hover:bg-[#12365f] transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <span>View All FAQs</span>
                        <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>

                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Enhanced Newsletter Section -->
   <div class="py-20 bg-gradient-to-br from-slate-800 via-slate-900 to-slate-800 relative overflow-hidden bg-cover bg-center" 
     style="background-image: url('https://ik.imagekit.io/1ehkx0nq6/ChatGPT%20Image%20Aug%2018,%202025,%2010_19_28%20PM.png?updatedAt=1755535792387');">


        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-grid-slate-700/25 [mask-image:linear-gradient(0deg,white,rgba(255,255,255,0.6))]"></div>
        
        <!-- Decorative Elements -->
        <div class="absolute top-10 left-10 w-32 h-32 bg-slate-700/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-40 h-40 bg-slate-600/20 rounded-full blur-3xl"></div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Stay Updated</h2>
                <p class="text-xl text-slate-300 mb-8 max-w-2xl mx-auto">
                    Get the latest updates on services, exclusive offers, and expert tips delivered to your inbox.
                </p>
                
                <div class="max-w-md mx-auto">
                    <form class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
                            <input type="email" 
                                   placeholder="Enter your email" 
                                   class="w-full px-6 py-4 bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl text-white placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-transparent transition-all duration-200">
                        </div>
                        <button type="submit" 
                                class="px-8 py-4 bg-white text-slate-900 font-semibold rounded-2xl hover:bg-slate-100 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl whitespace-nowrap">
                            Subscribe
                        </button>
                    </form>
                    
                    <p class="text-sm text-slate-400 mt-4">
                        No spam, unsubscribe anytime. We respect your privacy.
                    </p>
                </div>
                
                <!-- Trust indicators -->
                <div class="mt-12 flex justify-center items-center space-x-8 text-slate-400">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm">Secure</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                        </svg>
                        <span class="text-sm">10K+ Subscribers</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span class="text-sm">Weekly Tips</span>
                    </div>
                </div>
            </div>
        </div>
    </div>



   

@endsection
<script>
$('#carousel-example-generic').on('slide.bs.carousel', function (e) {
    var nextSlide = $(e.relatedTarget);
    
    // Clear previous animations
    $('.carousel-captions h1, .carousel-captions h2, .carousel-captions p').removeClass('animated bounceInLeft zoomInDown bounceInUp');

    // Add animations for the current slide
    if (nextSlide.find('.caption-1').length) {
        nextSlide.find('h1').addClass('animated bounceInLeft');
        nextSlide.find('h2').addClass('animated zoomInDown');
    }
    if (nextSlide.find('.caption-2').length) {
        nextSlide.find('h1').addClass('animated fadeInDown');
        nextSlide.find('h2').addClass('animated fadeInUp');
    }
});
</script>


<style>
/* Enhanced CSS for premium effects */
.group:hover .transform { transform: translateY(-2px); }
[x-cloak] { display: none !important; }
.backdrop-blur-sm { backdrop-filter: blur(4px); }

/* Grid pattern for newsletter */
.bg-grid-slate-700\/25 {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32' width='32' height='32' fill='none' stroke='rgb(71 85 105 / 0.15)'%3e%3cpath d='m0 .5 32 0M.5 0v32'/%3e%3c/svg%3e");
}




</style>