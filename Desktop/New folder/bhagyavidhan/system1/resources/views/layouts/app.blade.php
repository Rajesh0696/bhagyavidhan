<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $siteSettings['site_name'] ?? config('app.name','Laravel') }}</title>

    <!-- Load Bootstrap first -->
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">



    <!-- Then load Tailwind (will override Bootstrap styles if there’s overlap) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
      <meta content="width=device-width, initial-scale=1.0" name="viewport" />
       <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="description" content="Jyotish" />
    <meta name="keywords" content="Jyotish" />
    <meta name="author" content="" />
    <meta name="MobileOptimized" content="320" />
<!-- Swiper.js CSS -->
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

<!-- Swiper.js JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

     
    
  
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!--start style -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
   <style>
       header {
    height: 90px;
}
    </style>
    <!--end style -->
    <style>
  .swiper-wrapper {
    position: relative;
    width: 100%;
    height: 100vh;
  }

  .swiper-slide {
    background-size: cover;
    background-position: center;
    height: 100%;
    position: relative;
  }

  .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); /* Dark overlay */
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
  }

  .text-content {
    color: white;
    max-width: 700px;
    margin: 0 auto;
    padding: 20px;
  }

  .text-content h1 {
    font-size: 48px;
    margin-bottom: 10px;
  }

  .text-content h2 {
    font-size: 36px;
    margin-bottom: 20px;
  }

  .text-content .highlight {
    color: #facc15;
  }

  .text-content p {
    font-size: 18px;
    margin-bottom: 30px;
  }

  .text-content .btn {
    padding: 12px 24px;
    background-color: #17467a;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: background 0.3s ease;
  }

  .text-content .btn:hover {
    background-color: #17467a;
  }

  .absolute {
    position: absolute;
  }

  .bottom-4 {
    bottom: 4%;
  }

  .transform {
    transform: translateX(-50%);
  }

  .space-x-4 {
    gap: 1rem;
  }


  /* General Reset and Base Styles */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* Custom mobile overrides */
@media (max-width: 768px) {
  .logo-img {
    height: 100px !important; /* override Tailwind height */
    width: 100px !important;  /* force square on mobile */
    margin-top: 30px !important; /* smaller top margin on mobile */
  }
}


@media screen and (max-width: 600px) {
  .privacy-policy-wrapper {
    padding: 0 15px;
  }

  .privacy-policy-wrapper h1 {
    font-size: 26px;
  }

  .privacy-policy-wrapper h3 {
    font-size: 18px;
  }

  .privacy-policy-wrapper p,
  .privacy-policy-wrapper li {
    font-size: 15px;
  }
}


</style>


</head>
<body class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-50 text-gray-900 antialiased">
<div class="flex min-h-screen flex-col">
    <!-- Header -->
     @include('layouts.header')

    <!-- Toast Container -->
    <div id="toast-root" class="pointer-events-none fixed top-4 right-4 z-[60] flex w-auto max-w-full flex-col gap-3"></div>

    <!-- Premium Toasts from session -->
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                addToast({
                    id: 'toast-success',
                    type: 'success',
                    message: @json(session('success')),
                    timeout: 4000
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                addToast({
                    id: 'toast-error',
                    type: 'error',
                    message: @json(session('error')),
                    timeout: 6000
                });
            });
        </script>
    @endif

    <!-- Main -->
    <main class="flex-1">
        @yield('content')
    </main>

     <!--main js file start-->
    <script src="{{ asset('js/jquery_min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/modernizr.js') }}"></script>
    <script src="{{ asset('js/jquery.menu-aim.js') }}"></script>
    <script src="{{ asset('js/parallax.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.js') }}"></script>
    <script src="{{ asset('js/jquery.shuffle.min.js') }}"></script>
    <script src="{{ asset('js/jquery.countTo.js') }}"></script>
    <script src="{{ asset('js/jquery.inview.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.js') }}"></script>
    <script src="{{ asset('js/datepicker.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>

    @include('layouts._footer')
</div>

