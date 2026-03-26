<x-layout>
    <x-slot:title>Home page</x-slot:title>
@include('partials.header')
    <div id="about" class="@container mt-10">
<div class="flex flex-col-reverse gap-10 px-4 py-10 lg:flex-row items-center">
<div class="flex flex-col gap-8 flex-1 text-center lg:text-left">
<div class="flex flex-col gap-4">
<h1 class="text-4xl md:text-5xl lg:text-6xl font-black leading-tight tracking-[-0.033em]">
                                        Powerful Store Locator &amp; Map Management
                                    </h1>
<h2 class="text-base md:text-lg lg:text-xl font-normal leading-relaxed text-slate-600 dark:text-slate-400 max-w-2xl mx-auto lg:mx-0">
                                        Manage your locations with ease and style. Real-time sync, advanced analytics, and custom styling to match your brand.
                                    </h2>
</div>
<div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
<a href="{{ route('register') }}" class="flex cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-8 bg-primary text-white text-base font-bold leading-normal tracking-[0.015em] shadow-lg shadow-primary/30 hover:bg-primary/90 hover:-translate-y-0.5 transition-all">
    <span class="truncate">Start Free Trial</span>
</a>
<a href="{{ route('demo') }}" class="flex cursor-pointer items-center justify-center overflow-hidden rounded-lg h-12 px-8 bg-white dark:bg-slate-800 text-slate-900 dark:text-white text-base font-bold leading-normal tracking-[0.015em] border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
    <span class="truncate">View Demo</span>
</a>
</div>
</div>
<div class="flex-1 w-full max-w-2xl">
<div class="w-full bg-center bg-no-repeat aspect-[4/3] bg-cover rounded-xl shadow-2xl relative overflow-hidden bg-slate-200 dark:bg-slate-800" data-alt="3D illustrated map with location pins" data-location="New York" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuClEmllqNyxQQDSFJSDdvDaoHOaqmAk7fJbP1RVYbqFwSEYfT9v1jRTIyPxgOvhdlPD4SVh65pZNbHf0XoA_EtiXhic-R6EWFtUDf0jSaa8OxyQvdGee8CitxpqOPwyua1KK11e7V1YJxVWYkey7fXb0Ck52vhpMauqYX1xcOGKjVPj2Lxs20Ls_jXPcBjSntSUCmDyp_HihTUjxXdta6P27iJx2UKLAxjjf5dbznqpIHl_zHOdzUIRP7en5vl_3fLNHMnZLh6gItQ');">
<div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 to-transparent"></div>
<div class="absolute bottom-6 left-6 right-6 bg-white/90 dark:bg-slate-900/90 backdrop-blur-sm p-4 rounded-lg border border-white/20 dark:border-slate-700/50 flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="bg-primary/20 text-primary p-2 rounded-full">
<span class="material-symbols-outlined text-xl">location_on</span>
</div>
<div>
<p class="text-sm font-bold text-slate-900 dark:text-white">New Store Added</p>
<p class="text-xs text-slate-600 dark:text-slate-400">Downtown Branch synchronized</p>
</div>
</div>
<span class="text-xs font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-100 dark:bg-emerald-900/30 px-2 py-1 rounded">Live</span>
</div>
</div>
</div>
</div>
</div>
<div id="features" class="flex flex-col gap-12 px-4 py-32 @container">
<div class="flex flex-col gap-4 text-center items-center">
<h2 class="text-primary font-semibold tracking-wide uppercase text-sm">Features</h2>
<h3 class="tracking-tight text-3xl md:text-4xl font-black leading-tight max-w-[720px]">
                                Why Choose MapMange?
                            </h3>
<p class="text-base md:text-lg text-slate-600 dark:text-slate-400 font-normal leading-relaxed max-w-[720px]">
                                Everything you need to manage your store locations and interactive maps, built for modern businesses.
                            </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
