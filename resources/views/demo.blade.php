<x-layout>
    <x-slot:title>Demo Store Locator - MapMange</x-slot:title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="{{ asset('css/store-locator.css') }}" />

    @include('partials.header')

    <main class="flex-grow flex flex-col pt-12">
        <div id="sl-widget" class="flex-grow w-full relative dark:border-slate-800">
            <div class="sl-container h-full">
                <div id="sl-infor" class="h-full overflow-y-auto">
                    <div id="sl-list-wrap">
                        <div id="sl-header">
                            <div class="sl-search">
                                <input type="text" class="sl-search__input" name="value" placeholder="Search..." />
                                <button class="sl-search__button">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search">
                                        <path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="sl-filters">
                                <div class="sl-filters__option">
                                    <select name="states">
                                        <option value="">State</option>
                                    </select>
                                </div>
                                <div class="sl-filters__option">
                                    <select name="cities">
                                        <option value="">City</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div id="sl-list"></div>
                    </div>
                    <div id="sl-detail">
                        <div class="sl-detail__header">
                            <button class="sl-detail__btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left-icon lucide-arrow-left">
                                    <path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>
                                </svg>
                            </button>
                        </div>
                        <div class="sl-detail__content"></div>
                    </div>
                </div>
                <div id="sl-map" class="h-full"></div>
            </div>
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        window.addEventListener('DOMContentLoaded', function() {
            const searchBtn = document.querySelector('.sl-search__button');
            const searchInput = document.querySelector('.sl-search__input');
            const stateSelect = document.querySelector('select[name="states"]');
            const citySelect = document.querySelector('select[name="cities"]');

            const listWrap = document.querySelector('#sl-list-wrap');
            const detailContainer = document.querySelector('#sl-detail');
            const detailContent = document.querySelector('#sl-detail .sl-detail__content');
            const backBtn = document.querySelector('#sl-detail .sl-detail__btn');

            const stores = [
                {
                    "id": 14,
                    "name": "Phúc Long Coffee & Tea - Cần Thơ",
                    "open_hours": "7:00 AM - 10:30 PM",
                    "phone": "+84 (292) 381 9922",
                    "gmail": "info@phuclong.com.vn",
                    "address": "02 Hòa Bình",
                    "state": "Cần Thơ",
                    "city": "Quận Ninh Kiều",
                    "zip_code": "90000",
                    "country": "Vietnam",
                    "latitude": "10.034171",
                    "longitude": "105.783141",
                    "weblink": "https://phuclong.com.vn",
                    "page_details": "https://phuclong.com.vn/store/can-tho",
                    "booking_url": "https://booking.phuclong.com.vn/can-tho",
                    "img_local": "https://images.unsplash.com/photo-1541167760496-1628856ab772?q=80&w=500&auto=format&fit=crop",
                    "icon_local": null
                },
                {
                    "id": 15,
                    "name": "The Coffee House - Trần Phú",
                    "open_hours": "7:30 AM - 10:00 PM",
                    "phone": "+84 (258) 382 7744",
                    "gmail": "hi@thecoffeehouse.vn",
                    "address": "42 Trần Phú",
                    "state": "Khánh Hòa",
                    "city": "Thành phố Nha Trang",
                    "zip_code": "65000",
                    "country": "Vietnam",
                    "latitude": "12.238883",
                    "longitude": "109.196551",
                    "weblink": "https://thecoffeehouse.com",
                    "page_details": "https://thecoffeehouse.com/store/tran-phu",
                    "booking_url": "https://order.thecoffeehouse.com/tran-phu",
                    "img_local": "https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=500&auto=format&fit=crop",
                    "icon_local": null
                },
                {
                    "id": 16,
                    "name": "FPT Shop - Lạch Tray",
                    "open_hours": "8:00 AM - 10:00 PM",
                    "phone": "1800 6601",
                    "gmail": "fptshop@fpt.com.vn",
                    "address": "213 Lạch Tray",
                    "state": "Hải Phòng",
                    "city": "Quận Ngô Quyền",
                    "zip_code": "18000",
                    "country": "Vietnam",
                    "latitude": "20.841527",
                    "longitude": "106.690184",
                    "weblink": "https://fptshop.com.vn",
                    "page_details": "https://fptshop.com.vn/cua-hang/lach-tray",
                    "booking_url": "https://fptshop.com.vn/dat-lich/lach-tray",
                    "img_local": "https://images.unsplash.com/photo-1531297484001-80022131f5a1?q=80&w=500&auto=format&fit=crop",
                    "icon_local": null
                },
                {
                    "id": 17,
                    "name": "Lotte Mart - Vũng Tàu",
                    "open_hours": "8:00 AM - 10:00 PM",
                    "phone": "+84 (254) 351 3511",
                    "gmail": "info@lottemart.com.vn",
                    "address": "Đường 3/2, Phường 8",
                    "state": "Bà Rịa - Vũng Tàu",
                    "city": "Thành phố Vũng Tàu",
                    "zip_code": "79000",
                    "country": "Vietnam",
                    "latitude": "10.354142",
                    "longitude": "107.100231",
                    "weblink": "https://lottemart.com.vn",
                    "page_details": "https://lottemart.com.vn/store/vung-tau",
                    "booking_url": "https://lottemart.com.vn/online/vung-tau",
                    "img_local": "",
                    "icon_local": null
                },
                {
                    "id": 18,
                    "name": "Pizza Hut - Phan Chu Trinh",
                    "open_hours": "10:00 AM - 10:00 PM",
                    "phone": "1900 1822",
                    "gmail": "customerservice@pizzahut.vn",
                    "address": "15 Phan Chu Trinh",
                    "state": "Đắk Lắk",
                    "city": "Thành phố Buôn Ma Thuột",
                    "zip_code": "63000",
                    "country": "Vietnam",
                    "latitude": "12.684121",
                    "longitude": "108.038451",
                    "weblink": "https://pizzahut.vn",
                    "page_details": "https://pizzahut.vn/store/phan-chu-trinh",
                    "booking_url": "https://order.pizzahut.vn/phan-chu-trinh",
                    "img_local": "https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=500&auto=format&fit=crop",
                    "icon_local": null
                },
                {
                    "id": 19,
                    "name": "An Nam Gourmet - Thảo Điền",
                    "open_hours": "7:00 AM - 9:00 PM",
                    "phone": "+84 (28) 3744 2330",
                    "gmail": "info@annam-gourmet.com",
                    "address": "41 Thảo Điền",
                    "state": "TP. Hồ Chí Minh",
                    "city": "TP. Thủ Đức",
                    "zip_code": "71300",
                    "country": "Vietnam",
                    "latitude": "10.803451",
                    "longitude": "106.732451",
                    "weblink": "https://annam-gourmet.com",
                    "page_details": "https://annam-gourmet.com/store/thao-dien",
                    "booking_url": "https://annam-gourmet.com/order/thao-dien",
                    "img_local": "https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=500&auto=format&fit=crop",
                    "icon_local": null
                },
                {
                    "id": 20,
                    "name": "Nhà Sách Phương Nam - Đà Lạt",
                    "open_hours": "8:00 AM - 10:00 PM",
                    "phone": "+84 (263) 351 1060",
                    "gmail": "dalat@phuongnambook.com.vn",
                    "address": "07 Nguyễn Văn Trỗi",
                    "state": "Lâm Đồng",
                    "city": "Thành phố Đà Lạt",
                    "zip_code": "67000",
                    "country": "Vietnam",
                    "latitude": "11.942352",
                    "longitude": "108.437123",
                    "weblink": "https://nhasachphuongnam.com",
                    "page_details": "https://nhasachphuongnam.com/store/da-lat",
                    "booking_url": "https://nhasachphuongnam.com/dat-hang/da-lat",
                    "img_local": "https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=500&auto=format&fit=crop",
                    "icon_local": null
                },
                {
                    "id": 21,
                    "name": "Circle K - Quang Trung",
                    "open_hours": "24/7",
                    "phone": "+84 (24) 3200 1234",
                    "gmail": "info@circlek.com.vn",
                    "address": "494 Quang Trung",
                    "state": "Hà Nội",
                    "city": "Quận Hà Đông",
                    "zip_code": "10000",
                    "country": "Vietnam",
                    "latitude": "20.972341",
                    "longitude": "105.774512",
                    "weblink": "https://circlek.com.vn",
                    "page_details": "https://circlek.com.vn/store/quang-trung",
                    "booking_url": "https://circlek.com.vn/order/quang-trung",
                    "img_local": "https://images.unsplash.com/photo-1580674285054-bed31e145f59?q=80&w=500&auto=format&fit=crop",
                    "icon_local": null
                },
                {
                    "id": 22,
                    "name": "Gong Cha - Hùng Vương",
                    "open_hours": "9:00 AM - 9:30 PM",
                    "phone": "+84 (232) 385 1234",
                    "gmail": "info@gongcha.com.vn",
                    "address": "12 Hùng Vương",
                    "state": "Quảng Bình",
                    "city": "Thành phố Đồng Hới",
                    "zip_code": "51000",
                    "country": "Vietnam",
                    "latitude": "17.465123",
                    "longitude": "106.623412",
                    "weblink": "https://gongcha.com.vn",
                    "page_details": "https://gongcha.com.vn/store/hung-vuong",
                    "booking_url": "https://gongcha.com.vn/order/hung-vuong",
                    "img_local": "",
                    "icon_local": null
                },
                {
                    "id": 23,
                    "name": "Bách Hóa Xanh - Cách Mạng Tháng 8",
                    "open_hours": "6:30 AM - 9:30 PM",
                    "phone": "1900 1908",
                    "gmail": "lienhe@bachhoaxanh.com",
                    "address": "123 Cách Mạng Tháng 8",
                    "state": "TP. Hồ Chí Minh",
                    "city": "Quận 3",
                    "zip_code": "72400",
                    "country": "Vietnam",
                    "latitude": "10.778121",
                    "longitude": "106.681234",
                    "weblink": "https://bachhoaxanh.com",
                    "page_details": "https://bachhoaxanh.com/store/cmt8",
                    "booking_url": "https://bachhoaxanh.com/order/cmt8",
                    "img_local": "",
                    "icon_local": null
                }
            ];

            const baseUrl = window.location.origin;
            const defaultImg = `${baseUrl}/images/store-default.png`;

            // View default
            const viewMapDefault = { latitude: 15.8, longitude: 108.2, zoom: 6 };

            var map = L.map('sl-map');
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const markerGroup = L.featureGroup().addTo(map);
            const listContainer = document.getElementById('sl-list');

            // Render State
            function initFilters() {
                const uniqueStates = [...new Set(stores.map(s => s.state))].sort();
                
                // stateSelect.innerHTML = '<option value="">State</option>';
                uniqueStates.forEach(state => {
                    const opt = document.createElement('option');
                    opt.value = state;
                    opt.textContent = state;
                    stateSelect.appendChild(opt);
                });
            }

            // Render Stores
            function renderStores(filteredStores) {
                listContainer.innerHTML = '';

                markerGroup.clearLayers();

                if (filteredStores.length === 0) {
                    
                    listContainer.innerHTML = '<div class="sl-no-result">No stores were found.</div>';

                    // View default
                    map.setView([viewMapDefault.lat, viewMapDefault.lng], viewMapDefault.zoom);

                    return;
                }

                filteredStores.forEach(store => {
                    let markerOptions = {};

                    if (store.icon_local && store.icon_local.trim() !== "") {
                        markerOptions.icon = L.icon({
                            iconUrl: store.icon_local,
                            iconSize: [40, 40],
                            iconAnchor: [19, 41],
                            popupAnchor: [0, -35]
                        });
                    }

                    // Create Marker
                    const marker = L.marker([store.latitude, store.longitude], markerOptions)
                        .bindPopup(`<h4 class="store-name">${store.name}</h4><p class="store-adr">${store.address}, ${store.city}, ${store.state}</p>`);

                    markerGroup.addLayer(marker);

                    // Create HTML "sl-item"
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'sl-item';
                    itemDiv.innerHTML = `
                        <div class="sl-item__thumb">
                            <img class="sl-item__img" src="${store.img_local || defaultImg}" alt="${store.name}" />
                        </div>
                        <div class="sl-item__content">
                            <div class="sl-item__name">${store.name}</div>
                            <div class="sl-item__row-icon">
                                <div class="sl-item__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                </div>
                                <div class="sl-item__text">
                                    ${store.address}, ${store.city}, ${store.state}
                                </div>
                            </div>
                            <p class="sl-item__detail">More Detail</p>  
                        </div>
                    `;

                    // Click Event
                    itemDiv.addEventListener('click', function() {
                        map.flyTo([store.latitude, store.longitude], 15, { duration: 1.5 });
                        marker.openPopup();

                        showDetail(store);
                    });

                    listContainer.appendChild(itemDiv);
                });

                // Auto Map alignment
                if (stores.length > 0) {
                    map.fitBounds(markerGroup.getBounds().pad(0.2));
                } else {
                    // View default
                    map.setView([viewMapDefault.latitude, viewMapDefault.longitude], viewMapDefault.zoom);
                }
            }

            // Show Detail Store
            function showDetail(store) {
                listWrap.style.display = 'none';
                detailContainer.style.display = 'block';

                const hasValue = (val) => {
                    return val !== null && val !== undefined && val.toString().trim() !== '';
                };

                detailContent.innerHTML = `
                    <div class="sl-detail__thumb">
                        <img class="sl-detail__img" src="${store.img_local || defaultImg}" alt="${store.name}" />
                    </div>
                    <div class="sl-detail__info">
                        <div class="sl-detail__name">${store.name}</div>
                        <div class="sl-detail__row-icon">
                            <div class="sl-detail__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                            </div>
                            <div class="sl-detail__text">
                                ${store.address}, ${store.city}, ${store.state}
                            </div>
                        </div>
                        ${hasValue(store.open_hours) ? `
                            <div class="sl-detail__row-icon">
                                <div class="sl-detail__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock-icon lucide-clock">
                                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                    </svg>
                                </div>
                                <div class="sl-detail__text">
                                    ${store.open_hours}
                                </div>
                            </div>    
                        ` : ''}
                        ${hasValue(store.phone) ? `
                            <div class="sl-detail__row-icon">
                                <div class="sl-detail__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone-icon lucide-phone">
                                        <path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/>
                                    </svg>
                                </div>
                                <div class="sl-detail__text">
                                    ${store.phone}
                                </div>
                            </div>    
                        ` : ''}
                        ${hasValue(store.gmail) ? `
                            <div class="sl-detail__row-icon">
                                <div class="sl-detail__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail-icon lucide-mail">
                                        <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/>
                                    </svg>
                                </div>
                                <div class="sl-detail__text">
                                    ${store.gmail}
                                </div>
                            </div>    
                        ` : ''}
                        ${hasValue(store.weblink) ? `
                            <div class="sl-detail__row-icon">
                                <div class="sl-detail__icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-globe-icon lucide-globe"><circle cx="12" cy="12" r="10"/>
                                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/>
                                        <path d="M2 12h20"/>
                                    </svg>
                                </div>
                                <div class="sl-detail__text">
                                    ${store.weblink}
                                </div>
                            </div>    
                        ` : ''}
                        ${hasValue(store.page_details) || hasValue(store.booking_url) ? `
                            <div class="sl-detail__cta">
                                <a href="${store.page_details}" class="btn btn-block btn-primary-outline" target="_blank">View Page</a>
                                <a href="${store.booking_url}" class="btn btn-block btn-primary" target="_blank">Booking</a>
                            </div>
                        ` : ''}
                    </div>
                `;
            }

            // Handle Filter Stores
            function handleFilter() {
                const keyword = searchInput.value.toLowerCase().trim();
                const selectedState = stateSelect.value;
                const selectedCity = citySelect.value;

                const result = stores.filter(store => {
                    // Check State (If not selected, default is true)
                    const matchState = (selectedState === "") || (store.state === selectedState);
                    
                    // Check City (If not selected, default is true)
                    const matchCity = (selectedCity === "") || (store.city === selectedCity);

                    // Check Keyword (Name, Address, City, and State)
                    const searchString = `${store.name} ${store.address} ${store.city} ${store.state}`.toLowerCase();
                    const matchKeyword = (keyword === "") || searchString.includes(keyword);

                    return matchState && matchCity && matchKeyword;
                });

                renderStores(result);
            }

            // Back to list Stores
            backBtn.addEventListener('click', () => {
                detailContainer.style.display = 'none';
                listWrap.style.display = 'block';
            });

            // Change State -> Load City    
            stateSelect.addEventListener('change', function() {
                const selectedState = this.value;
                
                citySelect.innerHTML = '<option value="">City</option>';
                
                if (selectedState) {
                    const filteredCities = stores
                        .filter(s => s.state === selectedState)
                        .map(s => s.city);
                    
                    const uniqueCities = [...new Set(filteredCities)].sort();

                    uniqueCities.forEach(city => {
                        const opt = document.createElement('option');
                        opt.value = city;
                        opt.textContent = city;
                        citySelect.appendChild(opt);
                    });
                }
                
                handleFilter();
            });

            // Change City -> Filter Stores
            citySelect.addEventListener('change', handleFilter);

            // Clicking button Search -> Filter Stores
            searchBtn.addEventListener('click', (e) => {
                e.preventDefault();
                handleFilter();
            });
            
            // Pressing Enter in input -> Filter Stores
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') handleFilter();
            });

            // Initial Render
            initFilters();
            renderStores(stores);
        });
    </script>

    @include('partials.footer')
</x-layout>
