window.addEventListener('store-locator-ready', function(e) {
    const searchBtn = document.querySelector('.sl-search__button');
    const searchInput = document.querySelector('.sl-search__input');
    const stateSelect = document.querySelector('select[name="states"]');
    const citySelect = document.querySelector('select[name="cities"]');


    const listWrap = document.querySelector('#sl-list-wrap');
    const detailContainer = document.querySelector('#sl-detail');
    const detailContent = document.querySelector('#sl-detail .sl-detail__content');
    const backBtn = document.querySelector('#sl-detail .sl-detail__btn');

    const baseUrl = e.detail.baseUrl;
    const stores = e.detail.stores;
    const map_settings= e.detail.map_settings;

    const defaultImg = `${baseUrl}/images/store-default.png`;

    // View default
    const viewMapDefault = { 
        latitude: map_settings.map_lat || 15.8, 
        longitude: map_settings.map_lng || 108.2, 
        zoom: map_settings.map_zoom || 6
    };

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
            map.setView([viewMapDefault.latitude, viewMapDefault.longitude], viewMapDefault.zoom);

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
            // Automatically zoom to fit the stores. 
            // map.fitBounds(markerGroup.getBounds().pad(0.2));

            map.setView([viewMapDefault.latitude, viewMapDefault.longitude], viewMapDefault.zoom);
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