var ContactMap = (function () {

    var GAMEZONE_COORDS = [9.932542, -84.079578];
    var ZOOM_LEVEL = 14;

    function init() {
        var mapElement = document.getElementById("gamezone-map");

        if (!mapElement) {
            return;
        }

        var gameZoneMap = L.map("gamezone-map").setView(GAMEZONE_COORDS, ZOOM_LEVEL);

        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            maxZoom: 19,
            attribution: "&copy; OpenStreetMap contributors"
        }).addTo(gameZoneMap);

        L.marker(GAMEZONE_COORDS)
            .addTo(gameZoneMap)
            .bindPopup("<strong>GameZone</strong><br>San José, Costa Rica")
            .openPopup();

        gameZoneMap.scrollWheelZoom.disable();
    }

    return { init: init };

})();

document.addEventListener("DOMContentLoaded", function () {
    ContactMap.init();
});