<div class="flex flex-col gap-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-8 hover:shadow-xl hover:border-primary/30 transition-all group">
<div class="w-14 h-14 rounded-lg bg-primary/10 text-primary flex items-center justify-center group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-3xl">palette</span>
</div>
<div class="flex flex-col gap-2 mt-2">
<h4 class="text-xl font-bold leading-tight">Custom Map Styling</h4>
<p class="text-slate-600 dark:text-slate-400 text-base leading-relaxed">Tailor the look and feel of your maps to seamlessly match your brand identity. Choose from hundreds of presets or build your own.</p>
</div>
</div>
<div class="flex flex-col gap-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-8 hover:shadow-xl hover:border-primary/30 transition-all group">
<div class="w-14 h-14 rounded-lg bg-primary/10 text-primary flex items-center justify-center group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-3xl">sync</span>
</div>
<div class="flex flex-col gap-2 mt-2">
<h4 class="text-xl font-bold leading-tight">Real-time Data Sync</h4>
<p class="text-slate-600 dark:text-slate-400 text-base leading-relaxed">Keep your store locations and information up-to-date across all platforms instantly. Connect with your existing inventory systems.</p>
</div>
</div>
<div class="flex flex-col gap-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-8 hover:shadow-xl hover:border-primary/30 transition-all group">
<div class="w-14 h-14 rounded-lg bg-primary/10 text-primary flex items-center justify-center group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-3xl">insights</span>
</div>
<div class="flex flex-col gap-2 mt-2">
<h4 class="text-xl font-bold leading-tight">Advanced Analytics</h4>
<p class="text-slate-600 dark:text-slate-400 text-base leading-relaxed">Gain valuable insights into user interactions and location performance. Understand which stores are driving the most traffic.</p>
</div>
</div>
</div>
</div>
<!-- Ready to install section -->
<section id="how_work" class="px-4 pb-32 max-w-7xl mx-auto flex flex-col items-center gap-16">
    <div class="flex flex-col gap-8 text-center items-center max-w-3xl">
        <h2 class="tracking-tight text-3xl md:text-4xl font-black leading-tight">
            How it work
        </h2>
    </div>

    <!-- Bottom: Steps -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full">
        <!-- Step 1 -->
        <div class="relative flex flex-col items-center text-center gap-6 p-8 rounded-2xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="absolute -top-3 -right-3 w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center font-black text-lg shadow-lg z-10">1</div>
            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                <span class="material-symbols-outlined text-primary text-5xl">person_add</span>
            </div>
            <p class="text-slate-600 dark:text-slate-400 text-sm font-semibold leading-relaxed">
                Sign up for an account and get access to your dashboard.
            </p>
        </div>

        <!-- Step 2 -->
        <div class="relative flex flex-col items-center text-center gap-6 p-8 rounded-2xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="absolute -top-3 -right-3 w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center font-black text-lg shadow-lg z-10">2</div>
            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                <span class="material-symbols-outlined text-primary text-5xl">storefront</span>
            </div>
            <p class="text-slate-600 dark:text-slate-400 text-sm font-semibold leading-relaxed">
                Add locations through the control panel.
            </p>
        </div>

        <!-- Step 3 -->
        <div class="relative flex flex-col items-center text-center gap-6 p-8 rounded-2xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition-all group">
            <div class="absolute -top-3 -right-3 w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center font-black text-lg shadow-lg z-10">3</div>
            <div class="w-20 h-20 rounded-2xl bg-primary/10 flex items-center justify-center group-hover:scale-110 transition-transform">
                <span class="material-symbols-outlined text-primary text-5xl">code</span>
            </div>
            <p class="text-slate-600 dark:text-slate-400 text-sm font-semibold leading-relaxed">
                Copy and paste your embed code into your website and that's it!
            </p>
        </div>
    </div>
</section>

<!-- Pack  -->

