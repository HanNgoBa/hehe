<x-layout-dashboard>
    <x-slot:title>Dashboard Home</x-slot:title>
    @include('partials.header-dashboard')
    <!-- Main Content -->
    <main class="flex-1 w-full max-w-[1200px] mx-auto px-6 py-10">
        <!-- Welcome Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-text-main dark:text-white">Dashboard</h2>
            <p class="text-text-sub mt-1">Here's what's happening with your store locators.</p>
        </div>
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Stat Card 1 -->
            <div
                class="bg-surface dark:bg-[#1e2330] rounded-xl p-6 border border-border shadow-subtle flex flex-col justify-between h-36 relative overflow-hidden group">
                <div class="flex justify-between items-start z-10">
                    <div>
                        <p class="text-sm font-medium text-text-sub uppercase tracking-wider">Total Views</p>
                        <h3 class="text-3xl font-bold text-text-main dark:text-white mt-2">{{ number_format(auth()->user()->total_views ?? 0) }}</h3>
                    </div>
                    <!-- <span
                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                        <span class="material-symbols-outlined text-[14px] mr-0.5">trending_up</span>
                        12%
                    </span> -->
                </div>
                <!-- Sparkline SVG -->
                <div class="absolute bottom-0 left-0 right-0 h-16 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-full h-full text-primary fill-current" preserveaspectratio="none"
                        viewbox="0 0 100 25">
                        <path
                            d="M0 25 L0 15 L10 12 L20 18 L30 10 L40 14 L50 5 L60 8 L70 2 L80 10 L90 5 L100 0 L100 25 Z">
                        </path>
                    </svg>
                </div>
            </div>
            <!-- Stat Card 2 -->
            <div
                class="bg-surface dark:bg-[#1e2330] rounded-xl p-6 border border-border shadow-subtle flex flex-col justify-between h-36 relative overflow-hidden group">
                <div class="flex justify-between items-start z-10">
                    <div>
                        <p class="text-sm font-medium text-text-sub uppercase tracking-wider">Active Locations</p>
                        <h3 class="text-3xl font-bold text-text-main dark:text-white mt-2">{{ $activeStores ?? 0 }}</h3>
                    </div>
                    <!-- <span
                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                        <span class="material-symbols-outlined text-[14px] mr-0.5">trending_up</span>
                        5%
                    </span> -->
                </div>
                <!-- Sparkline SVG -->
                <div class="absolute bottom-0 left-0 right-0 h-16 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-full h-full text-primary fill-current" preserveaspectratio="none"
                        viewbox="0 0 100 25">
                        <path d="M0 25 L0 20 L15 18 L30 15 L45 22 L60 10 L75 12 L90 5 L100 2 L100 25 Z"></path>
                    </svg>
                </div>
            </div>
            <!-- Stat Card 3 -->
            <div
                class="bg-surface dark:bg-[#1e2330] rounded-xl p-6 border border-border shadow-subtle flex flex-col justify-between h-36 relative overflow-hidden group">
                <div class="flex justify-between items-start z-10">
                    <div>
                        <p class="text-sm font-medium text-text-sub uppercase tracking-wider">All Locations</p>
                        <h3 class="text-3xl font-bold text-text-main dark:text-white mt-2">{{ $totalStores ?? 0 }}</h3>
                    </div>
                    <!-- <span
                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                        <span class="material-symbols-outlined text-[14px] mr-0.5">remove</span>
                        0%
                    </span> -->
                </div>
                <!-- Sparkline SVG -->
                <div class="absolute bottom-0 left-0 right-0 h-16 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-full h-full text-slate-500 fill-current" preserveaspectratio="none"
                        viewbox="0 0 100 25">
                        <path d="M0 25 L0 10 L100 10 L100 25 Z"></path>
                    </svg>
                </div>
            </div>
        </div>
        <!-- Locators Section -->
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-text-main dark:text-white">Locators</h3>
            <div class="flex items-center gap-3">
                <button onclick="document.getElementById('import-modal').classList.remove('hidden')"
                    class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-border px-5 py-2.5 rounded-lg font-medium text-sm flex items-center gap-2 shadow-sm transition-all active:scale-95">
                    <span class="material-symbols-outlined text-[18px]">upload</span>
                    Import
                </button>
                <button onclick="document.getElementById('map-settings-modal').classList.remove('hidden')"
                    class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-border px-5 py-2.5 rounded-lg font-medium text-sm flex items-center gap-2 shadow-sm transition-all active:scale-95">
                    <span class="material-symbols-outlined text-[18px]">settings</span>
                    Setting map
                </button>
                <button onclick="document.getElementById('deploy-modal').classList.remove('hidden')"
                    class="bg-white hover:bg-slate-50 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-border px-5 py-2.5 rounded-lg font-medium text-sm flex items-center gap-2 shadow-sm transition-all active:scale-95">
                    <span class="material-symbols-outlined text-[18px]">rocket_launch</span>
                    Deploy
                </button>
                <button onclick="openCreateLocation()"
                    class="bg-primary hover:bg-primary-dark text-white px-5 py-2.5 rounded-lg font-medium text-sm flex items-center gap-2 shadow-sm transition-all active:scale-95">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    Create New Locator
                </button>
            </div>
        </div>
        <div class="bg-surface dark:bg-[#1e2330] rounded-xl border border-border shadow-card overflow-hidden">

            <!-- Table Header -->
            <div class="overflow-hidden bg-gray-50/50 dark:bg-[#252a3a] border-b border-border pr-[6px]">
                <table class="w-full text-left">
                    <thead class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-3 w-[25%]" scope="col">Store Name</th>
                            <th class="px-4 py-3 w-[30%]" scope="col">Address</th>
                            <th class="px-4 py-3 w-[15%]" scope="col">Coordinates</th>
                            <th class="px-4 py-3 w-[15%]" scope="col">Status</th>
                            <th class="px-4 py-3 w-[15%] text-right" scope="col">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <!-- Table Body -->
            <div class="overflow-y-auto custom-scrollbar max-h-[400px] bg-white dark:bg-slate-800">
                <table class="w-full text-left border-collapse">
                    <tbody class="divide-y divide-border text-sm">
                        @forelse ($stores as $store)
                            <tr class="group hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors"
                                data-id="{{ $store->id }}"
                                data-lat="{{ $store->latitude }}"
                                data-lon="{{ $store->longitude }}"
                                data-address="{{ $store->address }}"
                                data-city="{{ $store->city }}"
                                data-status="{{ $store->is_active ? 'open' : 'closed' }}"
                                data-name="{{ $store->name }}"
                                data-phone="{{ $store->phone ?? '' }}"
                                data-country="{{ $store->country ?? '' }}"
                                 data-hours="{{ $store->open_hours ?? '' }}"
                                 data-weblink="{{ $store->weblink ?? '' }}"
                                 data-booking="{{ $store->booking_url ?? '' }}"
                                 data-details="{{ $store->page_details ?? '' }}"
                                 data-gmail="{{ $store->gmail ?? '' }}"
                                 data-state="{{ $store->state ?? '' }}"
                                 data-zip="{{ $store->zip_code ?? '' }}"
                                 data-image="{{ $store->img_local ? $store->img_local : '' }}"
                                 data-icon="{{ $store->icon_local ? $store->icon_local : '' }}">
                                <td class="px-6 py-4 w-[25%]">
                                    <div class="flex items-center gap-3">
                                        @if($store->icon_local)
                                            <img src="{{ $store->icon_local }}" alt="Icon" class="size-8 rounded shadow-sm object-cover bg-slate-100" />
                                        @else
                                            <div class="size-8 rounded bg-slate-100 dark:bg-slate-800 flex flex-shrink-0 items-center justify-center">
                                                <span class="material-symbols-outlined text-slate-400 text-[18px]">storefront</span>
                                            </div>
                                        @endif
                                        <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $store->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 w-[30%]">
                                    <span class="text-slate-600 dark:text-slate-300">
                                        {{ $store->address }}{{ $store->city ? ', ' . $store->city : '' }}{{ $store->country ? ', ' . $store->country : '' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 w-[15%]">
                                    @if($store->latitude && $store->longitude)
                                        <div class="flex items-center gap-2 font-mono text-xs text-slate-500 bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded w-fit">
                                            <span>{{ number_format((float)$store->latitude, 4) }}</span>
                                            <span class="text-slate-300">|</span>
                                            <span>{{ number_format((float)$store->longitude, 4) }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-red-500 font-medium italic">Missing coordinates</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 w-[15%]">
                                    @if($store->is_active)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Open
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 dark:bg-red-900/30 dark:text-red-400 border border-red-100 dark:border-red-800">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Closed
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 w-[15%] text-right">
                                    <button class="action-menu-btn text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors">
                                        <span class="material-symbols-outlined text-[20px]">more_horiz</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400">
                                    No locations found. Click "Add New" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Floating Pagination -->
            <div
                class="px-6 py-4 border-t border-border bg-gray-50/50 dark:bg-[#252a3a] flex items-center justify-between">
                <p class="text-xs text-text-sub">
                    Showing {{ $stores->count() }} of {{ $stores->total() }} locations
                </p>
                <div class="flex items-center gap-2">
                    @if ($stores->onFirstPage())
                        <button class="p-1 rounded text-text-sub opacity-50 cursor-not-allowed" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                        </button>
                    @else
                        <a href="{{ $stores->previousPageUrl() }}" class="p-1 rounded text-text-sub hover:text-primary transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                        </a>
                    @endif

                    @if ($stores->hasMorePages())
                        <a href="{{ $stores->nextPageUrl() }}" class="p-1 rounded text-text-sub hover:text-primary transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    @else
                        <button class="p-1 rounded text-text-sub opacity-50 cursor-not-allowed" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </main>


    <script>
        function openCreateLocation() {
            document.getElementById('edit-loc-id').value = '';
            document.getElementById('edit-loc-name').value = '';
            document.getElementById('edit-loc-lat').value = '';
            document.getElementById('edit-loc-lon').value = '';
            document.getElementById('edit-loc-street').value = '';
            document.getElementById('edit-loc-city').value = '';
            document.getElementById('edit-loc-hours').value = '';
            document.getElementById('edit-loc-phone').value = '';
            document.getElementById('edit-loc-link').value = '';
            document.getElementById('edit-loc-booking').value = '';
            document.getElementById('edit-loc-details').value = '';
            document.getElementById('edit-loc-gmail').value = '';
            document.getElementById('edit-loc-state').value = '';
            document.getElementById('edit-loc-zip').value = '';
            document.getElementById('img_local_removed').value = '0';
            document.getElementById('icon_local_removed').value = '0';
            if (window.clearImage) {
                clearImage('edit-loc-image', 'edit-loc-image-preview', 'edit-loc-image-remove', 'image', true);
                clearImage('edit-loc-icon', 'edit-loc-icon-preview', 'edit-loc-icon-remove', 'category', true);
            }
            // Reset status to Open
            const openBtn = document.getElementById('edit-status-open');
            const closedBtn = document.getElementById('edit-status-closed');
            openBtn.className = 'flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-emerald-500 bg-emerald-50 text-emerald-700 transition-all';
            openBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-emerald-500';
            closedBtn.className = 'flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-slate-200 bg-slate-50 text-slate-400 transition-all';
            closedBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-slate-300';
            // Clear editing ref
            document.getElementById('edit-location-modal')._editingTr = null;
            // Change modal title
            document.querySelector('#edit-location-modal h2').textContent = 'Add New Location';
            // Show
            document.getElementById('edit-location-modal').classList.remove('hidden');
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Three-dots Dropdown
            let currentDropdown = null;

            document.addEventListener('click', (e) => {
                const menuBtn = e.target.closest('.action-menu-btn');

                if (!menuBtn && currentDropdown && !e.target.closest('.action-dropdown')) {
                    currentDropdown.remove();
                    currentDropdown = null;
                    return;
                }

                if (menuBtn) {
                    e.stopPropagation();

                    if (currentDropdown && currentDropdown.dataset.target === menuBtn.dataset.id) {
                        currentDropdown.remove();
                        currentDropdown = null;
                        return;
                    }

                    if (currentDropdown) currentDropdown.remove();

                    if (!menuBtn.dataset.id) menuBtn.dataset.id = Math.random().toString(36).substr(2, 9);

                    const rect = menuBtn.getBoundingClientRect();
                    const dropdown = document.createElement('div');
                    dropdown.className = 'action-dropdown fixed bg-white border border-border rounded-lg shadow-lg z-[200] w-36 py-1 overflow-hidden';
                    dropdown.dataset.target = menuBtn.dataset.id;

                    dropdown.style.top = `${rect.bottom + 4}px`;
                    dropdown.style.right = `${window.innerWidth - rect.right}px`;

                    dropdown.innerHTML = `
                    <button class="w-full text-left px-4 py-2 hover:bg-slate-50 text-sm font-medium text-slate-700 flex items-center gap-2 dropdown-edit-btn">
                        <span class="material-symbols-outlined text-[18px]">edit</span> Edit
                    </button>
                    <div class="h-px w-full bg-border my-1"></div>
                    <button class="w-full text-left px-4 py-2 hover:bg-red-50 text-sm font-medium text-red-600 flex items-center gap-2 dropdown-delete-btn">
                        <span class="material-symbols-outlined text-[18px]">delete</span> Delete
                    </button>
                `;

                    document.body.appendChild(dropdown);
                    currentDropdown = dropdown;

                    dropdown.querySelector('.dropdown-edit-btn').addEventListener('click', () => {
                        const tr = menuBtn.closest('tr');
                        // Extract data from the row dataset
                        const id = tr.dataset.id || '';
                        const name = tr.dataset.name || '';
                        const lat = tr.dataset.lat || '';
                        const lon = tr.dataset.lon || '';
                        const address = tr.dataset.address || '';
                        const city = tr.dataset.city || '';
                        const country = tr.dataset.country || '';
                         const phone = tr.dataset.phone || '';
                         const hours = tr.dataset.hours || '';
                         const weblink = tr.dataset.weblink || '';
                         const booking = tr.dataset.booking || '';
                         const details = tr.dataset.details || '';
                         const gmail = tr.dataset.gmail || '';
                         const state = tr.dataset.state || '';
                         const zip = tr.dataset.zip || '';
                         const image = tr.dataset.image || '';
                        const icon = tr.dataset.icon || '';
                        const isOpen = tr.dataset.status === 'open';

                        // Populate modal
                        document.getElementById('edit-loc-id').value = id;
                        document.getElementById('edit-loc-name').value = name;
                        document.getElementById('edit-loc-lat').value = lat;
                        document.getElementById('edit-loc-lon').value = lon;
                        document.getElementById('edit-loc-street').value = address;
                        document.getElementById('edit-loc-city').value = city;
                        if (country) document.getElementById('edit-loc-country').value = country;
                        document.getElementById('edit-loc-hours').value = hours;
                        document.getElementById('edit-loc-phone').value = phone;
                        document.getElementById('edit-loc-link').value = weblink;
                        document.getElementById('edit-loc-booking').value = booking;
                        document.getElementById('edit-loc-details').value = details;
                        document.getElementById('edit-loc-gmail').value = gmail;
                        document.getElementById('edit-loc-state').value = state;
                        document.getElementById('edit-loc-zip').value = zip;
                        
                        document.getElementById('img_local_removed').value = '0';
                        document.getElementById('icon_local_removed').value = '0';

                        // Load images if they exist
                        if (image && window.previewImage) {
                            document.getElementById('edit-loc-image-preview').innerHTML = `<img src="${image}" class="w-full h-full object-cover" />`;
                            document.getElementById('edit-loc-image-remove').classList.remove('hidden');
                        } else if (window.clearImage) {
                            clearImage('edit-loc-image', 'edit-loc-image-preview', 'edit-loc-image-remove', 'image', true);
                        }

                        if (icon && window.previewImage) {
                            document.getElementById('edit-loc-icon-preview').innerHTML = `<img src="${icon}" class="w-full h-full object-cover" />`;
                            document.getElementById('edit-loc-icon-remove').classList.remove('hidden');
                        } else if (window.clearImage) {
                            clearImage('edit-loc-icon', 'edit-loc-icon-preview', 'edit-loc-icon-remove', 'category', true);
                        }

                        // Set status toggle
                        const openBtn = document.getElementById('edit-status-open');
                        const closedBtn = document.getElementById('edit-status-closed');
                        if (isOpen) {
                            openBtn.className = 'flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-emerald-500 bg-emerald-50 text-emerald-700 transition-all';
                            openBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-emerald-500';
                            closedBtn.className = 'flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-slate-200 bg-slate-50 text-slate-400 transition-all';
                            closedBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-slate-300';
                        } else {
                            closedBtn.className = 'flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-red-500 bg-red-50 text-red-700 transition-all';
                            closedBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-red-500';
                            openBtn.className = 'flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-slate-200 bg-slate-50 text-slate-400 transition-all';
                            openBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-slate-300';
                        }

                        // Store ref to current row for saving
                        document.getElementById('edit-location-modal').dataset.editingRow = menuBtn.dataset.id;
                        document.getElementById('edit-location-modal')._editingTr = tr;

                        // Change modal title
                        document.querySelector('#edit-location-modal h2').textContent = 'Edit Location';

                        // Show modal
                        document.getElementById('edit-location-modal').classList.remove('hidden');

                        dropdown.remove();
                        currentDropdown = null;
                    });

                    dropdown.querySelector('.dropdown-delete-btn').addEventListener('click', () => {
                        if (confirm('Are you sure you want to delete this location?')) {
                            const tr = menuBtn.closest('tr');
                            const id = tr.dataset.id;
                            
                            if (id) {
                                // Add loading state to button
                                const btn = dropdown.querySelector('.dropdown-delete-btn');
                                const originalHtml = btn.innerHTML;
                                btn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span> Deleting...';
                                btn.disabled = true;

                                fetch(`/stores/${id}`, {
                                    method: 'DELETE',
                                    headers: {
                                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'Accept': 'application/json'
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        if (tr) tr.remove();
                                        alert(data.message || 'Location deleted successfully!');
                                    } else {
                                        alert(data.message || 'An error occurred while deleting.');
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    alert('An error occurred while deleting the location.');
                                })
                                .finally(() => {
                                    if (dropdown) dropdown.remove();
                                    currentDropdown = null;
                                });
                            } else {
                                if (tr) tr.remove();
                                dropdown.remove();
                                currentDropdown = null;
                            }
                        } else {
                            dropdown.remove();
                            currentDropdown = null;
                        }
                    });
                }
            });
        });
    </script>

    <!-- Edit Location Modal -->
    <div id="edit-location-modal"
        class="hidden fixed inset-0 z-[100] bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-2xl bg-white dark:bg-surface-dark rounded-2xl shadow-2xl flex flex-col overflow-hidden border border-border-light dark:border-border-dark"
            style="animation: fadeInUp 0.25s ease-out">
            <!-- Modal Header -->
            <div
                class="flex items-center justify-between px-6 py-5 border-b border-border-light dark:border-border-dark">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white tracking-tight">Edit Location</h2>
                </div>
                <button onclick="document.getElementById('edit-location-modal').classList.add('hidden')"
                    class="w-10 h-10 flex items-center justify-center shrink-0 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors text-slate-500 dark:text-slate-400">
                    <span class="material-symbols-outlined text-[22px]">close</span>
                </button>
            </div>
            <!-- Modal Body -->
            <form id="create-location-form" onsubmit="submitLocation(event)">
                @csrf
                <input type="hidden" id="edit-loc-id" name="id" value="">
                <input type="hidden" id="img_local_removed" name="img_local_removed" value="0">
                <input type="hidden" id="icon_local_removed" name="icon_local_removed" value="0">
                <div class="p-6 flex flex-col gap-5 overflow-y-auto max-h-[70vh]">
                <!-- Name -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Local Name</label>
                    <input id="edit-loc-name" type="text" name="name" required
                        class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        placeholder="e.g. Downtown Branch" />
                </div>
                <!-- Gmail & Phone -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Email</label>
                        <input id="edit-loc-gmail" type="email" name="gmail"
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            placeholder="email@example.com" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Phone Number</label>
                        <input id="edit-loc-phone" type="tel" name="phone"
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            placeholder="+1 (555) 000-0000" />
                    </div>
                </div>
                <!-- Opening Hours & Website -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Opening Hours</label>
                        <input id="edit-loc-hours" type="text" name="open_hours"
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            placeholder="e.g. 9:00 AM - 5:00 PM" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Website</label>
                        <input id="edit-loc-link" type="url" name="weblink"
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            placeholder="https://example.com" />
                    </div>
                </div>
                <!-- Booking URL -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Booking URL</label>
                    <input id="edit-loc-booking" type="url" name="booking_url"
                        class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        placeholder="https://booking-link.com" />
                </div>
                <!-- Page Details -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Page Details</label>
                    <input id="edit-loc-details" type="url" name="page_details" rows="3"
                        class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        placeholder="e.g. Special instructions for this location..."/>
                </div>
                <!-- Street Address -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Address</label>
                    <input id="edit-loc-street" type="text" name="address" required
                        class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        placeholder="e.g. 123 Main St" />
                </div>
                <!-- City, State & Zip -->
                <div class="grid grid-cols-3 gap-3">
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">City</label>
                        <input id="edit-loc-city" type="text" name="city" 
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            placeholder="e.g. San Francisco" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">State</label>
                        <input id="edit-loc-state" type="text" name="state" 
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            placeholder="e.g. CA" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">ZIP</label>
                        <input id="edit-loc-zip" type="text" name="zip_code" 
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            placeholder="e.g. 94103" />
                    </div>
                </div>
                <!-- Country -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">Country</label>
                    <select id="edit-loc-country" name="country"
                        class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                        <option value="">Select a country (optional)</option>
                        @foreach(config('countries') as $code => $name)
                            <option value="{{ $name }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <!-- Opening Hours -->
                <!-- <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Opening Hours</label>
                    <input id="edit-loc-hours" type="text" name="open_hours"
                        class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        placeholder="e.g. 9:00 AM - 5:00 PM" />
                </div> -->
                
                <!-- Coordinates -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">Latitude</label>
                        <input id="edit-loc-lat" type="number" step="any" name="latitude" required
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-mono focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 block">Longitude</label>
                        <input id="edit-loc-lon" type="number" step="any" name="longitude" required
                            class="w-full px-3 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg text-sm font-mono focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all" />
                    </div>
                </div>
                <!-- Coordinates Reference -->
                <!-- <div class="-mb-2">
                    <p class="text-[12px] text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-primary">info</span>
                        Refer to the Lat/Lon value at-
                        <a href="https://www.latlong.net/" target="_blank" class="text-primary hover:underline font-semibold flex items-center gap-0.5">
                            latlong.net
                            <span class="material-symbols-outlined text-[12px]">open_in_new</span>
                        </a>
                    </p>
                    <button type="button" id="render-lat-lon"
                        class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-800 border border-border rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Auto Fill Lat-Lon
                    </button>
                </div> -->
                <div class="flex items-center flex-wrap gap-2 text-[12px] text-slate-500 dark:text-slate-400">
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px] text-primary">info</span>
                        <span>Refer to the Lat/Lon value at-</span>
                        <a href="https://www.latlong.net/" target="_blank" class="text-primary hover:underline font-semibold flex items-center gap-0.5">
                            latlong.net
                            <span class="material-symbols-outlined text-[12px]">open_in_new</span>
                        </a>
                    </div>
                    <span class="">or</span>
                    <button type="button" id="render-lat-lon"
                        class="font-semibold text-primary hover:underline transition-colors">
                        Auto Fill Lat-Long
                    </button>
                </div>
                
                <!-- Image & Icon Upload -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Location Image</label>
                        <div class="flex items-center gap-3">
                            <div id="edit-loc-image-preview" class="size-12 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center overflow-hidden border border-border shrink-0">
                                <span class="material-symbols-outlined text-slate-400">image</span>
                            </div>
                            <input id="edit-loc-image" type="file" name="img_local" accept="image/*" class="hidden" onchange="previewImage(this, 'edit-loc-image-preview', 'edit-loc-image-remove')" />
                            <div class="flex flex-col gap-1">
                                <label for="edit-loc-image" class="cursor-pointer text-xs font-semibold text-primary hover:text-blue-700">Upload</label>
                                <button type="button" id="edit-loc-image-remove" class="hidden text-xs font-semibold text-red-500 hover:text-red-700" onclick="clearImage('edit-loc-image', 'edit-loc-image-preview', 'edit-loc-image-remove', 'image')">Remove</button>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Location Icon</label>
                        <div class="flex items-center gap-3">
                            <div id="edit-loc-icon-preview" class="size-12 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center overflow-hidden border border-border shrink-0">
                                <span class="material-symbols-outlined text-slate-400">category</span>
                            </div>
                            <input id="edit-loc-icon" type="file" name="icon_local" accept="image/*" class="hidden" onchange="previewImage(this, 'edit-loc-icon-preview', 'edit-loc-icon-remove')" />
                            <div class="flex flex-col gap-1">
                                <label for="edit-loc-icon" class="cursor-pointer text-xs font-semibold text-primary hover:text-blue-700">Upload</label>
                                <button type="button" id="edit-loc-icon-remove" class="hidden text-xs font-semibold text-red-500 hover:text-red-700" onclick="clearImage('edit-loc-icon', 'edit-loc-icon-preview', 'edit-loc-icon-remove', 'category')">Remove</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Status Toggle -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Status</label>
                    <div class="flex items-center gap-3">
                        <input type="hidden" id="edit-loc-status" name="is_active" value="1">
                        <button id="edit-status-open" type="button"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-emerald-500 bg-emerald-50 text-emerald-700 transition-all">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Open
                        </button>
                        <button id="edit-status-closed" type="button"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-slate-200 bg-slate-50 text-slate-400 transition-all">
                            <span class="h-2 w-2 rounded-full bg-slate-300"></span>
                            Closed
                        </button>
                    </div>
                </div>
            </div>
            <!-- Modal Footer -->
            <div
                class="px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-border-light dark:border-border-dark flex justify-end gap-3">
                <button onclick="document.getElementById('edit-location-modal').classList.add('hidden')" type="button"
                    class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-800 border border-border rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                    Cancel
                </button>
                <button id="edit-loc-save-btn" type="submit"
                    class="px-5 py-2.5 text-sm font-semibold text-white bg-primary hover:bg-blue-700 rounded-lg shadow-sm transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Changes
                </button>
            </div>
            </form>
        </div>
    </div>

    <script>
        // Edit modal logic
        (function () {
            const modal = document.getElementById('edit-location-modal');
            const openBtn = document.getElementById('edit-status-open');
            const closedBtn = document.getElementById('edit-status-closed');

            // Status toggles
            openBtn.addEventListener('click', () => {
                document.getElementById('edit-loc-status').value = '1';
                openBtn.className = 'flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-emerald-500 bg-emerald-50 text-emerald-700 transition-all';
                openBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-emerald-500';
                closedBtn.className = 'flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-slate-200 bg-slate-50 text-slate-400 transition-all';
                closedBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-slate-300';
            });
            closedBtn.addEventListener('click', () => {
                document.getElementById('edit-loc-status').value = '0';
                closedBtn.className = 'flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-red-500 bg-red-50 text-red-700 transition-all';
                closedBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-red-500';
                openBtn.className = 'flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-slate-200 bg-slate-50 text-slate-400 transition-all';
                openBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-slate-300';
            });

            // Auto Fill Lat-Lon
            const autoFillBtn = document.getElementById('render-lat-lon');
            if (autoFillBtn) {
                autoFillBtn.addEventListener('click', async () => {
                    const street = document.getElementById('edit-loc-street').value.trim();
                    const city = document.getElementById('edit-loc-city').value.trim();
                    const state = document.getElementById('edit-loc-state').value.trim();
                    const zip_code = document.getElementById('edit-loc-zip').value.trim();
                    const country = document.getElementById('edit-loc-country').value.trim();
                    if (!street) {
                        alert('Please enter at least a street address');
                        return;
                    }

                    // const address = `${street}${street && city ? ' ' : ''}${city}`;
                    const address = [street, city, state, zip_code, country].filter(part => part !== "").join(' ')
                    const apiKey = '6811ebef1a882556402622wap623105';
                    const url = `https://geocode.maps.co/search?q=${encodeURIComponent(address)}&api_key=${apiKey}`;

                    // Loading state
                    const originalText = autoFillBtn.innerHTML;
                    autoFillBtn.disabled = true;
                    autoFillBtn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">progress_activity</span> Finding...';

                    try {
                        const response = await fetch(url);
                        if (!response.ok) throw new Error('API request failed');
                        
                        const data = await response.json();
                        if (data && data.length > 0) {
                            const result = data[0];
                            document.getElementById('edit-loc-lat').value = result.lat;
                            document.getElementById('edit-loc-lon').value = result.lon;
                            
                            // Optional: Small highlight effect
                            const latInput = document.getElementById('edit-loc-lat');
                            const lonInput = document.getElementById('edit-loc-lon');
                            [latInput, lonInput].forEach(el => {
                                el.style.transition = 'background-color 0.5s';
                                el.style.backgroundColor = '#f0fdf4';
                                setTimeout(() => el.style.backgroundColor = '', 1000);
                            });
                        } else {
                            alert('No coordinates found for this address. Please try refining the address.');
                        }
                    } catch (error) {
                        console.error('Geocoding error:', error);
                        alert('An error occurred while fetching coordinates. Please check your internet or try again later.');
                    } finally {
                        autoFillBtn.disabled = false;
                        autoFillBtn.innerHTML = originalText;
                    }
                });
            }

            // Form submission via AJAX
            window.submitLocation = function(event) {
                event.preventDefault();
                
                const form = document.getElementById('create-location-form');
                const formData = new FormData(form);
                const saveBtn = document.getElementById('edit-loc-save-btn');
                const originalBtnContent = saveBtn.innerHTML;

                // Loading state
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">progress_activity</span> Saving...';

                fetch('{{ route("store.create") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(data => { throw data; });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        alert(data.message || 'Location saved successfully!');
                        modal.classList.add('hidden');
                        form.reset();
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Handle validation errors from Laravel
                    if (error.errors) {
                        let errorMsg = 'Validation Error:\n';
                        for (let field in error.errors) {
                            errorMsg += `- ${error.errors[field][0]}\n`;
                        }
                        alert(errorMsg);
                    } else {
                        alert('An error occurred while saving the location.');
                    }
                })
                .finally(() => {
                    // Restore button state
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalBtnContent;
                });
            };
            
            // Helper for image preview
            window.previewImage = function(input, previewId, removeBtnId) {
                const preview = document.getElementById(previewId);
                const removeBtn = document.getElementById(removeBtnId);
                const file = input.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover" />`;
                        if (removeBtn) removeBtn.classList.remove('hidden');
                        
                        // For prototype persistence in the same session:
                        const tr = modal._editingTr;
                        if (tr) {
                            if (previewId.includes('image')) tr.dataset.image = e.target.result;
                            else tr.dataset.icon = e.target.result;
                        }
                    }
                    reader.readAsDataURL(file);
                }
            };

            // Helper to clear image
            window.clearImage = function(inputId, previewId, removeBtnId, defaultIcon, isResetting = false) {
                const input = document.getElementById(inputId);
                const preview = document.getElementById(previewId);
                const removeBtn = document.getElementById(removeBtnId);

                // Clear input file
                input.value = '';

                // Reset preview
                preview.innerHTML = `<span class="material-symbols-outlined text-slate-400">${defaultIcon}</span>`;
                
                // Hide remove button
                if (removeBtn) removeBtn.classList.add('hidden');

                // Clear from modal edit state if applicable
                const tr = modal._editingTr;
                if (tr) {
                    if (inputId.includes('image')) delete tr.dataset.image;
                    else delete tr.dataset.icon;
                }
                
                // Track explicitly removed fields during edit if the user actively clicked the Remove button
                if (!isResetting) {
                   if (inputId.includes('image')) document.getElementById('img_local_removed').value = '1';
                   else document.getElementById('icon_local_removed').value = '1';
                }
            };
        })();
    </script>


    <!-- Embed & Deploy Modal -->
    <div id="deploy-modal"
        class="hidden fixed inset-0 z-[100] bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-2xl bg-white dark:bg-surface-dark rounded-2xl shadow-2xl flex flex-col overflow-hidden border border-border-light dark:border-border-dark"
            style="animation: fadeInUp 0.25s ease-out">
            <!-- Modal Header -->
            <div
                class="flex items-center justify-between px-8 py-6 border-b border-border-light dark:border-border-dark">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Embed &amp; Deploy</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Get your store locator live in minutes.
                    </p>
                </div>
                <button onclick="document.getElementById('deploy-modal').classList.add('hidden')"
                    class="w-10 h-10 flex items-center justify-center shrink-0 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors text-slate-500 dark:text-slate-400">
                    <span class="material-symbols-outlined text-[24px]">close</span>
                </button>
            </div>
            <!-- Modal Body -->
            <div class="p-8 flex flex-col gap-8 overflow-y-auto max-h-[80vh]">
                <!-- API Status Alert -->
                <div
                    class="flex items-center gap-3 px-4 py-3 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-900/50 rounded-lg">
                    <div
                        class="flex items-center justify-center size-6 rounded-full bg-emerald-100 dark:bg-emerald-800 text-emerald-600 dark:text-emerald-400 shrink-0">
                        <span class="material-symbols-outlined text-[16px] font-bold">check</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-semibold text-emerald-900 dark:text-emerald-300">Google Maps API
                            Connected</span>
                        <span class="text-xs text-emerald-700 dark:text-emerald-400/80">Your API key is valid and ready
                            for production use.</span>
                    </div>
                </div>
                <!-- Code Snippet -->
                <div class="flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <label
                            class="text-sm font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Installation Code
                        </label>
                        <!-- <span class="text-xs text-slate-400 dark:text-slate-500">v2.4.0</span> -->


                    </div>
                    <div
                        class="relative group rounded-xl overflow-hidden bg-[#0F1117] border border-slate-800 shadow-inner">
                        <div
                            class="absolute top-4 right-4 z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <button
                                class="deploy-copy-btn bg-white/10 hover:bg-white/20 backdrop-blur-md text-white text-xs font-medium px-3 py-1.5 rounded-md border border-white/10 flex items-center gap-2 transition-all">
                                <span class="material-symbols-outlined text-[14px]">content_copy</span>
                                Copy
                            </button>
                        </div>
                        <div class="p-5 overflow-x-auto code-scroll font-mono text-sm leading-relaxed">
                            <pre><code><span class="token-tag">&lt;div </span><span class="token-attr">id</span><span class="token-attr">=</span><span class="token-string">"sl-widget"</span><span class="token-tag">&gt;</span><span class="token-tag">&lt;/div&gt;</span>

