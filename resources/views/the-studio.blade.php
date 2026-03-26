<x-layout-dashboard>
    <x-slot:title>Edit Dot Map</x-slot:title>
<!-- LEFT SIDEBAR: Controls -->
    <div id="app-wrapper" class="flex w-full h-full">
    <!-- LEFT SIDEBAR: Controls -->
    <aside
        class="w-[35%] min-w-[320px] max-w-[480px] h-full flex flex-col bg-surface-light border-r border-slate-200 z-20 shadow-xl relative">
        <!-- Sidebar Header -->
        <header class="px-6 py-5 border-b border-slate-100 flex-shrink-0">
            <div
                class="flex items-center gap-2 mb-4 text-slate-500 hover:text-primary transition-colors cursor-pointer group">
                <span
                    class="material-symbols-outlined text-[18px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
                <span class="text-sm font-medium">Back to Dashboard</span>
            </div>
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">San Francisco Retail Map</h1>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span class="text-xs text-slate-500 font-medium">Live • Last edited 2m ago</span>
                    </div>
                </div>
                <button class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-lg transition-colors">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
            </div>
        </header>
        <!-- Sidebar Content (Scrollable) -->
        <div class="flex-1 overflow-y-auto custom-scrollbar p-6">
            <!-- Tab Switcher -->
            <div class="bg-slate-100 p-1 rounded-xl flex mb-8 tab-switcher">
                <button data-target="tab-content"
                    class="tab-btn active flex-1 py-2 px-3 text-sm font-medium text-white bg-primary shadow-sm rounded-lg transition-colors">Content</button>
                <button data-target="tab-design"
                    class="tab-btn flex-1 py-2 px-3 text-sm font-medium text-slate-600 rounded-lg hover:text-slate-900 transition-colors">Design</button>
                <button data-target="tab-settings"
                    class="tab-btn flex-1 py-2 px-3 text-sm font-medium text-slate-600 rounded-lg hover:text-slate-900 transition-colors">Settings</button>
            </div>

            <!-- Tab Content Area -->
            <div class="tab-content-area">
                
                <!-- CONTENT TAB -->
                <div id="tab-content" class="tab-pane block space-y-5">
                    <!-- Store Name -->
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700">Name</label>
                        <input type="text" value="San Francisco Flagship" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" placeholder="e.g. Downtown Branch" />
                    </div>
                    
                    <!-- Coordinates -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-slate-700 block">Latitude</label>
                                <input type="number" step="any" value="37.7749"
                                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" />
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-slate-700 block">Longitude</label>
                                <input type="number" step="any" value="-122.4194"
                                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" />
                            </div>
                        </div>

                        <!-- Street Address -->
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-slate-700">Street</label>
                            <input type="text" value="123 Market St, San Francisco, CA 94103"
                                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                                placeholder="e.g. 123 Main St, City, State" />
                        </div>

                        <!-- Status: Open / Closed -->
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-slate-700">Status</label>
                            <div class="flex items-center gap-3">
                                <button id="status-open-btn"
                                    class="status-toggle-btn flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-emerald-500 bg-emerald-50 text-emerald-700 transition-all">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Open
                                </button>
                                <button id="status-closed-btn"
                                    class="status-toggle-btn flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-slate-200 bg-slate-50 text-slate-400 transition-all">
                                    <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                                    Closed
                                </button>
                            </div>
                        </div>

                        <!-- Add Location Button -->
                        <div class="pt-2">
                            <button id="add-location-btn"
                                class="w-full flex items-center justify-center gap-2 bg-primary hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg shadow-md shadow-primary/20 active:scale-[0.98] transition-all duration-150">
                                <span class="material-symbols-outlined text-[20px]">add_circle</span>
                                <span>Add Location</span>
                            </button>
                        </div>
                </div>

                <!-- DESIGN TAB -->
                <div id="tab-design" class="tab-pane hidden">
                    <!-- Accordion Group 1: Map Style -->
                    <div class="mb-6 border border-slate-200 rounded-xl overflow-hidden bg-white">
                        <button
                            class="w-full flex items-center justify-between p-4 bg-slate-50/50 hover:bg-slate-50 transition-colors border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-100 text-primary p-1.5 rounded-lg">
                                    <span class="material-symbols-outlined text-[20px]">map</span>
                                </div>
                                <span class="font-semibold text-slate-900">Map Style</span>
                            </div>
                            <span class="material-symbols-outlined text-slate-400">expand_less</span>
                        </button>
                        <div class="p-5 space-y-6">
                            <!-- Theme Color -->
                            <div class="space-y-3">
                                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Theme Color</label>
                                <div class="flex gap-3">
                                    <div class="relative group cursor-pointer">
                                        <input class="opacity-0 absolute inset-0 w-full h-full cursor-pointer" type="color"
                                            value="#3659e2" />
                                        <div
                                            class="w-11 h-11 rounded-full bg-primary shadow-sm ring-2 ring-offset-2 ring-slate-100 group-hover:scale-105 transition-transform">
                                        </div>
                                    </div>
                                    <div class="flex-1 relative">
                                        <span
                                            class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-mono text-sm">#</span>
                                        <input
                                            class="w-full pl-7 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all uppercase"
                                            type="text" value="3659E2" />
                                    </div>
                                </div>
                            </div>
                            <!-- Map Theme -->
                            <div class="space-y-3">
                                <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Base Map
                                    Theme</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <div
                                        class="border-2 border-primary bg-primary/5 rounded-xl p-3 cursor-pointer relative overflow-hidden">
                                        <div class="absolute top-2 right-2 text-primary">
                                            <span class="material-symbols-outlined text-[18px] font-bold">check_circle</span>
                                        </div>
                                        <div class="h-12 w-full bg-slate-200 rounded-md mb-2 opacity-50"></div>
                                        <span class="text-sm font-medium text-primary block text-center">Standard</span>
                                    </div>
                                    <div
                                        class="border border-slate-200 hover:border-slate-300 rounded-xl p-3 cursor-pointer group">
                                        <div
                                            class="h-12 w-full bg-slate-800 rounded-md mb-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                        </div>
                                        <span class="text-sm font-medium text-slate-600 block text-center">Dark Mode</span>
                                    </div>
                                    <div
                                        class="border border-slate-200 hover:border-slate-300 rounded-xl p-3 cursor-pointer group">
                                        <div
                                            class="h-12 w-full bg-amber-50 rounded-md mb-2 border border-amber-100 group-hover:border-amber-200 transition-colors">
                                        </div>
                                        <span class="text-sm font-medium text-slate-600 block text-center">Retro</span>
                                    </div>
                                    <div
                                        class="border border-slate-200 hover:border-slate-300 rounded-xl p-3 cursor-pointer group">
                                        <div
                                            class="h-12 w-full bg-slate-100 rounded-md mb-2 border border-slate-200 group-hover:border-slate-300 transition-colors">
                                        </div>
                                        <span class="text-sm font-medium text-slate-600 block text-center">Silver</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Zoom Level -->
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <label class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Default
                                        Zoom</label>
                                    <span class="text-xs font-mono bg-slate-100 px-2 py-0.5 rounded text-slate-600">12x</span>
                                </div>
                                <div class="px-1">
                                    <input class="w-full" max="20" min="1" type="range" value="12" />
                                    <div class="flex justify-between text-[10px] text-slate-400 mt-2 font-medium uppercase">
                                        <span>City</span>
                                        <span>Street</span>
                                        <span>Building</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Accordion Group 2: Pin Configuration -->
                    <div class="mb-6 border border-slate-200 rounded-xl overflow-hidden bg-white">
                        <button
                            class="w-full flex items-center justify-between p-4 bg-white hover:bg-slate-50 transition-colors border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="bg-indigo-100 text-indigo-600 p-1.5 rounded-lg">
                                    <span class="material-symbols-outlined text-[20px]">location_on</span>
                                </div>
                                <span class="font-semibold text-slate-900">Pin Configuration</span>
                            </div>
                            <span class="material-symbols-outlined text-slate-400">expand_more</span>
                        </button>
                    </div>
                    <!-- Accordion Group 3: Layout Settings -->
                    <div class="mb-6 border border-slate-200 rounded-xl overflow-hidden bg-white">
                        <button
                            class="w-full flex items-center justify-between p-4 bg-white hover:bg-slate-50 transition-colors border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="bg-emerald-100 text-emerald-600 p-1.5 rounded-lg">
                                    <span class="material-symbols-outlined text-[20px]">grid_view</span>
                                </div>
                                <span class="font-semibold text-slate-900">List Layout</span>
                            </div>
                            <span class="material-symbols-outlined text-slate-400">expand_more</span>
                        </button>
                    </div>
                </div>

                <!-- SETTINGS TAB -->
                <div id="tab-settings" class="tab-pane hidden">
                    <div class="p-8 mt-6 text-center border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                        <span class="material-symbols-outlined text-slate-300 text-4xl mb-2">settings</span>
                        <h3 class="text-slate-600 font-medium">Advanced Settings</h3>
                        <p class="text-slate-400 text-sm mt-1">Configuration options coming soon.</p>
                    </div>
                </div>

            </div>
        </div>
        <!-- Sidebar Footer -->
        <div class="p-6 border-t border-slate-200 bg-slate-50/50">
            <button
                class="w-full bg-slate-900 hover:bg-slate-800 text-white font-medium py-3 px-4 rounded-xl shadow-lg shadow-slate-900/10 flex items-center justify-center gap-2 transition-all active:scale-[0.98]">
                <span class="material-symbols-outlined text-[20px]">save</span>
                <span>Save Changes</span>
            </button>
        </div>
    </aside>
    <!-- RIGHT PANEL: The Stage -->
    <main class="flex-1 h-full bg-checkerboard relative flex flex-col items-center justify-center p-8 overflow-hidden">
        <!-- Floating Device Toggle -->
        <div
            class="absolute top-6 right-8 bg-white/80 backdrop-blur-md border border-white/40 shadow-[0_8px_16px_-6px_rgba(0,0,0,0.1)] rounded-full p-1.5 flex gap-1 z-30">
            <button class="p-2 rounded-full bg-white shadow-sm text-primary transition-all">
                <span class="material-symbols-outlined text-[20px]">desktop_mac</span>
            </button>
            <button class="p-2 rounded-full text-slate-400 hover:text-slate-600 hover:bg-white/50 transition-all">
                <span class="material-symbols-outlined text-[20px]">smartphone</span>
            </button>
        </div>
        <!-- The Widget Preview Container -->
        <div
            class="relative w-full max-w-[900px] h-[85vh] bg-white rounded-2xl shadow-2xl shadow-slate-400/20 overflow-hidden flex flex-col border border-slate-200/60 transition-all duration-300 ease-in-out">
            <!-- Fake Browser Header (for visual context) -->
            <div class="h-10 bg-slate-50 border-b border-slate-200 flex items-center px-4 gap-2 flex-shrink-0">
                <div class="flex gap-1.5">
                    <div class="w-3 h-3 rounded-full bg-red-400/80"></div>
                    <div class="w-3 h-3 rounded-full bg-amber-400/80"></div>
                    <div class="w-3 h-3 rounded-full bg-emerald-400/80"></div>
                </div>
                <div class="flex-1 flex justify-center">
                    <div
                        class="bg-white border border-slate-200 rounded px-3 py-0.5 text-[10px] text-slate-400 font-mono w-48 text-center truncate">
                        preview.unifiedstudio.com
                    </div>
                </div>
            </div>
            <!-- Widget Content -->
            <div class="flex flex-1 overflow-hidden">
                <!-- Widget Sidebar (List View) -->
                <div class="w-[340px] flex-shrink-0 border-r border-slate-200 flex flex-col bg-white">
                    <div class="p-5 border-b border-slate-100 shadow-sm z-10">
                        <h2 class="text-lg font-bold text-slate-900 mb-3">Find a Store</h2>
                        <div class="relative">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                            <input
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                                placeholder="Enter zip, city or state..." type="text" />
                        </div>
                    </div>
                    <div class="flex-1 overflow-y-auto p-2 space-y-2 custom-scrollbar bg-slate-50/50">
                        <!-- Store Card 1 -->
                        <div
                            class="p-4 bg-white border border-primary/20 ring-1 ring-primary/5 rounded-xl shadow-sm cursor-pointer hover:shadow-md transition-all">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-bold text-slate-900">Downtown Market</h3>
                                <span
                                    class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">Open</span>
                            </div>
                            <p class="text-sm text-slate-500 mb-3">123 Market St, San Francisco, CA</p>
                            <div class="flex gap-2">
                                <button
                                    class="flex-1 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium rounded-md transition-colors">Directions</button>
                                <button
                                    class="flex-1 py-1.5 border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-md transition-colors">Details</button>
                            </div>
                        </div>
                        <!-- Store Card 2 -->
                        <div
                            class="p-4 bg-white border border-transparent hover:border-slate-200 rounded-xl cursor-pointer hover:shadow-sm transition-all group">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-bold text-slate-900 group-hover:text-primary transition-colors">Westside
                                    Branch</h3>
                                <span
                                    class="bg-slate-100 text-slate-500 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">Closed</span>
                            </div>
                            <p class="text-sm text-slate-500 mb-3">4500 Geary Blvd, San Francisco, CA</p>
                            <div class="flex gap-2 opacity-50 group-hover:opacity-100 transition-opacity">
                                <button
                                    class="flex-1 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium rounded-md transition-colors">Directions</button>
                                <button
                                    class="flex-1 py-1.5 border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-md transition-colors">Details</button>
                            </div>
                        </div>
                        <!-- Store Card 3 -->
                        <div
                            class="p-4 bg-white border border-transparent hover:border-slate-200 rounded-xl cursor-pointer hover:shadow-sm transition-all group">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-bold text-slate-900 group-hover:text-primary transition-colors">Mission
                                    District Hub</h3>
                                <span
                                    class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">Open</span>
                            </div>
                            <p class="text-sm text-slate-500 mb-3">2800 Mission St, San Francisco, CA</p>
                            <div class="flex gap-2 opacity-50 group-hover:opacity-100 transition-opacity">
                                <button
                                    class="flex-1 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium rounded-md transition-colors">Directions</button>
                                <button
                                    class="flex-1 py-1.5 border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-md transition-colors">Details</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Widget Map Area -->
                <div class="flex-1 relative bg-[#e5e7eb] overflow-hidden map-bg group/map">
                    <!-- Fake Map Controls -->
                    <div class="absolute top-4 right-4 flex flex-col gap-2 z-10">
                        <button
                            class="w-8 h-8 bg-white rounded shadow-sm flex items-center justify-center text-slate-600 hover:text-slate-900">
                            <span class="material-symbols-outlined text-[18px]">add</span>
                        </button>
                        <button
                            class="w-8 h-8 bg-white rounded shadow-sm flex items-center justify-center text-slate-600 hover:text-slate-900">
                            <span class="material-symbols-outlined text-[18px]">remove</span>
                        </button>
                    </div>
                    <!-- Map Pins -->
                    <!-- Pin 1 (Active) -->
                    <div
                        class="absolute top-[40%] left-[35%] -translate-x-1/2 -translate-y-full flex flex-col items-center cursor-pointer z-20 group/pin transition-transform hover:-translate-y-[105%]">
                        <div
                            class="bg-white px-3 py-1.5 rounded-lg shadow-lg mb-2 opacity-100 transition-opacity whitespace-nowrap">
                            <span class="text-xs font-bold text-slate-800">Downtown Market</span>
                        </div>
                        <div class="relative">
                            <span
                                class="material-symbols-outlined text-[48px] text-primary drop-shadow-md">location_on</span>
                            <div
                                class="w-3 h-1.5 bg-black/20 rounded-[50%] absolute bottom-[6px] left-1/2 -translate-x-1/2 blur-[1px]">
                            </div>
                        </div>
                    </div>
                    <!-- Pin 2 -->
                    <div
                        class="absolute top-[25%] left-[60%] -translate-x-1/2 -translate-y-full flex flex-col items-center cursor-pointer z-10 group/pin transition-transform hover:-translate-y-[105%]">
                        <div
                            class="bg-white px-3 py-1.5 rounded-lg shadow-lg mb-2 opacity-0 group-hover/pin:opacity-100 transition-opacity whitespace-nowrap">
                            <span class="text-xs font-bold text-slate-800">Westside Branch</span>
                        </div>
                        <div class="relative">
                            <span
                                class="material-symbols-outlined text-[48px] text-primary/80 drop-shadow-md hover:text-primary transition-colors">location_on</span>
                            <div
                                class="w-3 h-1.5 bg-black/20 rounded-[50%] absolute bottom-[6px] left-1/2 -translate-x-1/2 blur-[1px]">
                            </div>
                        </div>
                    </div>
                    <!-- Pin 3 -->
                    <div
                        class="absolute top-[65%] left-[50%] -translate-x-1/2 -translate-y-full flex flex-col items-center cursor-pointer z-10 group/pin transition-transform hover:-translate-y-[105%]">
                        <div
                            class="bg-white px-3 py-1.5 rounded-lg shadow-lg mb-2 opacity-0 group-hover/pin:opacity-100 transition-opacity whitespace-nowrap">
                            <span class="text-xs font-bold text-slate-800">Mission District Hub</span>
                        </div>
                        <div class="relative">
                            <span
                                class="material-symbols-outlined text-[48px] text-primary/80 drop-shadow-md hover:text-primary transition-colors">location_on</span>
                            <div
                                class="w-3 h-1.5 bg-black/20 rounded-[50%] absolute bottom-[6px] left-1/2 -translate-x-1/2 blur-[1px]">
                            </div>
                        </div>
                    </div>
                    <!-- Attribution -->
                    <div
                        class="absolute bottom-1 right-1 px-1 bg-white/60 text-[10px] text-slate-500 rounded font-sans pointer-events-none">
                        © OpenStreetMap contributors
                    </div>
                </div>
            </div>
        </div>
        <!-- Helper Text -->
        <div class="absolute bottom-6 text-slate-400 text-xs font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px]">info</span>
            Changes are saved automatically to draft
        </div>
    </main>
    </div>

</x-layout-dashboard>