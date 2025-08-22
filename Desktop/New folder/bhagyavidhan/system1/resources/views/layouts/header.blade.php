<header class="sticky z-50  border-gray-200/60 bg-[#012b51]">



        <div class="">

            <div class="flex h-16 items-center justify-between">

                <!-- Brand -->

                 <a href="{{ route('home') }}" class="block">

                        <img src="{{ asset('/images/1751755507_bhagyalogo200.png') }}" 

                            alt="Bhagya Logo" 

                            class="h-[100px] w-auto ml-0 mt-[30px] ">

                    </a>

                    









                <!-- Desktop nav -->

                <nav class="hidden lg:flex items-center gap-6 mt-[20px]" aria-label="Primary">

                        <a href="{{ route('home') }}" class="nav-link text-lg font-bold text-white hover:text-gray-200 focus-ring transform transition-transform duration-300 hover:scale-105">Home</a>

                        <a href="{{ route('items.index') }}" class="nav-link text-lg font-bold text-white hover:text-gray-200 focus-ring transform transition-transform duration-300 hover:scale-105">Services</a>

                        <a href="{{ route('product.index') }}" class="nav-link text-lg font-bold text-white hover:text-gray-200 focus-ring transform transition-transform duration-300 hover:scale-105">Products</a>

                        <a href="{{ url('/p/about-us') }}" class="nav-link text-lg font-bold text-white hover:text-gray-200 focus-ring transform transition-transform duration-300 hover:scale-105">About Us</a>

                        <a href="{{ route('contact.index') }}" class="nav-link text-lg font-bold text-white hover:text-gray-200 focus-ring transform transition-transform duration-300 hover:scale-105">Contact</a>

                </nav>



                <!-- Right actions -->

                <div class="flex items-center mt-[20px] 
     {{ auth()->check() ? 'gap-20' : 'gap-4' }}">

                    <a href="{{ route('cart.index') }}" class="relative rounded-full border border-gray-200/70 bg-white/70 p-2.5 text-gray-700 hover:bg-white focus-ring" aria-label="Cart">
                                <i class="fa-solid fa-cart-shopping"></i>

                                @if(isset($cartCount) && $cartCount > 0)
                                    <span class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-[10px] font-semibold text-white">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                    </a>

                    @guest

                   <div class="flex justify-between items-center px-5">
                    <a href="{{ route('login') }}" 
                    class="hidden sm:inline-block rounded-lg px-3 py-2 text-sm font-medium bg-[#e60000] text-white hover:bg-[#b80000] focus-ring ml-auto mr-[10px]">
                    Log in
                    </a>

                    <a href="{{ route('register') }}" 
                    class="hidden sm:inline-block rounded-lg bg-[#e60000] px-3.5 py-2 text-sm font-medium text-white hover:bg-[#b80000] focus-ring">
                    Register
                    </a>
                </div>






                    @else

                        <div class="relative absolute right-16 md:left-[-40px] mt-[10px]">

                            <button id="user-btn" 

                                class="flex items-center gap-2 mr-auto rounded-xl border border-gray-200/70 bg-white/70 px-3 py-2 text-sm text-gray-700 hover:bg-white focus-ring" 

                                aria-expanded="false" aria-controls="user-menu">

                                

                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-700 text-white">

                                    <i class="fa-solid fa-user text-xs"></i>

                                </span>

                                <span class="hidden sm:block">{{ Auth::user()->name }}</span>

                                <i class="fa-solid fa-chevron-down text-xs"></i>

                            </button>



                            <div id="user-menu" class="absolute right-0 mt-2 hidden w-64 rounded-xl border border-gray-200/70 bg-white/95 p-2 shadow-xl backdrop-blur">

                                <a href="/my-account/profile" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-gray-900">

                                    <i class="fa-solid fa-user-pen mr-2 text-gray-400"></i> My Profile

                                </a>

                                <a href="/my-account/orders" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-gray-900">

                                    <i class="fa-solid fa-clock-rotate-left mr-2 text-gray-400"></i> My Orders

                                </a>

                                @if(Auth::user()->role === 'admin')

                                    <div class="my-2 border-t border-gray-200/70"></div>

                                    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-blue-700 hover:bg-blue-50">

                                        <i class="fa-solid fa-gauge-high mr-2 text-blue-500"></i> Admin Dashboard

                                    </a>

                                @endif

                                <div class="my-2 border-t border-gray-200/70"></div>

                                <form method="POST" action="{{ route('logout') }}">

                                    @csrf

                                    <button type="submit" class="w-full text-left rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">

                                        <i class="fa-solid fa-right-from-bracket mr-2 text-red-500"></i> Logout

                                    </button>

                                </form>

                            </div>

                        </div>

                    @endguest



                    <!-- Mobile menu toggle -->

                   <button id="mobile-btn" 
                        class="lg:hidden absolute right-2 rounded-lg border border-gray-200/70 bg-white/70 p-2.5 text-gray-700 hover:bg-white focus-ring" 
                        aria-controls="mobile-menu" 
                        aria-expanded="false" 
                        aria-label="Toggle menu">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                </div>

            </div>



            <!-- Mobile menu -->

            <div id="mobile-menu" class="lg:hidden hidden border-t border-gray-200/60 bg-white/90 backdrop-blur">

                <div class="px-4 py-4 space-y-1">

                    <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Home</a>

                    <a href="{{ route('items.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Services & Products</a>

                    <a href="{{ route('blogs.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Blog</a>

                    <a href="{{ route('faq.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">FAQ</a>

                    <a href="{{ route('contact.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Contact</a>



                    <div class="pt-2">

                        <div class="px-1 pb-1 text-xs font-semibold uppercase tracking-wider text-gray-500">Pages</div>

                        @forelse($staticPages ?? [] as $page)

                            <a href="{{ route('page.show', $page->slug) }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ $page->title }}</a>

                        @empty

                            <a href="/about-us" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">About Us</a>

                            <a href="/our-mission" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Our Mission</a>

                            <a href="/careers" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Careers</a>

                            <a href="/privacy-policy" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Privacy Policy</a>

                            <a href="/terms-conditions" class="block rounded-lg px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Terms & Conditions</a>

                        @endforelse

                    </div>



                    @guest

                        <div class="flex gap-2 pt-2">

                            <a href="{{ route('login') }}" class="flex-1 rounded-lg px-3 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">Log in</a>

                            <a href="{{ route('register') }}" class="flex-1 rounded-lg bg-gray-900 px-3 py-2 text-center text-sm font-medium text-white hover:bg-gray-800">Register</a>

                        </div>

                    @endguest

                </div>

            </div>

        </div>

    </header>