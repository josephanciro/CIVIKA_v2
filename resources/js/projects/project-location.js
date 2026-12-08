import L from 'leaflet';

// wait for html to be loaded before running the code
document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('map'); // gets the container for map

    if(!mapElement)return; // stops the code if mapElement is missing


    // prepare a map board on mapElement then set coordinates
    const map = L.map(mapElement).setView([7.1907, 125.4553], 12);

    // create a tile layer with this map images 
    // z = zoom level, x = horizontal position, y = vertical position
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy, <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map); // this line adds it to the map board which is map

    const projects = [];
    let selectedMarker = null;
    const get = id => document.getElementById(id);
    const filter = () => get('mapFilter').value;
    
        map.on('click', event => {
            const {lat, lng} = event.latlng;
            get('latitude').value = lat.toFixed(6);
            get('longitude').value = lng.toFixed(6);
            if (selectedMarker) map.removeLayer(selectedMarker);
            selectedMarker = L.marker([lat, lng]).addTo(map).bindPopup('Selected project location').openPopup();
        });
});