<span class="token-tag">&lt;script</span>
<span class="token-attr">src</span><span class="token-attr">=</span><span class="token-string">"https://store-locator.py-media.com/js/loader.js"</span>
<span class="token-attr">data-key</span><span class="token-attr">=</span><span class="token-string">"{{ Auth::user()->embed_key }}"</span><span class="token-tag">&gt;</span>
<span class="token-tag">&lt;/script&gt;</span></code></pre>
                    </div>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Paste this snippet into the <code
                            class="bg-slate-100 dark:bg-slate-800 px-1.5 py-0.5 rounded text-xs font-mono text-slate-700 dark:text-slate-300">&lt;body&gt;</code>
                        of your website where you want the locator to appear.
                    </p>
                </div>
                <!-- Copy Button -->
                <button
                    class="deploy-copy-main w-full flex items-center justify-center gap-2 bg-primary hover:bg-blue-700 text-white font-medium py-3.5 px-6 rounded-lg shadow-lg shadow-blue-500/20 active:scale-[0.99] transition-all duration-150 group">
                    <span class="material-symbols-outlined group-hover:animate-bounce">content_copy</span>
                    <span>Copy to Clipboard</span>
                </button>
                <!-- Divider -->
                <div class="h-px w-full bg-border-light dark:border-border-dark"></div>

            </div>
            <!-- Modal Footer -->
            <div
                class="px-8 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-border-light dark:border-border-dark flex justify-between items-center text-xs text-slate-500 dark:text-slate-400">
                <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">info</span>
                    <span>Need help? Check the <a class="text-primary hover:underline" href="#">deployment
                            guide</a>.</span>
                </div>
                <button onclick="document.getElementById('deploy-modal').classList.add('hidden')"
                    class="font-medium hover:text-slate-800 dark:hover:text-slate-200 transition-colors">Close</button>
            </div>
        </div>
    </div>

    <script>
        // Deploy Modal Logic
        (function () {
            const modal = document.getElementById('deploy-modal');
            const copyText = `<div id="sl-widget"></div>\n\n<script\n  src="https://store-locator.py-media.com/js/loader.js"\n  data-key="{{ Auth::user()->embed_key }}">\n<\/script>`;

            // Copy buttons
            document.querySelectorAll('.deploy-copy-btn, .deploy-copy-main').forEach(btn => {
                btn.addEventListener('click', () => {
                    navigator.clipboard.writeText(copyText).then(() => {
                        const orig = btn.innerHTML;
                        btn.innerHTML = btn.classList.contains('deploy-copy-main')
                            ? '<span class="material-symbols-outlined">check</span><span>Copied!</span>'
                            : '<span class="material-symbols-outlined text-[14px]">check</span> Copied';
                        setTimeout(() => { btn.innerHTML = orig; }, 2000);
                    });
                });
            });


        })();
    </script>

    <style>
        .map-preview-bg {
            background: linear-gradient(135deg, #e0f2f1 0%, #b2dfdb 100%);
            position: relative;
            overflow: hidden;
        }
        .map-grid-overlay {
            background-image: radial-gradient(circle, rgba(255,255,255,0.4) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        .range-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            background: #3b82f6;
            cursor: pointer;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
        .range-slider::-moz-range-thumb {
            width: 18px;
            height: 18px;
            background: #3b82f6;
            cursor: pointer;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
    </style>

    <!-- Map Settings Modal -->
    <div id="map-settings-modal"
        class="hidden fixed inset-0 z-[100] bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 w-full max-w-5xl rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row relative"
            style="animation: fadeInUp 0.25s ease-out">
            
            <button onclick="document.getElementById('map-settings-modal').classList.add('hidden')"
                    class="absolute top-4 right-4 z-[110] w-10 h-10 flex items-center justify-center shrink-0 rounded-full bg-white/50 hover:bg-white dark:bg-slate-900/50 dark:hover:bg-slate-900 transition-colors text-slate-500 dark:text-slate-400 md:hidden">
                <span class="material-symbols-outlined text-[24px]">close</span>
            </button>

            <!-- BEGIN: Form Column -->
            <section class="w-full md:w-5/12 p-8 lg:p-12 flex flex-col justify-between bg-white dark:bg-slate-800 max-h-[85vh] overflow-y-auto custom-scrollbar">
                <div>
                    <header class="mb-8 flex justify-between items-start">
                        <div>
                            <h1 class="text-3xl font-bold text-slate-800 dark:text-white">Map Settings</h1>
                            <p class="text-slate-500 dark:text-slate-400 mt-2">Configure default geographic view</p>
                        </div>
                    </header>
                    <form id="map-settings-form" class="space-y-6">
                        @csrf
                        <!-- Coordinates Inputs -->
                        <div class="flex items-end gap-3">
                            <div class="flex-1 flex flex-col gap-2">
                                <label class="text-sm font-semibold text-slate-600 dark:text-slate-300" for="latitude">Latitude</label>
                                <input class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-slate-700 dark:text-slate-200" id="map-lat" placeholder="e.g. 16.4637" type="text" value="{{ $settings->map_lat ?? 16.4637 }}"/>
                            </div>
                            <div class="flex-1 flex flex-col gap-2">
                                <label class="text-sm font-semibold text-slate-600 dark:text-slate-300" for="longitude">Longitude</label>
                                <input class="w-full px-4 py-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-slate-700 dark:text-slate-200" id="map-lng" placeholder="e.g. 107.5909" type="text" value="{{ $settings->map_lng ?? 107.5909 }}"/>
                            </div>
                        </div>
                        <button type="button" id="get-map-center-btn" class="w-full px-4 py-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-sm font-semibold rounded-lg transition-colors flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">my_location</span>
                            Get Coordinates from Map
                        </button>
                        <!-- Zoom Slider -->
                        <div class="flex flex-col gap-4">
                            <div class="flex justify-between items-center">
                                <label class="text-sm font-semibold text-slate-600 dark:text-slate-300" for="zoom">Start Zoom</label>
                                <span class="text-sm font-bold text-slate-800 dark:text-white bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded" id="map-zoom-value">{{ $settings->map_zoom ?? 10 }}</span>
                            </div>
                            <input class="range-slider w-full h-2 bg-slate-200 dark:bg-slate-700 rounded-lg appearance-none cursor-pointer" id="map-zoom" max="20" min="1" type="range" value="{{ $settings->map_zoom ?? 10 }}"/>
                        </div>

                        <!-- Domain Whitelisting (Moved from Deploy) -->
                        <div class="flex flex-col gap-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                            <div class="flex flex-col gap-1">
                                <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                    Allowed Domains</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Restrict where your locator can be loaded.</p>
                            </div>
                            <div class="flex flex-col gap-3">
                                <div class="flex gap-2">
                                    <div class="relative flex-1">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 material-symbols-outlined text-[18px]">language</span>
                                        <input id="map-domain-input"
                                            class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-900 dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder:text-slate-400"
                                            placeholder="e.g. mysite.com" type="text" />
                                    </div>
                                    <button type="button" id="map-add-domain-btn"
                                        class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-sm font-semibold rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                        Add
                                    </button>
                                </div>
                                <div id="map-domain-tags" class="flex flex-wrap gap-2">
                                    @if(isset($settings) && is_array($settings->allowed_domains))
                                        @foreach($settings->allowed_domains as $domain)
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full text-xs font-medium text-slate-700 dark:text-slate-300">
                                            <span class="material-symbols-outlined text-[14px] text-slate-400">public</span><span>{{ $domain }}</span><button type="button" class="map-del-domain ml-1 text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined text-[14px]">close</span></button>
                                        </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Action Footer -->
                        <footer class="mt-12">
                            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-200 dark:shadow-none transition-all transform active:scale-[0.98]" type="submit">
                                Save Settings
                            </button>
                        </footer>
                    </form>
                </div>
            </section>
            <!-- END: Form Column -->

            <!-- BEGIN: Map Preview Column -->
            <section class="w-full md:w-7/12 relative min-h-[400px]">
                <div id="settings-map" class="absolute inset-0 z-[10]"></div>
                <!-- Desktop Close Button (over map) -->
                <button onclick="document.getElementById('map-settings-modal').classList.add('hidden')"
                        class="hidden md:flex absolute top-4 right-4 z-[20] w-10 h-10 items-center justify-center shrink-0 rounded-full bg-white hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-700 shadow-md transition-colors text-slate-500 dark:text-slate-400">
                    <span class="material-symbols-outlined text-[24px]">close</span>
                </button>
            </section>
            <!-- END: Map Preview Column -->
            <!-- END: Map Preview Column -->
        </div>
    </div>

    <script>
        // Map Settings Modal Logic
        (function() {
            const modal = document.getElementById('map-settings-modal');
            const latInput = document.getElementById('map-lat');
            const lngInput = document.getElementById('map-lng');
            const zoomInput = document.getElementById('map-zoom');
            const zoomValueDisplay = document.getElementById('map-zoom-value');
            
            const allStores = @json($mapStores ?? []);
            let map, centerMarker;
            let storeLayerGroup;
            let isUpdatingFromMap = false;

            function initSettingsMap() {
                if (map) return;

                const initialLat = parseFloat(latInput.value) || 16.4637;
                const initialLng = parseFloat(lngInput.value) || 107.5909;
                const initialZoom = parseInt(zoomInput.value) || 10;

                map = L.map('settings-map', {
                    zoomControl: true,
                    scrollWheelZoom: true
                }).setView([initialLat, initialLng], initialZoom);

                // Add referer-policy to bypass OSM strict blocking
                const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    crossOrigin: true
                });
                
                // Set referer policy on image load
                osmLayer.on('tileloadstart', function(evt) {
                    evt.tile.setAttribute('referrerpolicy', 'no-referrer-when-downgrade');
                });
                
                osmLayer.addTo(map);

                // Group for existing store markers
                storeLayerGroup = L.layerGroup().addTo(map);
                
                // Add existing stores to map
                allStores.forEach(store => {
                    if (store.latitude && store.longitude) {
                        L.marker([store.latitude, store.longitude], {
                            icon: L.icon({
                                iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png',
                                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                                iconSize: [25, 41],
                                iconAnchor: [12, 41],
                                popupAnchor: [1, -34],
                                shadowSize: [41, 41]
                            })
                        })
                        .addTo(storeLayerGroup)
                        .bindPopup(`<b>${store.name}</b>`);
                    }
                });

                // Add a permanent center marker (crosshair style or red marker to distinguish)
                centerMarker = L.marker(map.getCenter(), {
                    draggable: false,
                    interactive: false,
                    zIndexOffset: 1000,
                    icon: L.icon({
                        iconUrl: 'https://cdn.rawgit.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34],
                        shadowSize: [41, 41]
                    })
                }).addTo(map);

                // Update inputs when map is moved or zoomed
                map.on('move', () => {
                    if (isUpdatingFromMap) return;
                    const center = map.getCenter();
                    centerMarker.setLatLng(center);
                });

                const getMapCenterBtn = document.getElementById('get-map-center-btn');
                if (getMapCenterBtn) {
                    getMapCenterBtn.addEventListener('click', () => {
                        const center = map.getCenter();
                        isUpdatingFromMap = true;
                        latInput.value = center.lat.toFixed(6);
                        lngInput.value = center.lng.toFixed(6);
                        isUpdatingFromMap = false;
                    });
                }

                map.on('zoomend', () => {
                    const zoom = map.getZoom();
                    zoomValueDisplay.textContent = zoom;
                    zoomInput.value = zoom;
                });
            }

            // Sync from Inputs to Map
            function updateMapFromInputs() {
                if (isUpdatingFromMap || !map) return;
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                const zoom = parseInt(zoomInput.value);

                if (!isNaN(lat) && !isNaN(lng)) {
                    map.setView([lat, lng], zoom, { animate: true });
                    centerMarker.setLatLng([lat, lng]);
                }
            }

            latInput.addEventListener('input', updateMapFromInputs);
            lngInput.addEventListener('input', updateMapFromInputs);
            zoomInput.addEventListener('input', (e) => {
                zoomValueDisplay.textContent = e.target.value;
                updateMapFromInputs();
            });

            // Handle Modal Visibility and Invalidation
            const observer = new MutationObserver((mutations) => {
                mutations.forEach((mutation) => {
                    if (mutation.attributeName === 'class' && !modal.classList.contains('hidden')) {
                        setTimeout(() => {
                            initSettingsMap();
                            map.invalidateSize();
                            updateMapFromInputs();
                        }, 50);
                    }
                });
            });

            observer.observe(modal, { attributes: true });

            // Domain tagging logic
            const mapDomainInput = document.getElementById('map-domain-input');
            const mapAddBtn = document.getElementById('map-add-domain-btn');
            const mapTagsList = document.getElementById('map-domain-tags');

            function attachMapDel(btn) {
                btn.addEventListener('click', function () { this.closest('.inline-flex').remove(); });
            }
            document.querySelectorAll('.map-del-domain').forEach(attachMapDel);

            function formatDomainValue(val) {
                // Remove protocol (http://, https://, etc.)
                let domain = val.replace(/^https?:\/\//i, '');
                
                // Remove 'www.' if present
                domain = domain.replace(/^www\./i, '');
                
                // Remove everything after the first '/' (paths, query strings, etc.)
                if (domain.includes('/')) {
                    domain = domain.split('/')[0];
                }
                
                return domain;
            }

            mapDomainInput.addEventListener('blur', function() {
                if (this.value.trim()) {
                    this.value = formatDomainValue(this.value.trim());
                }
            });

            function addMapDomain() {
                let val = mapDomainInput.value.trim();
                if (!val) return;

                val = formatDomainValue(val);

                const tag = document.createElement('div');
                tag.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-full text-xs font-medium text-slate-700 dark:text-slate-300';
                tag.innerHTML = `<span class="material-symbols-outlined text-[14px] text-slate-400">public</span>${val}<button type="button" class="map-del-domain ml-1 text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined text-[14px]">close</span></button>`;
                mapTagsList.appendChild(tag);
                attachMapDel(tag.querySelector('.map-del-domain'));
                mapDomainInput.value = '';
            }
            if (mapAddBtn) {
                mapAddBtn.addEventListener('click', addMapDomain);
                mapDomainInput.addEventListener('keypress', e => { if (e.key === 'Enter') { e.preventDefault(); addMapDomain(); } });
            }

            // AJAX Save
            const mapSettingsForm = document.getElementById('map-settings-form');
            if (mapSettingsForm) {
                mapSettingsForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const saveBtn = this.querySelector('button[type="submit"]');
                    const originalBtnContent = saveBtn.innerHTML;
                    
                    saveBtn.disabled = true;
                    saveBtn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">progress_activity</span> Saving...';

                    // Collect domains
                    const domains = [];
                    document.querySelectorAll('#map-domain-tags .inline-flex').forEach(tag => {
                        // Extract text from the <span> containing the domain, ignoring icons
                        const spans = tag.querySelectorAll('span:not(.material-symbols-outlined)');
                        if (spans.length > 0) {
                            domains.push(spans[0].innerText.trim());
                        } else {
                            // Fallback if structure is different
                            let txt = tag.innerText.replace('public', '').replace('close', '').trim();
                            if (txt) domains.push(txt);
                        }
                    });

                    const payload = {
                        map_lat: parseFloat(latInput.value),
                        map_lng: parseFloat(lngInput.value),
                        map_zoom: parseInt(zoomInput.value),
                        allowed_domains: domains
                    };

                    fetch('{{ route("settings.save") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            // Visual success feedback
                            saveBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700', 'shadow-blue-200');
                            saveBtn.classList.add('bg-emerald-500', 'hover:bg-emerald-600', 'shadow-emerald-200');
                            saveBtn.innerHTML = '<div class="flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[18px]">check_circle</span>Saved!</div>';
                            
                            setTimeout(() => {
                                // Reset button style for next time
                                saveBtn.classList.remove('bg-emerald-500', 'hover:bg-emerald-600', 'shadow-emerald-200');
                                saveBtn.classList.add('bg-blue-600', 'hover:bg-blue-700', 'shadow-blue-200');
                                saveBtn.disabled = false;
                                saveBtn.innerHTML = originalBtnContent;
                            }, 1500);
                        } else {
                            if (data.errors) {
                                alert('Validation Error:\n' + Object.values(data.errors).map(e => e[0]).join('\n'));
                            } else {
                                alert(data.message || 'Failed to save settings');
                            }
                            saveBtn.disabled = false;
                            saveBtn.innerHTML = originalBtnContent;
                        }
                    })
                    .catch(e => {
                        console.error(e);
                        alert('An error occurred while saving.');
                        saveBtn.disabled = false;
                        saveBtn.innerHTML = originalBtnContent;
                    });
                });
            }
        })();
    </script>

    <!-- Import CSV -->
    <div id="import-modal" class="hidden fixed inset-0 z-[100] bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-xl bg-white dark:bg-slate-900 rounded-2xl shadow-2xl flex flex-col overflow-hidden border border-slate-200 dark:border-slate-800" style="animation: fadeInUp 0.25s ease-out">
            
            <div class="flex items-center justify-between px-8 py-6 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">Import Stores</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Upload your CSV file to bulk import locations.</p>
                </div>
                <button onclick="closeModal()" class="w-10 h-10 flex items-center justify-center shrink-0 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors text-slate-500 dark:text-slate-400">
                    <span class="material-symbols-outlined text-[24px]">close</span>
                </button>
            </div>

            <form action="{{ route('stores.import') }}" method="POST" enctype="multipart/form-data" 
                onsubmit="return handleFormSubmit(this)" class="p-8 flex flex-col gap-6">
                @csrf
                
                <div class="flex items-start gap-3 px-4 py-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-900/50 rounded-lg">
                    <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-[20px] mt-0.5">info</span>
                    <div class="flex flex-col">
                        <span class="text-sm font-semibold text-blue-900 dark:text-blue-300">CSV Structure</span>
                        <p class="text-xs text-blue-700 dark:text-blue-400/80 mt-0.5">
                            Please ensure your CSV matches our format. 
                            <a href="/#" class="underline font-bold hover:text-blue-800">Download sample template</a>
                        </p>
                    </div>
                </div>

                <div class="relative group">
                    <input type="file" name="file" accept=".csv" required
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                        onchange="updateFileName(this)">
                    
                    <div id="dropzone" class="border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-xl p-10 flex flex-col items-center justify-center gap-3 group-hover:border-primary group-hover:bg-slate-50 dark:group-hover:bg-slate-800/50 transition-all">
                        <div class="size-12 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500 dark:text-slate-400 group-hover:text-primary group-hover:bg-blue-50 transition-all">
                            <span class="material-symbols-outlined text-[32px]">upload_file</span>
                        </div>
                        <div class="text-center">
                            <p class="text-sm font-medium text-slate-700 dark:text-slate-200" id="file-name">Click to upload or drag and drop</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">CSV files only (Max. 5MB)</p>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3 mt-2">
                    <button type="submit" id="submit-btn" class="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                        <span id="submit-icon" class="material-symbols-outlined">publish</span>
                        <span id="submit-text">Start Import</span>
                    </button>
                    <button type="button" onclick="closeModal()" class="w-full py-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-white transition-colors">
                        Cancel
                    </button>
                </div>
            </form>

            <div class="px-8 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800 flex items-center justify-center text-xs text-slate-500">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">security</span>
                    Secure data processing
                </span>
            </div>
        </div>
    </div>

    <script>
        function handleFormSubmit(form) {
            const btn = document.getElementById('submit-btn');
            const text = document.getElementById('submit-text');
            const icon = document.getElementById('submit-icon');

            btn.disabled = true;
            
            text.innerText = "Processing...";
            if (icon) {
                icon.innerText = "sync";
                icon.classList.add('animate-spin');
            }

            return true;
        }

        function updateFileName(input) {
            const fileNameDisplay = document.getElementById('file-name');
            const dropzone = document.getElementById('dropzone');
            if (input.files[0]) {
                fileNameDisplay.innerText = input.files[0].name;
                dropzone.classList.add('border-blue-500', 'bg-blue-50');
            }
        }

        function closeModal() {
            const modal = document.getElementById('import-modal');
            const form = modal.querySelector('form');
            const btn = document.getElementById('submit-btn');
            const text = document.getElementById('submit-text');
            const icon = document.getElementById('submit-icon');
            const fileNameDisplay = document.getElementById('file-name');
            const dropzone = document.getElementById('dropzone');

            modal.classList.add('hidden');

            form.reset();
            btn.disabled = false;
            text.innerText = "Start Import";
            if (icon) {
                icon.innerText = "publish";
                icon.classList.remove('animate-spin');
            }
            fileNameDisplay.innerText = "Click to upload or drag and drop";
            dropzone.classList.remove('border-blue-500', 'bg-blue-50');
        }
    </script>
</x-layout-dashboard>
