<x-layout>
@include('partials.header')
<div class="min-h-screen">
    <main class="max-w-5xl mx-auto px-6 lg:px-10 py-12">
       

        <div class="space-y-6">
            <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                How to Create a Store Locator for Your Website
            </h1>
            <p class="text-slate-500 text-lg leading-relaxed max-w-3xl">
                Add a store locator to your website in minutes. Perfect for retailers, stockists, dealers, or any business with physical locations. No coding required.
            </p>
        </div>

        <!-- Content Body -->
        <div class="mt-12 space-y-16">
            
            <div class="space-y-8">
                <p class="text-slate-600 flex items-center gap-2 font-medium">
                    Add a beautiful store locator to your website in minutes. No coding required. <span class="text-primary">✨</span>
                </p>
                
                <div class="relative group">
                    <div class="rounded-2xl border border-slate-200 overflow-hidden shadow-2xl shadow-slate-200/50">
                        <!-- Visual representation of the image in screenshot -->
                        <div class="bg-white aspect-[16/9] flex flex-col">
                            <div class="bg-slate-50 border-b border-slate-100 px-4 py-2 flex items-center gap-2">
                                <div class="flex gap-1.5">
                                    <div class="w-2 h-2 rounded-full bg-slate-200"></div>
                                    <div class="w-2 h-2 rounded-full bg-slate-200"></div>
                                    <div class="w-2 h-2 rounded-full bg-slate-200"></div>
                                </div>
                                <div class="bg-white border border-slate-200 px-3 py-0.5 rounded-full text-[10px] text-slate-400 w-full max-w-[400px]">
                                    https://store-locator.py-media.com/demo
                                </div>
                            </div>
                            <div class="flex-1 bg-slate-100 p-4 flex gap-4">
                                <div class="w-full bg-white rounded-lg shadow-sm overflow-hidden flex flex-col">
                                    <div class="h-8 bg-slate-50 border-b border-slate-100 px-3 flex items-center justify-between">
                                        <div class="w-20 h-2 bg-slate-200 rounded"></div>
                                        <div class="w-4 h-4 bg-slate-200 rounded"></div>
                                    </div>
                                    <!-- <div class="flex-1 bg-[url('https://maps.googleapis.com/maps/api/staticmap?center=40.7128,-74.0060&zoom=12&size=1000x500&key=')] bg-cover bg-center opacity-30"></div> -->
                                    <img src="{{ asset('images/demo-Store-Locator.png') }}" class="object-cover">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="/login" class="px-6 py-2.5 bg-slate-900 text-white rounded-lg text-sm font-bold shadow-lg shadow-slate-900/20 hover:-translate-y-0.5 transition-all">Set Up Your Map</a>
                    <a href="#" class="px-6 py-2.5 bg-white text-slate-900 border border-slate-200 rounded-lg text-sm font-bold hover:bg-slate-50 transition-all">Get template</a>
                </div>
            </div>

            <!-- Section: Before You Start -->
            <section class="space-y-6">
                <h2 class="text-2xl font-bold text-slate-900">Before You Start</h2>
                <p class="text-slate-600 leading-relaxed">
                    You'll need a <strong class="text-slate-900 font-bold underline decoration-primary/30 underline-offset-4 pointer-events-none">Storepoint</strong> account. MapMange is a store locator app that works on any website: Shopify, WordPress, Squarespace, Wix, Webflow, custom-built sites, and many more.
                </p>
                <p class="text-slate-500 text-sm">
                    Don't have an account yet? <a href="/register" class="text-primary font-bold hover:underline">Register for free</a> or <a href="/login" class="text-primary font-bold hover:underline">Log in here</a>.
                </p>
            </section>

            <!-- Step 1 -->
            <section class="space-y-6 pt-6 border-t border-slate-100">
                <h2 class="text-2xl font-bold text-slate-900 flex items-center gap-3">Step 1: Add Your Locations <span class="text-pink-500">📍</span></h2>
                <p class="text-slate-600 leading-relaxed">
                    Head to <strong class="text-slate-900 font-bold">Manage Locations</strong> and add your stores, dealers, stockists, or service locations. Pick whichever method works for you:
                </p>
                <ul class="space-y-4 pl-4">
                    <li class="flex items-start gap-3">
                        <span class="text-emerald-500 font-bold">📋</span>
                        <p class="text-slate-600"><strong class="text-slate-900">Spreadsheet upload:</strong> Got a list of locations? Upload from a CSV or Excel file.</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-blue-500 font-bold">✏️</span>
                        <p class="text-slate-600"><strong class="text-slate-900">Add one by one:</strong> Click "Add Location" and fill in the details.</p>
                    </li>
                </ul>
                <div class="bg-emerald-50/50 border border-emerald-100 rounded-xl p-6 flex items-start gap-4">
                    <span class="text-emerald-600 material-symbols-outlined text-[20px] mt-1">lightbulb</span>
                    <div class="space-y-1">
                        <p class="text-emerald-900 font-bold text-sm">Tip</p>
                        <p class="text-emerald-700 text-sm leading-relaxed">Start with just one or two locations to test. You can add the rest later.</p>
                    </div>
                </div>
            </section>

            <!-- Step 2 -->
            <section class="space-y-6 pt-6 border-t border-slate-100">
                <h2 class="text-2xl font-bold text-slate-900 flex items-center gap-3">Step 2: Add It to Your Website <span class="text-blue-500">🌐</span></h2>
                <p class="text-slate-600 leading-relaxed">
                    Before embedding, you'll need a map provider connected. Head to <strong class="text-slate-900 font-bold underline decoration-blue-500/20 underline-offset-4">Map Providers</strong> to set up and link <strong class="text-slate-900">Mapbox</strong> or <strong class="text-slate-900 font-bold">Google Maps</strong>.
                </p>
                <div class="ml-6 space-y-4">
                    <div class="flex items-center gap-3 text-slate-600">
                        <span class="w-5 h-5 flex items-center justify-center text-[10px] font-bold text-slate-400 border border-slate-200 rounded-full">1</span>
                        <p class="text-sm">Go to <strong class="text-slate-900">Embed</strong> in your dashboard</p>
                    </div>
                    <div class="flex items-center gap-3 text-slate-600">
                        <span class="w-5 h-5 flex items-center justify-center text-[10px] font-bold text-slate-400 border border-slate-200 rounded-full">2</span>
                        <p class="text-sm">Copy the embed code</p>
                    </div>
                    <div class="flex items-center gap-3 text-slate-600">
                        <span class="w-5 h-5 flex items-center justify-center text-[10px] font-bold text-slate-400 border border-slate-200 rounded-full">3</span>
                        <p class="text-sm">Paste it into your website</p>
                    </div>
                </div>
                <p class="text-slate-500 italic text-sm">That's it. Your store locator map is now live! ✨</p>
            </section>

            <!-- Step 3 -->
            <section class="space-y-6 pt-6 border-t border-slate-100">
                <h2 class="text-2xl font-bold text-slate-900 flex items-center gap-3">Step 3: Customize <span class="text-orange-500">✨</span></h2>
                <p class="text-slate-600 leading-relaxed">
                    Make the locator yours. From the dashboard settings, you can:
                </p>
                <ul class="space-y-4 pl-4">
                    <li class="flex items-center gap-3">
                        <span class="text-primary material-symbols-outlined text-[18px]">location_on</span>
                        <p class="text-slate-600"><strong class="text-slate-900">Custom markers:</strong> Use your own icons on the map.</p>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-primary material-symbols-outlined text-[18px]">filter_alt</span>
                        <p class="text-slate-600"><strong class="text-slate-900">Filters:</strong> Let customers filter by category, service, or product.</p>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-primary material-symbols-outlined text-[18px]">search</span>
                        <p class="text-slate-600"><strong class="text-slate-900">Search settings:</strong> Configure radius options, distance units, and how search works.</p>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-primary material-symbols-outlined text-[18px]">language</span>
                        <p class="text-slate-600"><strong class="text-slate-900">Languages:</strong> Display your locator in any language.</p>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-primary material-symbols-outlined text-[18px]">devices</span>
                        <p class="text-slate-600"><strong class="text-slate-900">Responsive:</strong> Looks great on desktop and mobile.</p>
                    </li>
                </ul>
                <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-6 flex items-start gap-4">
                    <span class="text-blue-600 material-symbols-outlined text-[20px] mt-1">support_agent</span>
                    <div class="space-y-1">
                        <p class="text-blue-900 font-bold text-sm">Free Design Help</p>
                        <p class="text-blue-700 text-sm leading-relaxed">All plans include <strong class="text-blue-900">complimentary design assistance</strong>. We'll customize your locator to perfectly match your website. Just email us your website URL and we'll take care of it.</p>
                    </div>
                </div>
            </section>

            <!-- Section: You're Live! -->
            <section class="space-y-6 pt-6 border-t border-slate-100">
                <h2 class="text-2xl font-bold text-slate-900 flex items-center gap-3">You're Live! <span class="text-purple-500">🎉</span></h2>
                <div class="bg-slate-100 rounded-xl p-6">
                    <p class="text-slate-700 font-medium leading-relaxed">
                        That's it. Your store locator is live. Visitors can now search for nearby stores, get directions, and see all your location details.
                    </p>
                </div>
                <p class="text-slate-500 leading-relaxed">
                    Any changes you make in your dashboard <strong class="text-slate-900">automatically update</strong> on your website. No code updates needed, ever.
                </p>
            </section>

            <!-- Pre-footer CTA -->
            <div class="mt-32 p-12 bg-slate-50 rounded-3xl flex flex-col md:flex-row items-center justify-between gap-10 border border-slate-100 shadow-sm relative overflow-hidden group">
                 <div class="absolute top-0 left-0 w-2 h-full bg-slate-900"></div>
                 <div class="flex items-center gap-6 z-10">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg group-hover:rotate-12 transition-transform">
                        <span class="material-symbols-outlined text-slate-400">location_on</span>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Ready to get started?</h3>
                        <p class="text-slate-500 text-sm">Create your first store locator now.</p>
                    </div>
                 </div>
                 <a href="/register" class="flex items-center gap-3 px-8 h-14 bg-slate-900 text-white rounded-2xl font-black text-sm shadow-xl shadow-slate-900/20 hover:gap-5 transition-all z-10">
                    Start Now!
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                 </a>
            </div>

        </div>
    </main>
</div>
 @include('partials.footer')
</x-layout>