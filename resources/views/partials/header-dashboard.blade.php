<!-- Top Navigation -->
    <header class="w-full bg-surface dark:bg-[#1a1d2d] border-b border-border sticky top-0 z-50">
        <div class="max-w-[1200px] mx-auto px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="size-8 bg-primary/10 rounded-lg flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-xl">map</span>
                </div>
                <h1 class="text-lg font-bold tracking-tight text-text-main dark:text-white">Unified Studio</h1>
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="size-8 flex items-center justify-center rounded-full text-text-sub hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">notifications</span>
                </button>
                <div class="h-8 w-[1px] bg-border mx-1"></div>
                <div class="relative" id="user-menu-wrapper">
                    <div class="flex items-center gap-3 pl-1 cursor-pointer" onclick="document.getElementById('user-dropdown').classList.toggle('hidden')">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-text-main dark:text-white leading-none">{{ Auth::user()->name ?? 'Sarah Chen' }}</p>
                            <p class="text-xs text-text-sub mt-1">{{ ucfirst(Auth::user()->role->value ?? 'Admin') }}</p>
                        </div>
                        <div class="size-9 rounded-full bg-gray-200 overflow-hidden border border-border shadow-sm">
                            <img alt="User Avatar" class="w-full h-full object-cover" 
                                src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Sarah Chen') }}&background=3b5bdb&color=fff" />
                        </div>
                    </div>
                    <!-- User Dropdown -->
                    <div id="user-dropdown" class="hidden absolute right-0 top-full mt-2 w-48 bg-white dark:bg-slate-800 border border-border rounded-xl shadow-lg z-[200] py-1.5 overflow-hidden" style="animation: fadeInUp 0.15s ease-out">
                        <div class="px-4 py-3 border-b border-border">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ Auth::user()->name ?? 'Sarah Chen' }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ Auth::user()->email ?? 'admin@studio.com' }}</p>
                        </div>
                        <a href="/edit-user" class="w-full text-left px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700 text-sm text-slate-700 dark:text-slate-200 flex items-center gap-2.5 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">person</span> Profile
                        </a>
                        <a href="/setting" class="w-full text-left px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700 text-sm text-slate-700 dark:text-slate-200 flex items-center gap-2.5 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">settings</span> Settings
                        </a>
                        <a href="/plan-history" class="w-full text-left px-4 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-700 text-sm text-slate-700 dark:text-slate-200 flex items-center gap-2.5 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">history</span> History
                        </a>
                        <div class="h-px w-full bg-border my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2.5 hover:bg-red-50 dark:hover:bg-red-900/20 text-sm text-red-600 dark:text-red-400 font-medium flex items-center gap-2.5 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">logout</span> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>
<style>
        /* Custom scrollbar for a cleaner look */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Table row hover effect logic */
        .locator-row .edit-btn {
            opacity: 0;
            transform: translateX(10px);
            transition: all 0.2s ease;
        }
        .locator-row:hover .edit-btn {
            opacity: 1;
            transform: translateX(0);
        }
    </style>