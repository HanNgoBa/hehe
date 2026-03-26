<x-layout-dashboard>
    <x-slot:title>Setting</x-slot:title>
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
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-bold text-primary bg-primary/5 border-l-2 border-primary">
                        <span class="material-symbols-outlined text-[20px] fill-current">settings</span> Settings
                    </a>
                    <a href="./plan-history"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">history</span> Plan History
                    </a>
                </nav>
            </div>

            <!-- <div class="mt-auto p-6">
                <div class="bg-primary/5 rounded-xl p-4 border border-primary/10">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-primary uppercase">Pro Plan</span>
                        <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Your next billing date is Dec
                        12, 2024.</p>
                </div>
            </div> -->
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-slate-50 dark:bg-background-dark p-8">
            <div class="max-w-6xl mx-auto">
                <header class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white tracking-tight">Flexible Plans for
                        Every Business</h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-2 max-w-2xl mx-auto">Choose the plan that fits your
                        needs and scale your stores with ease. No hidden fees, cancel anytime.</p>
                </header>

                @if (session('success'))
                    <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm flex items-center gap-3">
                        <span class="material-symbols-outlined">check_circle</span>
                        {{ session('success') }}
                    </div>
                @endif
                
                @if (session('info'))
                    <div class="mb-8 p-4 bg-blue-50 border border-blue-200 text-blue-700 rounded-xl text-sm flex items-center gap-3">
                        <span class="material-symbols-outlined">info</span>
                        {{ session('info') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('user.plan.subscribe') }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch pb-12">
                        @foreach($plans as $plan)
                            @php
                                $isCurrentPlan = auth()->user()->plan_id == $plan->id;
                            @endphp

                            <div class="plan-card flex flex-col gap-6 rounded-2xl border p-8 transition-all cursor-pointer relative
                                {{ $isCurrentPlan ? 'border-2 border-primary bg-slate-900 text-white shadow-xl' : 'border-border bg-white dark:bg-slate-900/50 text-slate-600 dark:text-slate-400' }}" 
                                onclick="this.querySelector('input').click()">
                                
                                @if($isCurrentPlan)
                                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-emerald-500 text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full shadow-sm whitespace-nowrap z-20">
                                        Current Plan
                                    </div>
                                @endif

                                <div class="flex flex-col gap-2">
                                    <h3 class="text-xs font-bold uppercase tracking-widest {{ $isCurrentPlan ? 'text-slate-400' : 'text-slate-500' }}">
                                        {{ $plan->name }}
                                    </h3>
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-4xl font-black tracking-tight {{ $isCurrentPlan ? 'text-white' : 'text-slate-900 dark:text-white' }}">
                                            ${{ number_format($plan->price, 2) }}
                                        </span>
                                        <span class="text-sm font-medium {{ $isCurrentPlan ? 'text-slate-400' : 'text-slate-500' }}">/mo</span>
                                    </div>
                                    <p class="text-xs mt-2 {{ $isCurrentPlan ? 'text-slate-300' : 'text-slate-600 dark:text-slate-400' }}">
                                        @if($plan->price == 0)
                                            Simple tools for side projects.
                                        @else
                                            Professional features for growing stores.
                                        @endif
                                    </p>
                                </div>

                                <div class="flex flex-col gap-4 pt-4 border-t {{ $isCurrentPlan ? 'border-slate-800' : 'border-slate-100 dark:border-slate-800' }}">
                                    <div class="flex items-center gap-3 text-xs {{ $isCurrentPlan ? 'text-slate-200' : 'text-slate-700 dark:text-slate-300' }}">
                                        <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
                                        {{ $plan->locator_limit }} stores included
                                    </div>
                                    <div class="flex items-center gap-3 text-xs {{ $isCurrentPlan ? 'text-slate-200' : 'text-slate-700 dark:text-slate-300' }}">
                                        <span class="material-symbols-outlined text-primary text-[18px]">verified_user</span>
                                        Standard analytics
                                    </div>
                                    @if($plan->price > 0)
                                    <div class="flex items-center gap-3 text-xs {{ $isCurrentPlan ? 'text-slate-200' : 'text-slate-700 dark:text-slate-300' }}">
                                        <span class="material-symbols-outlined text-primary text-[18px]">domain_verification</span>
                                        Custom domains
                                    </div>
                                    @endif
                                </div>

                                <div class="mt-auto pt-6 border-t {{ $isCurrentPlan ? 'border-slate-800' : 'border-slate-100 dark:border-slate-800' }} flex items-center">
                                    <label class="flex items-center gap-3 cursor-pointer group w-full">
                                        <input type="radio" name="pricing-plan" value="{{ $plan->id }}" {{ $isCurrentPlan ? 'checked' : '' }}
                                            class="plan-radio size-5 border-slate-300 text-primary focus:ring-primary/20 transition-all cursor-pointer" />
                                        <span class="text-sm font-bold group-hover:text-primary transition-colors {{ $isCurrentPlan ? 'text-slate-100' : 'text-slate-700 dark:text-slate-300' }}">
                                            {{ $isCurrentPlan ? 'Selected' : 'Select Plan' }}
                                        </span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Save Button -->
                    <div class="flex justify-center mt-8 mb-20">
                        <button type="submit"
                            class="bg-primary hover:bg-primary-dark text-white h-11 px-10 rounded-xl font-bold text-sm shadow-lg shadow-primary/10 transition-all active:scale-[0.98] flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">check</span>
                            Update My Plan
                        </button>
                    </div>
                </form>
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

        // Simplified Plan selection visual feedback
        const planRadios = document.querySelectorAll('.plan-radio');
        planRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                document.querySelectorAll('.plan-card').forEach(card => {
                    // Reset to normal state
                    card.className = 'plan-card flex flex-col gap-6 rounded-2xl border p-8 transition-all cursor-pointer relative border-border bg-white dark:bg-slate-900/50 text-slate-600 dark:text-slate-400';
                    
                    // Reset inner colors
                    const h3 = card.querySelector('h3');
                    if (h3) h3.className = 'text-xs font-bold uppercase tracking-widest text-slate-500';
                    
                    const priceSpan = card.querySelector('.text-4xl');
                    if (priceSpan) priceSpan.className = 'text-4xl font-black tracking-tight text-slate-900 dark:text-white';
                    
                    const moSpan = priceSpan.nextElementSibling;
                    if (moSpan) moSpan.className = 'text-sm font-medium text-slate-500';
                    
                    const desc = card.querySelector('p');
                    if (desc) desc.className = 'text-xs mt-2 text-slate-600 dark:text-slate-400';
                    
                    const featuresContainer = card.querySelector('.flex.flex-col.gap-4.pt-4');
                    if (featuresContainer) {
                        featuresContainer.className = 'flex flex-col gap-4 pt-4 border-t border-slate-100 dark:border-slate-800';
                        featuresContainer.querySelectorAll('.flex.items-center').forEach(f => {
                            f.className = 'flex items-center gap-3 text-xs text-slate-700 dark:text-slate-300';
                        });
                    }

                    const footer = card.querySelector('.mt-auto');
                    if (footer) {
                        footer.className = 'mt-auto pt-6 border-t border-slate-100 dark:border-slate-800 flex items-center';
                        const labelSpan = footer.querySelector('label span');
                        if (labelSpan) {
                            labelSpan.className = 'text-sm font-bold group-hover:text-primary transition-colors text-slate-700 dark:text-slate-300';
                            labelSpan.textContent = 'Select Plan';
                        }
                    }
                });

                // Apply active state
                const selectedCard = radio.closest('.plan-card');
                selectedCard.className = 'plan-card flex flex-col gap-6 rounded-2xl border p-8 transition-all cursor-pointer relative border-2 border-primary bg-slate-900 text-white shadow-xl';
                
                const h3 = selectedCard.querySelector('h3');
                if (h3) h3.className = 'text-xs font-bold uppercase tracking-widest text-slate-400';
                
                const priceSpan = selectedCard.querySelector('.text-4xl');
                if (priceSpan) priceSpan.className = 'text-4xl font-black tracking-tight text-white';
                
                const moSpan = priceSpan.nextElementSibling;
                if (moSpan) moSpan.className = 'text-sm font-medium text-slate-400';
                
                const desc = selectedCard.querySelector('p');
                if (desc) desc.className = 'text-xs mt-2 text-slate-300';

                const featuresContainer = selectedCard.querySelector('.flex.flex-col.gap-4.pt-4');
                if (featuresContainer) {
                    featuresContainer.className = 'flex flex-col gap-4 pt-4 border-t border-slate-800';
                    featuresContainer.querySelectorAll('.flex.items-center').forEach(f => {
                        f.className = 'flex items-center gap-3 text-xs text-slate-200';
                    });
                }

                const footer = selectedCard.querySelector('.mt-auto');
                if (footer) {
                    footer.className = 'mt-auto pt-6 border-t border-slate-800 flex items-center';
                    const labelSpan = footer.querySelector('label span');
                    if (labelSpan) {
                        labelSpan.className = 'text-sm font-bold group-hover:text-primary transition-colors text-slate-100';
                        labelSpan.textContent = 'Selected';
                    }
                }
            });
        });
    </script>
</x-layout-dashboard>