(function () {
  'use strict';

  var mapElement = document.getElementById('contactMap');
  if (!mapElement) return;

  var latitude = Number(mapElement.dataset.latitude);
  var longitude = Number(mapElement.dataset.longitude);

  if (
    !Number.isFinite(latitude) ||
    !Number.isFinite(longitude) ||
    latitude < -90 ||
    latitude > 90 ||
    longitude < -180 ||
    longitude > 180
  ) {
    mapElement.classList.add('map-error');
    mapElement.textContent = 'Koordinat peta tidak valid. Periksa pengaturan lokasi di halaman operator.';
    return;
  }

  if (typeof L === 'undefined') {
    mapElement.classList.add('map-error');
    mapElement.textContent = 'Peta tidak dapat dimuat. Periksa koneksi internet Anda.';
    return;
  }

  var map = L.map(mapElement).setView([latitude, longitude], 16);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
  }).addTo(map);

  L.marker([latitude, longitude]).addTo(map).bindPopup('TK Pembina');
})();
