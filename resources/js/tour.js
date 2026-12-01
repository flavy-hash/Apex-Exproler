// Tour detail page (resources/views/tours/show.blade.php): route map + itinerary controls.

/* Route map with numbered stops and a dashed line between them. Leaflet is only
   downloaded on pages that have a map. */
async function initRouteMaps() {
    const maps = document.querySelectorAll('[data-route-map]');
    if (!maps.length) return;

    const [{ default: L }] = await Promise.all([import('leaflet'), import('leaflet/dist/leaflet.css')]);

    maps.forEach((el) => {
        let stops = [];
        try {
            stops = JSON.parse(el.dataset.stops || '[]');
        } catch {
            return;
        }
        if (!stops.length) return;

        const map = L.map(el, {
            scrollWheelZoom: false, // don't hijack page scrolling
            zoomControl: true,
            attributionControl: true,
        });

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        }).addTo(map);

        const points = stops.map((s) => [s.lat, s.lng]);

        if (points.length > 1) {
            L.polyline(points, { color: '#06402b', weight: 7, opacity: 0.15 }).addTo(map);
            L.polyline(points, { color: '#f28a0c', weight: 3, dashArray: '8 8' }).addTo(map);
        }

        stops.forEach((stop, i) => {
            const icon = L.divIcon({
                className: 'ax-map-pin',
                html: `<span>${i + 1}</span>`,
                iconSize: [32, 32],
                iconAnchor: [16, 16],
                popupAnchor: [0, -16],
            });
            const label = document.createElement('div');
            label.innerHTML = '<strong></strong><br><span></span>';
            label.querySelector('strong').textContent = stop.label;
            label.querySelector('span').textContent = stop.name;

            L.marker([stop.lat, stop.lng], { icon, title: `${stop.label}: ${stop.name}` })
                .addTo(map)
                .bindPopup(label);
        });

        if (points.length === 1) map.setView(points[0], 10);
        else map.fitBounds(L.latLngBounds(points), { padding: [36, 36], maxZoom: 12 });

        // The map may be laid out before fonts/images settle; recalc its size once visible.
        new ResizeObserver(() => map.invalidateSize()).observe(el);
    });
}

/* "Expand all / Collapse all" for the day-by-day itinerary. */
function initItineraryToggle() {
    document.querySelectorAll('[data-itinerary-toggle]').forEach((btn) => {
        const list = document.querySelector('[data-itinerary]');
        if (!list) return;
        const days = [...list.querySelectorAll('details')];

        const sync = () => {
            btn.textContent = days.every((d) => d.open) ? 'Collapse all' : 'Expand all';
        };

        btn.addEventListener('click', () => {
            const open = !days.every((d) => d.open);
            days.forEach((d) => { d.open = open; });
            sync();
        });
        days.forEach((d) => d.addEventListener('toggle', sync));
        sync();
    });
}

export function initTour() {
    initRouteMaps();
    initItineraryToggle();
}