<div id="pricing" class="max-w-6xl mx-auto">
                <header class="text-center mb-12">
                    <h2 class="tracking-tight text-3xl md:text-4xl font-black leading-tight">Flexible Plans for
                        Every Business</h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-2 max-w-2xl mx-auto">Choose the plan that fits your
                        needs and scale your stores with ease. No hidden fees, cancel anytime.</p>
                </header>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch pb-12">
                    <!-- Basic Plan -->
                    <div
                        class="flex flex-col gap-6 rounded-2xl border-2 border-primary bg-slate-900 text-white p-8 relative transition-all hover:shadow-xl hover:-translate-y-1">
                        <div class="flex flex-col gap-2">
                            <h3 class="text-slate-400 text-xs font-bold uppercase tracking-widest">
                                Basic</h3>
                            <div class="flex items-baseline gap-1">
                                <span
                                    class="text-white text-4xl font-black tracking-tight">$0.00</span>
                                <span class="text-slate-400 text-sm font-medium">/mo</span>
                            </div>
                            <p class="text-slate-300 text-xs mt-2">Perfect for side projects and
                                small boutiques.</p>
                        </div>
                        <button
                            class="w-full flex cursor-pointer items-center justify-center rounded-xl h-11 px-6 bg-primary text-white text-sm font-bold hover:brightness-110 transition-all shadow-lg shadow-primary/20">
                            <a href="/register">Get Started</a> 
                        </button>
                        <div class="flex flex-col gap-4 pt-4 border-t border-slate-800">
                            <div class="flex items-center gap-3 text-xs text-slate-200">
                                <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                                10 stores included
                            </div>
                            <div class="flex items-center gap-3 text-xs text-slate-200">
                                <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                                Standard analytics
                            </div>
                            <div class="flex items-center gap-3 text-xs text-slate-200">
                                <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                                Email support
                            </div>
                            <div class="flex items-center gap-3 text-xs text-slate-400">
                                <span
                                    class="material-symbols-outlined text-slate-600 text-[18px]">cancel</span>
                                Custom domains
                            </div>
                        </div>
                    </div>

                    <!-- Pro Plan -->
                    <div
                        class="flex flex-col gap-6 rounded-2xl border border-border bg-white dark:bg-slate-900/50 p-8 transition-all hover:shadow-xl hover:-translate-y-1">
                        <div class="flex flex-col gap-2">
                            <h3 class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-widest">Pro</h3>
                            <div class="flex items-baseline gap-1">
                                <span class="text-slate-900 dark:text-white text-4xl font-black tracking-tight">$20.00</span>
                                <span class="text-slate-500 dark:text-slate-400 text-sm font-medium">/mo</span>
                            </div>
                            <p class="text-slate-600 dark:text-slate-400 text-xs mt-2">The standard for growing professional businesses.</p>
                        </div>
                        <button
                            class="w-full flex cursor-pointer items-center justify-center rounded-xl h-11 px-6 bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-white text-sm font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                            Coming Soon
                        </button>
                        <div class="flex flex-col gap-4 pt-4 border-t border-slate-100 dark:border-slate-800">
                            <div class="flex items-center gap-3 text-xs text-slate-700 dark:text-slate-300">
                                <span class="material-symbols-outlined text-primary text-[18px]">verified</span>
                                100 stores included
                            </div>
                            <div class="flex items-center gap-3 text-xs text-slate-700 dark:text-slate-300">
                                <span class="material-symbols-outlined text-primary text-[18px]">verified</span>
                                Advanced analytics dashboard
                            </div>
                            <div class="flex items-center gap-3 text-xs text-slate-700 dark:text-slate-300">
                                <span class="material-symbols-outlined text-primary text-[18px]">verified</span>
                                Priority support
                            </div>
                            <div class="flex items-center gap-3 text-xs text-slate-700 dark:text-slate-300">
                                <span class="material-symbols-outlined text-primary text-[18px]">verified</span>
                                Custom domains & branding
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<!-- Integration Section -->
<section class="px-4 pt-32 max-w-7xl mx-auto">
    <div class="flex flex-col xl:flex-row gap-12 items-center">
        <div class="xl:w-1/3 text-center xl:text-left min-w-[400px]">
            <h2 class="tracking-tight text-3xl md:text-4xl font-black leading-tight ">
                Integrate <br class="hidden xl:block"> seamlessly anywhere
            </h2>
        </div>

        <div class="xl:w-2/3 grid grid-cols-1 md:grid-cols-2 gap-8 w-full">
            <div class="bg-white dark:bg-slate-900/50 p-10 rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-50 dark:border-slate-800 flex flex-col gap-6 hover:shadow-xl transition-shadow">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="32" height="32">
                        <path d="M125.7 233.4L227.2 511.4C156.2 477 107.3 404.2 107.3 320C107.3 289.1 113.9 259.9 125.7 233.4zM463.6 309.3C463.6 283 454.2 264.8 446.1 250.6C435.3 233.1 425.2 218.2 425.2 200.7C425.2 181.1 440 162.9 460.9 162.9C461.8 162.9 462.7 163 463.7 163.1C425.8 128.4 375.4 107.2 320 107.2C245.7 107.2 180.3 145.3 142.2 203.1C147.2 203.3 151.9 203.4 155.9 203.4C178.1 203.4 212.6 200.7 212.6 200.7C224.1 200 225.4 216.9 214 218.2C214 218.2 202.5 219.5 189.7 220.2L267.2 450.6L313.8 311L280.7 220.2C269.2 219.5 258.4 218.2 258.4 218.2C246.9 217.5 248.3 200 259.7 200.7C259.7 200.7 294.8 203.4 315.7 203.4C337.9 203.4 372.4 200.7 372.4 200.7C383.9 200 385.2 216.9 373.8 218.2C373.8 218.2 362.3 219.5 349.5 220.2L426.4 448.9L447.6 378C456.6 348.6 463.6 327.5 463.6 309.3zM323.7 338.6L259.9 524.1C279 529.7 299.1 532.8 320 532.8C344.8 532.8 368.5 528.5 390.6 520.7C390 519.8 389.5 518.8 389.1 517.8L323.7 338.6zM506.7 217.9C507.6 224.7 508.1 231.9 508.1 239.8C508.1 261.4 504.1 285.6 491.9 316L426.9 503.9C490.2 467 532.7 398.5 532.7 320C532.7 283 523.3 248.2 506.7 217.9zM72 320C72 183 183 72 320 72C457 72 568 183 568 320C568 457 457 568 320 568C183 568 72 457 72 320zM556.6 320C556.6 189.3 450.7 83.4 320 83.4C189.3 83.4 83.4 189.3 83.4 320C83.4 450.7 189.3 556.6 320 556.6C450.7 556.6 556.6 450.7 556.6 320z"/>
                    </svg>

                    <span class="text-2xl font-black  text-slate-900 dark:text-white">Wordpress</span>
                </div>
                <p class="text-slate-500 dark:text-slate-400 leading-relaxed font-medium">
                    Our Wordpress store locator is an easy-to-install and fully customizable for your business.
                </p>
            </div>

            <div class="bg-white dark:bg-slate-900/50 p-10 rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-slate-50 dark:border-slate-800 flex flex-col gap-6 hover:shadow-xl transition-shadow">
                <span class="text-2xl font-black  text-slate-900 dark:text-white">Any Platform</span>
                <p class="text-slate-500 dark:text-slate-400 leading-relaxed font-medium">
                    MapMange can create a store locator for any HTML website with copy and paste code.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- section-slide -->
