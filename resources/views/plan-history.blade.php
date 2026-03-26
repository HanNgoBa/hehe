<x-layout-dashboard>
    <x-slot:title>Plan History</x-slot:title>
    @include('partials.header-dashboard')
    <div class="flex-1 flex max-w-[1200px] w-full mx-auto overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 border-r border-border bg-white dark:bg-[#1e2330] hidden lg:flex flex-col">
            <div class="p-6">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-4">Navigation</p>
                <nav class="space-y-1">
                    <a href="./dashboard"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">dashboard</span> Dashboard
                    </a>
                    <a href="./edit-user"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">manage_accounts</span> Edit User
                    </a>
                    <a href="./setting"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">settings</span> Settings
                    </a>
                    <a href="./plan-history"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold text-primary bg-primary/5 border-l-2 border-primary">
                        <span class="material-symbols-outlined text-[20px] fill-current">history</span> Plan History
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-slate-50 dark:bg-background-dark p-8 pr-0">
            <div class="max-w-6xl mx-auto">
                <header class="mb-10">
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Plan History</h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-2">Track your subscription changes, upgrades, and renewals over time.</p>
                </header>

                <div class="bg-white dark:bg-[#1e2330] rounded-2xl border border-border shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 dark:bg-slate-800/50 border-b border-border text-xs uppercase tracking-widest text-slate-500 font-bold">
                                    <th class="px-6 py-4">Date</th>
                                    <th class="px-6 py-4">Effective Date</th>
                                    <th class="px-6 py-4">Plan Change</th>
                                    <th class="px-6 py-4">Note</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                @forelse($histories as $history)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors">
                                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                        {{ $history->created_at->format('M d, Y h:i A') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                        @if($history->newPlan)
                                            {{ $history->created_at->format('d/m/Y') }} to {{ $history->created_at->copy()->addDays($history->newPlan->duration_days)->format('d/m/Y') }}
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300 whitespace-nowrap">@if($history->oldPlan)<span class="text-slate-400">{{ $history->oldPlan->name }}</span> -> @endif<span class="font-bold text-slate-900 dark:text-white">{{ $history->newPlan ? $history->newPlan->name : 'N/A' }}</span></td>
                                    <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                        {{ $history->note ?? '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                        <span class="material-symbols-outlined text-4xl mb-3 opacity-50 block">history</span>
                                        No plan history records found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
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