<script>
    const $ = (s,sc=document)=>sc.querySelector(s);
    const on = (el,ev,cb)=>el&&el.addEventListener(ev,cb);

    // Pages dropdown: click toggle (hover is CSS-based on desktop)
    const pagesBtn = $('#pages-btn'), pagesMenu = $('#pages-menu');
    on(pagesBtn,'click',(e)=>{
        e.preventDefault();
        const hidden = pagesMenu.classList.toggle('hidden');
        pagesBtn.setAttribute('aria-expanded', String(!hidden));
    });
    on(document,'click',(e)=>{
        if(pagesMenu && !pagesMenu.classList.contains('hidden')){
            if(!pagesMenu.contains(e.target) && !pagesBtn.contains(e.target)){
                pagesMenu.classList.add('hidden');
                pagesBtn.setAttribute('aria-expanded','false');
            }
        }
    });

    // User dropdown
    const userBtn = $('#user-btn'), userMenu = $('#user-menu');
    on(userBtn,'click',()=>{
        const hidden = userMenu.classList.toggle('hidden');
        userBtn.setAttribute('aria-expanded', String(!hidden));
    });
    on(document,'click',(e)=>{
        if(userMenu && !userMenu.classList.contains('hidden')){
            if(!userMenu.contains(e.target) && !userBtn.contains(e.target)){
                userMenu.classList.add('hidden');
                userBtn.setAttribute('aria-expanded','false');
            }
        }
    });

    // Mobile menu
    const mobileBtn = $('#mobile-btn'), mobileMenu = $('#mobile-menu');
    on(mobileBtn,'click',()=>{
        const hidden = mobileMenu.classList.toggle('hidden');
        mobileBtn.setAttribute('aria-expanded', String(!hidden));
    });
    on(window,'resize',()=>{
        if(innerWidth >= 1024 && mobileMenu && !mobileMenu.classList.contains('hidden')){
            mobileMenu.classList.add('hidden');
            mobileBtn && mobileBtn.setAttribute('aria-expanded','false');
        }
    });

    // Premium Toast system
    function addToast({ id, type='info', message='', timeout=5000 }){
        const root = document.getElementById('toast-root');
        if(!root) return;

        // Colors and icons
        const map = {
            success: {
                ring: 'ring-1 ring-emerald-300/60',
                grad: 'from-emerald-50/90 to-white/90',
                iconBg: 'bg-emerald-600',
                icon: 'fa-check',
                text: 'text-emerald-900',
                sub: 'text-emerald-700'
            },
            error: {
                ring: 'ring-1 ring-rose-300/60',
                grad: 'from-rose-50/90 to-white/90',
                iconBg: 'bg-rose-600',
                icon: 'fa-xmark',
                text: 'text-rose-900',
                sub: 'text-rose-700'
            },
            info: {
                ring: 'ring-1 ring-gray-300/60',
                grad: 'from-gray-50/90 to-white/90',
                iconBg: 'bg-gray-800',
                icon: 'fa-info',
                text: 'text-gray-900',
                sub: 'text-gray-600'
            }
        };
        const c = map[type] || map.info;

        const wrap = document.createElement('div');
        wrap.setAttribute('role','status');
        wrap.setAttribute('aria-live','polite');
        wrap.className = `pointer-events-auto rounded-xl border border-white/60 ${c.ring} bg-gradient-to-br ${c.grad} backdrop-blur-sm shadow-xl overflow-hidden`;

        // Inner
        wrap.innerHTML = `
            <div class="toast-enter flex max-w-sm items-start gap-3 px-4 py-3 sm:px-5 sm:py-4">
                <div class="mt-0.5 inline-flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full ${c.iconBg} text-white shadow-sm">
                    <i class="fa-solid ${c.icon} text-sm"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium ${c.text}">${escapeHtml(String(message))}</p>
                    <p class="mt-0.5 text-xs ${c.sub}">Tap to dismiss</p>
                </div>
                <button type="button" aria-label="Close"
                        class="ml-1 inline-flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-md text-gray-500 hover:bg-black/5 focus:outline-none">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
        `;

        // Mount
        root.appendChild(wrap);

        // Enter animation
        requestAnimationFrame(()=>{
            const inner = wrap.firstElementChild;
            inner.classList.add('toast-enter-active');
            inner.classList.remove('toast-enter');
        });

        // Close logic
        const close = ()=>{
            const inner = wrap.firstElementChild;
            inner.classList.remove('toast-enter-active');
            inner.classList.add('toast-leave');
            requestAnimationFrame(()=> inner.classList.add('toast-leave-active'));
            setTimeout(()=> wrap.remove(), 200);
        };

        // Auto-dismiss
        let timer = null;
        if (timeout && timeout > 0){
            timer = setTimeout(close, timeout);
        }

        // Interactions
        wrap.addEventListener('mouseenter', ()=> timer && clearTimeout(timer));
        wrap.addEventListener('mouseleave', ()=>{
            if(timeout && timeout > 0) timer = setTimeout(close, 2000);
        });
        wrap.addEventListener('click', close);
        wrap.querySelector('button')?.addEventListener('click', (e)=>{ e.stopPropagation(); close(); });
    }

    // Escape helper to avoid HTML injection in toasts
    function escapeHtml(str){
        return str.replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }
</script>

<script src="{{ asset('js/custom.js') }}"></script>
</body>
</html>
