import './bootstrap';
console.log("hhhh")

// document.addEventListener('DOMContentLoaded', function () {
//     const menuToggle = document.querySelector('.menu-toggle');
//     const closeMenu = document.querySelector('.close-menu-btn');
//     const ulMenu = document.querySelector('.ul-menu');
//     const overlay = document.querySelector('.menu-overlay');

//     const toggleMenu = (isOpen) => {
//         if (isOpen) {
//             ulMenu.classList.add('active');
//             overlay.classList.add('active');
//             document.body.style.overflow = 'hidden';
//         } else {
//             ulMenu.classList.remove('active');
//             overlay.classList.remove('active');
//             document.body.style.overflow = '';
//         }
//     };

//     if (menuToggle) menuToggle.addEventListener('click', () => toggleMenu(true));
//     if (closeMenu) closeMenu.addEventListener('click', () => toggleMenu(false));
    
//     if (overlay) overlay.addEventListener('click', () => toggleMenu(false));
// });
// Modal controls
    function openDataManager() {
        const modal = document.getElementById('dataManagerModal');
        modal.classList.remove('hidden');
    }

    function closeDataManager() {
        const modal = document.getElementById('dataManagerModal');
        modal.classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Wire up the 'Create New Locator' button (or we can use it to open data manager as requested)
        const createBtn = document.querySelector('button.bg-primary');
        if (createBtn) {
            createBtn.addEventListener('click', openDataManager);
        }
        const closeBtn = document.querySelector('closeDataManger')
        if (closeBtn) {
            closeBtn.addEventListener('click', closeDataManager);
        }

        // --- Data Manager Interactions ---
        // 1. Toggle Edit State on Checkbox
        const modalTableBody = document.getElementById('dataManagerTableBody');
        
        modalTableBody.addEventListener('change', (e) => {
            if (e.target.type === 'checkbox' && e.target.closest('td').querySelector("input") === e.target) {
                const tr = e.target.closest('tr');
                if (!tr) return;

                const nameTd = tr.querySelector('td:nth-child(2) .flex-col');
                const addressTd = tr.querySelector('td:nth-child(3)');
                const actionTd = tr.querySelector('td:last-child');
                
                if (!nameTd || !addressTd || !actionTd) return;
                
                if (e.target.checked) {
                    // Enter Edit Mode
                    tr.classList.add('bg-blue-50/30');
                    
                    const nameSpan = nameTd.querySelector('span.font-semibold');
                    if (nameSpan) {
                        const text = nameSpan.textContent.trim();
                        const inputHTML = `<input class="block w-full p-1 -ml-1 text-sm border-primary rounded shadow-sm focus:ring-primary focus:border-primary store-name-input" type="text" value="${text}"/>`;
                        const wrapper = document.createElement('div');
                        wrapper.innerHTML = inputHTML;
                        nameSpan.style.display = 'none';
                        nameTd.insertBefore(wrapper.firstChild, nameSpan);
                    }
                    
                    const addressSpan = addressTd.querySelector('span');
                    if (addressSpan && !addressSpan.classList.contains('line-through')) {
                        const addrText = addressSpan.textContent.trim();
                        const addrInputHTML = `<input class="block w-full p-1 -ml-1 text-sm border-primary rounded shadow-sm focus:ring-primary focus:border-primary store-address-input" type="text" value="${addrText}"/>`;
                        const wrapper = document.createElement('div');
                        wrapper.innerHTML = addrInputHTML;
                        addressSpan.style.display = 'none';
                        addressTd.appendChild(wrapper.firstChild);
                    }
                    
                    if (!actionTd.hasAttribute('data-original-actions')) {
                        actionTd.setAttribute('data-original-actions', actionTd.innerHTML);
                    }
                    actionTd.innerHTML = `
                    <div class="flex justify-end gap-1 edit-actions">
                        <button class="save-btn text-primary hover:text-primary-dark p-1 rounded hover:bg-primary/10 transition-colors" title="Save">
                            <span class="material-symbols-outlined text-[20px]">check</span>
                        </button>
                        <button class="action-menu-btn text-slate-400 hover:text-slate-600 p-1 rounded hover:bg-slate-200 transition-colors">
                            <span class="material-symbols-outlined text-[20px]">more_horiz</span>
                        </button>
                    </div>`;
                    
                    actionTd.querySelector('.save-btn').addEventListener('click', () => {
                       const nameInput = nameTd.querySelector('.store-name-input');
                       if (nameInput && nameSpan) nameSpan.textContent = nameInput.value;
                       
                       const addrInput = addressTd.querySelector('.store-address-input');
                       if (addrInput && addressSpan) addressSpan.textContent = addrInput.value;
                       
                       e.target.checked = false;
                       e.target.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                    
                } else {
                    // Exit Edit Mode
                    tr.classList.remove('bg-blue-50/30');
                    
                    const nameInput = nameTd.querySelector('.store-name-input');
                    if (nameInput) nameInput.remove();
                    const nameSpan = nameTd.querySelector('span.font-semibold');
                    if (nameSpan) nameSpan.style.display = '';
                    
                    const addrInput = addressTd.querySelector('.store-address-input');
                    if (addrInput) addrInput.remove();
                    const addressSpan = addressTd.querySelector('span');
                    if (addressSpan) addressSpan.style.display = '';
                    
                    if (actionTd.hasAttribute('data-original-actions')) {
                        actionTd.innerHTML = actionTd.getAttribute('data-original-actions');
                    }
                }
            }
        });

        // 2. Three-dots Dropdown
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
                    const cb = tr.querySelector('input[type="checkbox"]');
                    if (cb && !cb.checked) {
                        cb.checked = true;
                        cb.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    dropdown.remove();
                    currentDropdown = null;
                });
                
                dropdown.querySelector('.dropdown-delete-btn').addEventListener('click', () => {
                    if (confirm('Are you sure you want to delete this location?')) {
                        const tr = menuBtn.closest('tr');
                        if (tr) tr.remove();
                    }
                    dropdown.remove();
                    currentDropdown = null;
                });
            }
        });
    });

