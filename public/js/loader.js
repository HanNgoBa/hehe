(function () {
    const scriptTag = document.querySelector('script[src*="loader.js"]');

    if (!scriptTag) {
        return;
    }

    const scriptUrl = new URL(scriptTag.src);
    const baseUrl = scriptUrl.origin;

    const widget = document.getElementById('sl-widget');

    const apiKey = (widget && widget.getAttribute('data-key')) || scriptTag.getAttribute('data-key');

    const linkStore = document.createElement('link');
    const linkLeaflet = document.createElement('link');
    const scriptStore = document.createElement('script');
    const scriptLeaflet = document.createElement('script');

    linkLeaflet.rel = 'stylesheet';
    linkLeaflet.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
    document.head.appendChild(linkLeaflet);

    linkStore.rel = 'stylesheet';
    linkStore.href = `${baseUrl}/css/store-locator.css`;
    document.head.appendChild(linkStore);

    scriptLeaflet.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
    document.body.appendChild(scriptLeaflet);

    scriptStore.src = `${baseUrl}/js/store-locator.js`;
    document.body.appendChild(scriptStore);

    if (widget && apiKey) {
        const apiUrl = `${baseUrl}/embed-sl?key=${apiKey}`;
        const storesUrl = `${baseUrl}/stores?key=${apiKey}`;

        Promise.all([
            fetch(apiUrl).then(res => res.json()),
            fetch(storesUrl).then(res => res.json()),
        ])
        .then(([apiData, storesData]) => {
            if(apiData.status === 'success') {
                widget.innerHTML = apiData.html;

                const readyEvent = new CustomEvent('store-locator-ready', {
                    detail: { 
                        baseUrl: baseUrl,
                        stores: storesData,
                        map_settings: apiData.map_settings,
                    }
                });
                window.dispatchEvent(readyEvent);
            } else {
                widget.innerHTML = `<p>Authentication error or data not found!</p>`;
            }
        })
        .catch(err => {
            console.error("Connection error:", err);
            widget.innerHTML = `<p>Unable to connect to the server.</p>`;
        });
    } else {
        console.warn("ID tag 'sl-widget' not found, or API Key is missing.");
    }
})();