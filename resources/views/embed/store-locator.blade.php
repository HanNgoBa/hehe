<div class="sl-container">
    <div id="sl-infor">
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
    <div id="sl-map"></div>
</div>