document.addEventListener('DOMContentLoaded', () => {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Update active button state
            tabBtns.forEach(b => {
                b.classList.remove('active', 'text-white', 'bg-primary', 'shadow-sm');
                b.classList.add('text-slate-600', 'hover:text-slate-900');
            });

            btn.classList.add('active', 'text-white', 'bg-primary', 'shadow-sm');
            btn.classList.remove('text-slate-600', 'hover:text-slate-900');

            // Show corresponding pane
            const targetId = btn.getAttribute('data-target');
            tabPanes.forEach(pane => {
                if (pane.id === targetId) {
                    pane.classList.remove('hidden');
                    pane.classList.add('block');
                } else {
                    pane.classList.remove('block');
                    pane.classList.add('hidden');
                }
            });
        });
    });

    // Status toggle (Open / Closed)
    const openBtn = document.getElementById('status-open-btn');
    const closedBtn = document.getElementById('status-closed-btn');

    function setStatusActive(activeBtn, inactiveBtn, activeBorder, activeBg, activeText, dotColor) {
        activeBtn.className = `status-toggle-btn flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 ${activeBorder} ${activeBg} ${activeText} transition-all`;
        activeBtn.querySelector('span').className = `h-2 w-2 rounded-full ${dotColor}`;
        inactiveBtn.className = 'status-toggle-btn flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg text-sm font-semibold border-2 border-slate-200 bg-slate-50 text-slate-400 transition-all';
        inactiveBtn.querySelector('span').className = 'h-2 w-2 rounded-full bg-slate-300';
    }

    openBtn.addEventListener('click', () => {
        setStatusActive(openBtn, closedBtn, 'border-emerald-500', 'bg-emerald-50', 'text-emerald-700', 'bg-emerald-500');
    });
    closedBtn.addEventListener('click', () => {
        setStatusActive(closedBtn, openBtn, 'border-red-500', 'bg-red-50', 'text-red-700', 'bg-red-500');
    });
});