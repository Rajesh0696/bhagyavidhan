<footer class="bg-gradient-to-t from-gray-100 via-gray-50 to-white border-t border-gray-200/60 backdrop-blur-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">

            {{-- Logo & About --}}
            <div class="md:col-span-1">
                <img src="{{ asset('/images/1751755507_bhagyalogo200.png') }}" alt="Company Logo" class="mx-auto md:mx-0 w-48 h-auto">
                <p class="mt-6 text-gray-600 text-base leading-relaxed">
                    We provide top-quality services and products to make your life easier and better every day.
                </p>
               
            </div>

            {{-- Company --}}
            <div class="gap-6 mt-[20px]">
                <div class="flex items-center mb-6">
                    <i class="fas fa-building text-lg text-gray-500 mr-3"></i>
                    <h3 class="text-lg font-medium text-gray-900">Company</h3>
                </div>
                <ul class="space-y-4">
                    @foreach($staticPages as $page)
                    <li>
                        <a href="{{ route('page.show', $page->slug) }}" class="text-base text-gray-600 hover:text-gray-900 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-gray-300 mr-3 group-hover:text-gray-500 group-hover:translate-x-1 transition-all duration-200"></i>
                            {{ $page->title }}
                        </a>
                    </li>
                    @endforeach
                    <li>
                        <a href="{{ route('faq.index') }}" class="text-base text-gray-600 hover:text-gray-900 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-gray-300 mr-3 group-hover:text-gray-500 group-hover:translate-x-1 transition-all duration-200"></i>
                            FAQ
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact.index') }}" class="text-base text-gray-600 hover:text-gray-900 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-gray-300 mr-3 group-hover:text-gray-500 group-hover:translate-x-1 transition-all duration-200"></i>
                            Contact
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Quick Links --}}
            <div>
                <div class="flex items-center mb-6">
                    <i class="fas fa-link text-lg text-gray-500 mr-3"></i>
                    <h3 class="text-lg font-medium text-gray-900">Quick Links</h3>
                </div>
                <ul class="space-y-4">
                    <li>
                        <a href="{{ route('home') }}" class="text-base text-gray-600 hover:text-gray-900 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-gray-300 mr-3 group-hover:text-gray-500 group-hover:translate-x-1 transition-all duration-200"></i>
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('items.index') }}" class="text-base text-gray-600 hover:text-gray-900 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-gray-300 mr-3 group-hover:text-gray-500 group-hover:translate-x-1 transition-all duration-200"></i>
                            Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('product.index') }}" class="text-base text-gray-600 hover:text-gray-900 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-gray-300 mr-3 group-hover:text-gray-500 group-hover:translate-x-1 transition-all duration-200"></i>
                            Products
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('blogs.index') }}" class="text-base text-gray-600 hover:text-gray-900 transition-colors duration-200 flex items-center group">
                            <i class="fas fa-chevron-right text-xs text-gray-300 mr-3 group-hover:text-gray-500 group-hover:translate-x-1 transition-all duration-200"></i>
                            Blog
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="mt-16 pt-8 border-t border-gray-200/60">
            <div class="flex flex-col lg:flex-row items-center justify-between">
                
                <div class="flex items-center text-base text-gray-500">
                    <i class="fas fa-copyright mr-2"></i>
                    <span>{{ date('Y') }} {{ $siteSettings['site_name'] ?? '' }}. All rights reserved.</span>
                </div>

                <div class="text-center mt-4 lg:mt-0">
                    <p class="text-base text-gray-700">
                        <span class="text-gray-600">A Product By</span> 
                        <span class="text-gray-600">FIITECH Technologies Pvt Ltd</span>
                    </p>
                </div>

                <div class="flex flex-col space-y-2 lg:flex-row lg:space-y-0 lg:space-x-8 mt-6 lg:mt-0">
                    <a href="/p/privacy-policy" class="text-base text-gray-500 hover:text-gray-900 transition-colors duration-200 flex items-center justify-center lg:justify-start">
                        <i class="fas fa-shield-alt mr-2"></i>
                        Privacy Policy
                    </a>
                    <a href="/p/terms-and-conditions" class="text-base text-gray-500 hover:text-gray-900 transition-colors duration-200 flex items-center justify-center lg:justify-start">
                        <i class="fas fa-file-contract mr-2"></i>
                        Terms of Service
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>