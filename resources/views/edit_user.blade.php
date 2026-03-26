<x-layout-dashboard>
    <x-slot:title>Edit user</x-slot:title>
    @include('partials.header-dashboard')

    <div class="flex-1 flex max-w-[1200px] w-full mx-auto overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 border-r border-border bg-white dark:bg-[#1e2330] hidden lg:flex flex-col">
            <div class="p-6">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-4">Navigation</p>
                <nav class="space-y-1">
                    <a href="./dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">dashboard</span> Dashboard
                    </a>
                    <a href="./edit-user" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold text-primary bg-primary/5 border-l-2 border-primary">
                        <span class="material-symbols-outlined text-[20px] fill-current">manage_accounts</span> Edit User
                    </a>
                    <a href="./setting" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">settings</span> Settings
                    </a>
                    <a href="./plan-history" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">history</span> Plan History
                    </a>
                </nav>
            </div>
            
           
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-slate-50 dark:bg-background-dark p-8">
            <div class="max-w-4xl mx-auto">
                <header class="mb-10">
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Edit User</h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-2">Update your password and security settings to keep your professional account protected.</p>
                </header>

                <!-- Security Tip -->
                <div class="bg-blue-600 rounded-2xl p-6 text-white mb-10 flex items-center gap-6 shadow-lg shadow-blue-500/20 relative overflow-hidden">
                    <div class="relative z-10 size-12 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-2xl">lightbulb</span>
                    </div>
                    <div class="relative z-10">
                        <h4 class="font-bold text-lg">Security Tip</h4>
                        <p class="text-blue-50 text-sm mt-1 opacity-90">Use a password at least 12 characters long, combining uppercase, lowercase, numbers, and symbols.</p>
                    </div>
                    <div class="absolute -right-10 -top-10 size-40 bg-white/10 rounded-full blur-3xl"></div>
                </div>

                <div class="grid grid-cols-1 gap-8">
                    <!-- Change Password -->
                    <section class="bg-white dark:bg-[#1e2330] rounded-2xl border border-border shadow-sm overflow-hidden">
                        <div class="px-8 py-6 border-b border-border flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="size-10 bg-slate-100 dark:bg-slate-800 rounded-lg flex items-center justify-center text-slate-600 dark:text-slate-300">
                                    <span class="material-symbols-outlined">lock_reset</span>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Change Password</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">Ensure your account is using a long, random password.</p>
                                </div>
                            </div>
                        </div>

                        @if (session('success'))
                            <div class="mx-8 mt-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm flex items-center gap-3">
                                <span class="material-symbols-outlined">check_circle</span>
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="mx-8 mt-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('user.password.update') }}" method="POST" class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                            @csrf
                            @method('PUT')
                            <div class="space-y-6">
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Current Password</label>
                                    <input type="password" name="current_password" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all placeholder:text-slate-400" placeholder="••••••••" required />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">New Password</label>
                                    <input type="password" name="password" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all placeholder:text-slate-400" placeholder="••••••••" required />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Confirm New Password</label>
                                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border border-border rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all placeholder:text-slate-400" placeholder="••••••••" required />
                                </div>
                                <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-8 py-3.5 rounded-xl font-bold text-sm shadow-lg shadow-primary/20 transition-all hover:-translate-y-0.5 active:translate-y-0 text-center">
                                    Update Password
                                </button>
                            </div>
                            <div class="bg-slate-50 dark:bg-slate-800/50 rounded-2xl p-6 border border-dashed border-border flex flex-col justify-center items-center text-center">
                                <div class="size-16 bg-white dark:bg-slate-800 rounded-full flex items-center justify-center shadow-md mb-4">
                                    <span class="material-symbols-outlined text-4xl text-primary">key</span>
                                </div>
                                <h4 class="font-bold text-slate-900 dark:text-white">Password Requirements</h4>
                                <ul class="text-xs text-slate-500 dark:text-slate-400 mt-3 space-y-2">
                                    <li>At least 6 characters long</li>
                                    <li>At least one uppercase character</li>
                                    <li>At least one number or symbol</li>
                                    <li>Avoid common words or patterns</li>
                                </ul>
                            </div>
                        </form>
                    </section>

                    <!--  -->
                </div>
            </div>
        </main>
    </div>

    <script>
        // Dropdown toggle logic
        document.addEventListener('click', (e) => {
            const userMenuBtn = document.getElementById('user-menu-wrapper');
            const dropdown = document.getElementById('user-dropdown');
            if (userMenuBtn && !userMenuBtn.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

</x-layout-dashboard>