<section class="section-slide border-y border-slate-100 overflow-hidden pt-10">
    <div class="swiper platform-swiper">
        <div class="swiper-wrapper flex items-center">
            <div class="swiper-slide flex justify-center  transition-all ">
               <svg width="100px" height="100px" viewBox="-18 0 292 292" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="xMidYMid" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
               </g><g id="SVGRepo_iconCarrier"> <g> <path d="M223.773626,57.3402078 C223.572932,55.8793405 222.29409,55.0718963 221.236945,54.9832175 C220.182133,54.8945386 197.853734,53.2399781 197.853734,53.2399781 C197.853734,53.2399781 182.346604,37.8448639 180.64537,36.1412966 C178.941803,34.4377293 175.616346,34.9558004 174.325836,35.336186 C174.134476,35.3921937 170.937371,36.3793293 165.646977,38.0152206 C160.466266,23.1101737 151.325344,9.41162582 135.241802,9.41162582 C134.798408,9.41162582 134.341011,9.43029505 133.883615,9.45596525 C129.309654,3.40713457 123.643542,0.779440373 118.74987,0.779440373 C81.285392,0.779440373 63.3862673,47.6135387 57.7738299,71.414474 C43.2164974,75.9254268 32.8737437,79.1318671 31.5528956,79.5472575 C23.4271131,82.0956074 23.1704111,82.3523094 22.1039313,90.0090275 C21.2988208,95.8058236 0.0369009009,260.235071 0.0369009009,260.235071 L165.714653,291.277334 L255.485648,271.856667 C255.485648,271.856667 223.971987,58.8010751 223.773626,57.3402078 L223.773626,57.3402078 Z M156.48972,40.8482763 C152.328815,42.1364532 147.598499,43.5996542 142.471461,45.1865388 C142.476129,44.1994032 142.480796,43.2262696 142.480796,42.1644571 C142.480796,32.8998514 141.194953,25.4414939 139.132003,19.5280151 C147.418807,20.5688247 152.937899,29.9967861 156.48972,40.8482763 L156.48972,40.8482763 Z M128.852258,21.3646006 C131.155574,27.1380602 132.65378,35.4225312 132.65378,46.6030666 C132.65378,47.1748118 132.649112,47.6975503 132.644445,48.2272897 C123.52686,51.0510108 113.620499,54.1174319 103.690802,57.1931876 C109.265901,35.6768995 119.716003,25.2851391 128.852258,21.3646006 L128.852258,21.3646006 Z M117.720729,10.8281537 C119.337951,10.8281537 120.966841,11.3765623 122.525722,12.4500431 C110.519073,18.099819 97.6489725,32.3304399 92.2138928,60.7473424 C84.2701352,63.2070135 76.506069,65.6106769 69.3277499,67.834649 C75.6939575,46.1596724 90.8113669,10.8281537 117.720729,10.8281537 L117.720729,10.8281537 Z" fill="#95BF46"> </path> <path d="M221.236945,54.9832175 C220.182133,54.8945386 197.853734,53.2399781 197.853734,53.2399781 C197.853734,53.2399781 182.346604,37.8448639 180.64537,36.1412966 C180.008283,35.5065427 179.149498,35.1821649 178.251042,35.0421456 L165.723988,291.275001 L255.485648,271.856667 C255.485648,271.856667 223.971987,58.8010751 223.773626,57.3402078 C223.572932,55.8793405 222.29409,55.0718963 221.236945,54.9832175" fill="#5E8E3E"> </path> <path d="M135.241802,104.585029 L124.173282,137.510551 C124.173282,137.510551 114.474617,132.334507 102.586984,132.334507 C85.1592573,132.334507 84.2818035,143.272342 84.2818035,146.028387 C84.2818035,161.066452 123.48252,166.828244 123.48252,202.052414 C123.48252,229.764553 105.90544,247.610004 82.2048516,247.610004 C53.7646126,247.610004 39.2212821,229.90924 39.2212821,229.90924 L46.8359944,204.750118 C46.8359944,204.750118 61.7853808,217.585214 74.4011133,217.585214 C82.6435785,217.585214 85.9970391,211.095323 85.9970391,206.353338 C85.9970391,186.736644 53.8369559,185.861524 53.8369559,153.629098 C53.8369559,126.500372 73.3089633,100.246767 112.614694,100.246767 C127.760108,100.246767 135.241802,104.585029 135.241802,104.585029" fill="#FFFFFF"> 
               </path> </g> </g>
            </svg>
            </div>
            <div class="swiper-slide flex justify-center  transition-all opacity-50">
                <svg width="100px" height="100px" viewBox="0 0 48 48" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>Wordpress-color</title> <desc>Created with Sketch.</desc> <defs> </defs> <g id="Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g id="Color-" transform="translate(-400.000000, -760.000000)" fill="#00759D"> <path d="M400,783.99925 C400,793.499047 405.520173,801.708803 413.525923,805.598425 L402.077565,774.232445 C400.747023,777.216038 400,780.519141 400,783.99925 Z M440.201556,782.788712 C440.201556,779.821619 439.135023,777.768055 438.222994,776.170505 C437.006456,774.191943 435.864921,772.517891 435.864921,770.540829 C435.864921,768.33426 437.537473,766.280696 439.895547,766.280696 C440.00205,766.280696 440.102553,766.294197 440.206056,766.300197 C435.936923,762.388075 430.247245,760 423.99955,760 C415.614288,760 408.238557,764.302134 403.946923,770.816838 C404.510941,770.834839 405.041958,770.845339 405.491972,770.845339 C408.00155,770.845339 411.888172,770.540829 411.888172,770.540829 C413.181212,770.464327 413.334217,772.366386 412.041176,772.517891 C412.041176,772.517891 410.740636,772.670896 409.29459,772.747398 L418.033864,798.743211 L423.287028,782.991218 L419.548911,772.747398 C418.25587,772.670896 417.030332,772.517891 417.030332,772.517891 C415.737292,772.441389 415.888797,770.464327 417.183337,770.540829 C417.183337,770.540829 421.146461,770.845339 423.504535,770.845339 C426.014113,770.845339 429.900734,770.540829 429.900734,770.540829 C431.195275,770.464327 431.34678,772.366386 430.053739,772.517891 C430.053739,772.517891 428.751698,772.670896 427.307153,772.747398 L435.980424,798.545205 L438.375999,790.546955 C439.411032,787.225851 440.201556,784.842276 440.201556,782.788712 Z M445.059908,772.48534 C445.163411,773.250364 445.221913,774.06939 445.221913,774.952917 C445.221913,777.387493 444.765899,780.125079 443.396356,783.549686 L436.065627,804.743848 C443.20135,800.584218 448,792.852977 448,783.9997 C448,779.82657 446.933467,775.903947 445.059908,772.48534 Z M424.421063,786.098716 L417.219338,807.022869 C419.370405,807.655889 421.644476,808.0009 423.99955,808.0009 C426.794137,808.0009 429.474721,807.517885 431.969299,806.640358 C431.906297,806.536854 431.846295,806.428851 431.798294,806.310347 L424.421063,786.098716 Z" id="Wordpress"> </path> </g> </g> </g></svg>
            </div>
            <div class="swiper-slide flex justify-center  transition-all opacity-50">
                <svg fill="#000000" width="100px" height="100px" viewBox="0 0 24 24" role="img" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><title>Wix icon</title><path d="M13.731 7.509c-.476.249-.653.67-.653 1.832 0 0 .241-.233.598-.363.26-.094.483-.237.612-.331.401-.295.464-.674.464-1.312 0 0-.656-.018-1.021.174m-2.82.272c-.388.342-.502.887-.502.887l-1.284 4.975L8.057 9.57c-.104-.433-.291-.968-.588-1.33-.378-.46-1.146-.49-1.228-.49-.082 0-.85.03-1.228.49-.296.362-.484.897-.588 1.33l-1.068 4.072-1.284-4.975s-.113-.545-.5-.887C.942 7.227 0 7.345 0 7.345l2.459 9.297s.811.059 1.217-.148c.533-.272.787-.482 1.11-1.747.287-1.127 1.091-4.44 1.166-4.676.038-.116.085-.395.29-.395.208 0 .252.278.288.395.074.236.88 3.549 1.167 4.676.323 1.265.576 1.475 1.11 1.747.405.207 1.216.148 1.216.148l2.46-9.297s-.943-.118-1.572.436m3.84 1.082s-.154.238-.505.434c-.225.126-.441.212-.674.323-.388.186-.494.394-.494.71V16.643s.62.079 1.027-.128c.522-.266.642-.523.647-1.68V9.2h-.001zm6.13 3.153L24 7.376s-1.317-.224-1.969.369c-.417.38-.883 1.063-.883 1.063L20 10.463c-.056.086-.13.18-.245.18-.117 0-.19-.094-.245-.18l-1.148-1.655s-.467-.683-.884-1.063c-.652-.593-1.969-.37-1.969-.37l3.12 4.641-3.112 4.626s1.372.174 2.024-.42c.417-.38.82-.998.82-.998l1.149-1.654c.055-.086.128-.18.245-.18.116 0 .189.094.245.18l1.148 1.654s.427.618.844.998c.652.594 2 .42 2 .42Z"></path></g></svg>
            </div>
            <div class="swiper-slide flex justify-center  transition-all ">
                <svg width="100px" height="100px" viewBox="0 -26 256 256" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="xMidYMid" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <g> <path d="M162.931025,40.6692367 C158.108009,35.8462208 150.287249,35.8462208 145.466793,40.6692367 L66.8700656,119.268524 C57.2189139,128.911995 41.5825121,128.911995 31.9390403,119.268524 C22.2853286,109.622492 22.2853286,93.9835301 31.9390403,84.3323783 L109.022815,7.24860376 C99.3767831,-2.399988 83.7352613,-2.399988 74.0892296,7.24860376 L14.4671277,66.8681457 C-4.82237589,86.1627692 -4.82237589,117.438133 14.4671277,136.735316 C33.7617512,156.02994 65.0371148,156.02994 84.3317383,136.735316 L162.931025,58.1360293 C167.751481,53.3130134 167.751481,45.4922525 162.931025,40.6692367 L162.931025,40.6692367 Z M189.129934,14.4728876 C169.835311,-4.82429588 138.559947,-4.82429588 119.265324,14.4728876 L40.6685967,93.0670547 C35.8481408,97.8875106 35.8481408,105.713391 40.6685967,110.533847 C45.4916125,115.356863 53.3098135,115.356863 58.1328293,110.533847 L136.734676,31.9396803 C146.380708,22.2910885 162.01711,22.2910885 171.660582,31.9396803 C176.488718,36.7601362 184.306918,36.7601362 189.129934,31.9396803 C193.95295,27.1115444 193.95295,19.2959035 189.129934,14.4728876 L189.129934,14.4728876 Z M215.331403,93.0670547 C210.508387,88.2491588 202.685067,88.2491588 197.862051,93.0670547 L119.265324,171.663782 C109.619292,181.309813 93.9777701,181.309813 84.3317383,171.663782 C79.5112824,166.843326 71.6930815,166.843326 66.8700656,171.663782 C62.0393698,176.489358 62.0393698,184.310118 66.8700656,189.128014 C86.1570092,208.422638 117.440053,208.422638 136.734676,189.128014 L215.331403,110.533847 C220.151859,105.713391 220.151859,97.8875106 215.331403,93.0670547 L215.331403,93.0670547 Z M241.532872,66.8707056 C222.238249,47.5786421 190.957765,47.5786421 171.668262,66.8707056 L93.0664147,145.469993 C88.2433988,150.287889 88.2433988,158.113769 93.0664147,162.934225 C97.8919905,167.759801 105.712751,167.759801 110.533207,162.934225 L189.129934,84.3374983 C198.773406,74.6889066 214.417488,74.6889066 224.06096,84.3374983 C233.706991,93.9835301 233.706991,109.622492 224.06096,119.268524 L146.977185,196.354858 C156.623217,205.99833 172.257059,205.99833 181.91077,196.354858 L241.532872,136.735316 C260.822376,117.438133 260.822376,86.1627692 241.532872,66.8707056 L241.532872,66.8707056 Z" fill="#1A1918"> </path> </g> </g></svg>
            </div>
            <div class="swiper-slide flex justify-center  transition-all ">
                <svg width="100px" height="100px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="512" cy="512" r="512" style="fill:#ee672f"></circle> <path d="M512.21 256 290.32 384.08V640l63.37 36.55-.41-255.84 158.51-91.61 158.52 91.63v255.74L733.68 640V383.87zm31.48 420.58L512 694.9l-31.79-18.22V420.73l-63.37 36.55.1 255.84L512 768l95-54.88V457.28l-63.37-36.55z" style="fill:#fff"></path> </g></svg>
            </div>
            <div class="swiper-slide flex justify-center  transition-all ">
                <svg width="100px" height="100px" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <circle cx="512" cy="512" r="512" style="fill:#4353ff"></circle> <path d="M399.57 494.6c0-11.39-11.07-23.48-30.24-23.48-21.52 0-45.16 15.79-48.77 47.28-3.69 31.81 16.1 45.95 36 45.95s30.39-7.78 41.08-18.14c-9.19-11.55-21-6.2-23.33-5a23.88 23.88 0 0 1-12.33 3c-7.7 0-15.55-3.46-15.55-17.83 49.37-4.92 53.14-20.38 53.14-31.78zm-24.43 1.88c-.31 3.53-1.73 9.58-26.7 13 5.26-18.69 15.32-20.11 19.95-20.11a6.52 6.52 0 0 1 6.76 7.12zm-83.57 3.06s-10.6 33.3-11.47 36c-.3-2.77-8.1-62.54-8.1-62.54-18.06 0-27.72 12.88-32.83 26.47 0 0-12.88 33.38-14 36.21-.08-2.59-2-35.81-2-35.81-1.1-16.65-16.34-26.78-28.67-26.78l14.92 90.56c18.93-.08 29.14-12.88 34.48-26.47 0 0 11.39-29.45 11.86-30.79.08 1.26 8.17 57.26 8.17 57.26 19 0 29.22-12 34.71-25.13l26.62-65.42c-18.68-.02-28.58 12.79-33.68 26.45zM469.31 471c-11.7 0-20.66 6.36-28.2 15.71v-.08l6.75-54.43c-15.55 0-28.2 13.51-30.63 33.61l-11.78 97.15c9 0 18.46-2.59 23.56-9.19a26.09 26.09 0 0 0 21.52 10.6c26.23 0 44.22-30.47 44.22-59.06C494.6 479.21 482 471 469.31 471zm-2.43 46.73c-2.75 15.94-11.62 26.78-20.18 26.78s-12.33-3.85-12.33-3.85c1.65-14 2.67-22.54 5.81-29.92s10.6-19.16 18.38-19.16c7.61-.04 11.07 10.09 8.32 26.11zm93.38-44.61H542l.08-.94c1.26-11.94 4.08-18.22 13.43-19.24 6.36-.63 9.19-3.93 9.9-7.54.55-2.83 2.28-12.64 2.28-12.64-36.76-.24-48.3 15.63-51.29 39.82l-.08.55h-.39c-6 0-12.57 6.75-13.67 15.32l-.39 3.14h12.25l-10.29 85-3.14 15.24c.39 0 .86.08 1.26.08 17.2-.63 28.2-14.22 30.63-33.93l8-66.37h5.73c5.65 0 12.25-5.65 13.43-15.08zm95.19-1.57c-21.13 0-41.08 15.55-47.2 40s3.14 53.33 34.24 53.33 48.93-30.08 48.93-55.13c0-24.96-16.88-38.24-35.97-38.24zm8.56 45.4c-1.1 11.07-6 27.88-19.32 27.88s-11.55-19.63-10.21-29c1.41-10 7-24.19 19-24.19 10.77-.02 11.79 12.78 10.52 25.27zm131.79-17.4s-10.6 33.3-11.47 36c-.31-2.83-8.09-62.6-8.09-62.6-18.06 0-27.72 12.88-32.83 26.47 0 0-12.88 33.38-14 36.21-.08-2.59-2-35.81-2-35.81-1.1-16.65-16.34-26.78-28.67-26.78l14.84 90.56c18.93-.08 29.14-12.88 34.48-26.47 0 0 11.39-29.45 11.78-30.79.16 1.26 8.17 57.26 8.17 57.26 19 0 29.22-12 34.71-25.13l26.62-65.42c-18.62.03-28.51 12.84-33.54 26.5zm-218.26-66.84-15.39 124.18L559 572.2c.39 0 .86.08 1.26.08 16.57-.24 28.35-14.77 30.55-33.07l8.88-71.21c2.67-21.78-10.29-35.29-22.15-35.29z" style="fill:#fff"></path> </g></svg>
            </div>
            <div class="swiper-slide flex justify-center  transition-all ">
                <svg fill="" width="100px" height="100px" viewBox="0 0 14 14" role="img" focusable="false" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" stroke=""><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="m 10.962697,2.543045 c -0.934655,0 -1.7174398,0.60303 -1.9607125,1.50769 -0.42561,-1.36074 -1.5351023,-1.50769 -1.9909456,-1.50769 -0.4635775,0 -1.56557,0.14719 -1.9986798,1.50769 -0.2432727,-0.90466 -1.0183235,-1.50769 -1.9607123,-1.50769 -1.1472253,0 -2.0516466,0.79427 -2.0516466,1.80932 0,0.67872 0.097965,0.77973 1.8086083,5.47199 0.5242784,1.41956 1.5883035,1.62533 2.1735173,1.62533 0.9194208,0 1.6415048,-0.45607 2.0139136,-1.26511 0.3724088,0.8163 1.0942584,1.27238 2.0139136,1.27238 0.5852138,0 1.649004,-0.21327 2.173517,-1.63283 1.794078,-4.89007 1.816342,-4.81812 1.816342,-5.32482 0.01477,-1.13246 -0.843954,-1.95626 -2.037115,-1.95626 z m 0.617322,2.69077 -1.536743,4.13517 c -0.1856185,0.50365 -0.4973263,0.87231 -1.0837119,0.87231 -0.5493557,0 -0.8760629,-0.29085 -1.0319168,-0.7945 l -0.9205927,-2.75194 -0.022265,0 -0.9205926,2.75194 c -0.1631193,0.50388 -0.4898266,0.78747 -1.0316825,0.78747 -0.5863857,0 -0.8983278,-0.36889 -1.0837119,-0.87231 L 2.4268248,5.255145 C 2.3007355,4.907575 2.2412064,4.694775 2.2412064,4.446575 c 0,-0.38295 0.3712369,-0.6881 0.8983278,-0.6881 0.4380314,0 0.7497392,0.27655 0.8462983,0.68084 l 1.0319169,3.27691 0.022265,0 1.046682,-3.2059 c 0.1410888,-0.461 0.386002,-0.75185 0.9130929,-0.75185 0.5270908,0 0.7720041,0.28382 0.9130929,0.75185 l 1.0466819,3.2059 0.022265,0 1.0319169,-3.27691 c 0.09656,-0.40429 0.408267,-0.68084 0.846298,-0.68084 0.519591,0 0.898328,0.31218 0.898328,0.83692 -0.0075,0.18445 -0.09656,0.37593 -0.178353,0.63842 z"></path></g></svg>
            </div>
            <div class="swiper-slide flex justify-center  transition-all ">
                <svg fill="#000000" width="100px" height="100px" viewBox="0 0 24 24" role="img" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><path d="M12.645 13.663h3.027c.861 0 1.406-.474 1.406-1.235 0-.717-.545-1.234-1.406-1.234h-3.027c-.1 0-.187.086-.187.172v2.125c.015.1.086.172.187.172zm0 4.896h3.128c.961 0 1.535-.488 1.535-1.35 0-.746-.545-1.35-1.535-1.35h-3.128c-.1 0-.187.087-.187.173v2.34c.015.115.086.187.187.187zM23.72.053l-8.953 8.93h1.464c2.281 0 3.63 1.435 3.63 3 0 1.235-.832 2.14-1.722 2.541-.143.058-.143.259.014.316 1.033.402 1.765 1.48 1.765 2.742 0 1.78-1.19 3.202-3.5 3.202h-6.342c-.1 0-.187-.086-.187-.172V13.85L.062 23.64c-.13.13-.043.359.143.359h23.631a.16.16 0 0 0 .158-.158V.182c.043-.158-.158-.244-.273-.13z"></path></g></svg>
            </div>
        </div>
  </div>
