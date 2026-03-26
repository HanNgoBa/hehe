<footer class="flex flex-col gap-8 px-5 py-12 mt-10 border-t border-slate-200 dark:border-slate-800 text-center @container">
    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-center gap-3 text-slate-900 dark:text-slate-100">
            <div class="size-5 text-primary">
                <span class="material-symbols-outlined">map</span>
            </div>
            <span class="font-bold">MapMange</span>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-6">
            <a class="text-slate-500 hover:text-primary transition-colors text-sm font-medium" href="/how-work">How it work</a>
            <a class="text-slate-500 hover:text-primary transition-colors text-sm font-medium" href="{{ route('privacy') }}">Privacy Policy</a>
            <a id="contact-us-trigger" class="text-slate-500 hover:text-primary transition-colors text-sm font-medium cursor-pointer">Contact Us</a>
        </div>
    </div>
    <p class="text-slate-500 text-sm font-normal">© 2026 MapMange Inc. All rights reserved.</p>
</footer>

<!-- Contact Support Modal -->
<div id="contact-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" id="contact-modal-backdrop"></div>
    
    <!-- Modal Content -->
    <div class="relative bg-white dark:bg-slate-900 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all border border-slate-200 dark:border-slate-800">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <div class="bg-primary/10 text-primary p-2 rounded-lg">
                        <span class="material-symbols-outlined">support_agent</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Customer Support</h3>
                </div>
                <button id="close-contact-modal" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            <div class="space-y-4">
                <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">
                    Hello - If you need any support or assistance, please contact the Support Team at <strong class="text-slate-900 dark:text-white">PY MEDIA</strong>:
                </p>
                
                <div class="bg-slate-50 dark:bg-slate-800/50 rounded-xl p-4 space-y-3">
                    <a href="tel:+61403566928" class="flex items-center gap-3 text-sm text-slate-700 dark:text-slate-200 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[20px]">call</span>
                        +61 403 566 928
                    </a>
                    <a href="mailto:hello@py-media.com" class="flex items-center gap-3 text-sm text-slate-700 dark:text-slate-200 hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[20px]">mail</span>
                        hello@py-media.com
                    </a>
                </div>
            </div>
            
            <div class="mt-8">
                <button id="close-contact-modal-btn" class="w-full h-11 bg-primary text-white font-bold rounded-xl hover:bg-primary-dark transition-all shadow-lg shadow-primary/20">
                    Got it, thanks!
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const trigger = document.getElementById('contact-us-trigger');
        const modal = document.getElementById('contact-modal');
        const backdrop = document.getElementById('contact-modal-backdrop');
        const closeBtns = [
            document.getElementById('close-contact-modal'),
            document.getElementById('close-contact-modal-btn')
        ];

        const toggleModal = (show) => {
            if (show) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            } else {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }
        };

        trigger?.addEventListener('click', (e) => {
            e.preventDefault();
            toggleModal(true);
        });

        backdrop?.addEventListener('click', () => toggleModal(false));
        
        closeBtns.forEach(btn => {
            btn?.addEventListener('click', () => toggleModal(false));
        });

        // Close on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                toggleModal(false);
            }
        });
    });
</script>
</div>
</div>
</div>
</div>