</section>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper('.platform-swiper', {
      slidesPerView: 2,
      spaceBetween: 40,
      loop: true,   
      freeMode: true, 
      speed: 4000, 
      autoplay: {
        delay: 0, 
        disableOnInteraction: false,
      },
      breakpoints: {
        640: { slidesPerView: 3 },
        1024: { slidesPerView: 5 }
      }
    });
</script>

<!-- pricing -->
<div  class="px-4 py-20 @container">
    <div class="bg-primary rounded-2xl p-10 md:p-16 flex flex-col items-center text-center gap-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -mr-20 -mt-20"></div>
<div class="absolute bottom-0 left-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -ml-20 -mb-20"></div>
<h2 class="text-3xl md:text-5xl font-black text-white leading-tight z-10 max-w-2xl">
                                 Ready to transform your location management?
                             </h2>
<p class="text-primary-100 text-lg md:text-xl text-white/90 z-10 max-w-xl">
                                 Join thousands of businesses that trust MapMange to power their store locators.
                             </p>
<div class="flex flex-col sm:flex-row gap-4 z-10 mt-4">
<a href="/login" class="flex items-center justify-center rounded-lg h-14 px-8 bg-white text-primary text-base font-bold hover:bg-slate-50 transition-colors shadow-lg">
    Start Your Free Trial
</a>
</div>
</div>
</div>


 @include('partials.footer')

</x-layout>