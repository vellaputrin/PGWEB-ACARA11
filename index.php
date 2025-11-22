<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>WebGIS Sleman</title>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        overflow: hidden;
    }

    /* ===========================
        TOP BAR
    ============================ */
    .top-bar {
        display: none;
    }

    /* ===========================
        MAP
    ============================ */
    #map {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1;
    }

    /* ===========================
        CONTROL PANEL (TOP RIGHT)
    ============================ */
    .control-panel {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 180px;
        background: white;
        border: 2px solid rgba(0,0,0,0.2);
        border-radius: 4px;
        z-index: 10;
        font-size: 12px;
    }

    .control-header {
        padding: 10px;
        background: #f5f5f5;
        border-bottom: 1px solid #ddd;
        font-weight: bold;
    }

    .control-section {
        padding: 10px;
        border-bottom: 1px solid #eee;
    }

    .control-section:last-child {
        border-bottom: none;
    }

    .control-label {
        font-weight: bold;
        margin-bottom: 8px;
    }

    .basemap-option {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 6px 0;
        cursor: pointer;
        padding: 4px;
        border-radius: 3px;
    }

    .basemap-option:hover {
        background: #f0f0f0;
    }

    .basemap-radio {
        width: 14px;
        height: 14px;
    }

    .layer-item {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 6px 0;
    }

    .layer-checkbox {
        width: 14px;
        height: 14px;
    }

    /* ===========================
        ZOOM CONTROLS
    ============================ */
    .zoom-controls {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .zoom-btn {
        width: 30px;
        height: 30px;
        background: white;
        border: 2px solid rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 18px;
        font-weight: bold;
    }

    .zoom-btn:hover {
        background: #f0f0f0;
    }

    /* ===========================
        LEFT LEGEND SIDEBAR
    ============================ */
    .legend-sidebar {
        position: absolute;
        top: 80px;
        left: 10px;
        width: 200px;
        max-height: calc(100vh - 90px);
        background: white;
        border: 2px solid rgba(0,0,0,0.2);
        border-radius: 4px;
        z-index: 10;
        overflow-y: auto;
        font-size: 11px;
    }

    .legend-content {
        padding: 10px;
    }

    .legend-section {
        margin-bottom: 15px;
    }

    .legend-section-title {
        font-weight: bold;
        margin-bottom: 6px;
        font-size: 12px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        margin: 4px 0;
    }

    .legend-color {
        width: 16px;
        height: 10px;
        margin-right: 6px;
        border: 1px solid #999;
        flex-shrink: 0;
    }

    .legend-line {
        width: 16px;
        height: 3px;
        margin-right: 6px;
        flex-shrink: 0;
    }

    /* ===========================
        INFO CARD
    ============================ */
    .info-card {
        position: absolute;
        pointer-events: none;
        padding: 10px 12px;
        background: rgba(0,0,0,0.8);
        color: white;
        border-radius: 4px;
        font-size: 12px;
        line-height: 1.4em;
        z-index: 9999;
        display: none;
        max-width: 300px;
    }

    /* ===========================
        SCROLLBAR
    ============================ */
    .legend-sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .legend-sidebar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .legend-sidebar::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 3px;
    }

    .legend-sidebar::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>
</head>

<body>



<!-- MAP -->
<div id="map"></div>

<!-- ZOOM CONTROLS -->
<div class="zoom-controls">
    <div class="zoom-btn" onclick="map.zoomIn()">+</div>
    <div class="zoom-btn" onclick="map.zoomOut()">−</div>
</div>

<!-- CONTROL PANEL (TOP RIGHT) -->
<div class="control-panel">
    <div class="control-header">
        Control Panel
    </div>
    
    <!-- BASEMAP SELECTION -->
    <div class="control-section">
        <div class="control-label">Basemap</div>
        <div class="basemap-option" onclick="changeBasemap('osm')">
            <input type="radio" name="basemap" class="basemap-radio" id="osm" checked>
            <label for="osm">OpenStreetMap</label>
        </div>
        <div class="basemap-option" onclick="changeBasemap('satellite')">
            <input type="radio" name="basemap" class="basemap-radio" id="satellite">
            <label for="satellite">Satellite</label>
        </div>
        <div class="basemap-option" onclick="changeBasemap('terrain')">
            <input type="radio" name="basemap" class="basemap-radio" id="terrain">
            <label for="terrain">Terrain</label>
        </div>
    </div>
    
    <!-- LAYER TOGGLE -->
    <div class="control-section">
        <div class="control-label">Layers</div>
        <div class="layer-item">
            <input type="checkbox" class="layer-checkbox" id="layerKec" checked>
            <label for="layerKec">Admin Kecamatan</label>
        </div>
        <div class="layer-item">
            <input type="checkbox" class="layer-checkbox" id="layerJalan" checked>
            <label for="layerJalan">Jalan</label>
        </div>
        <div class="layer-item">
            <input type="checkbox" class="layer-checkbox" id="layerPoint" checked>
            <label for="layerPoint">Titik Kecamatan</label>
        </div>
    </div>
</div>

<!-- LEFT LEGEND SIDEBAR -->
<div class="legend-sidebar">
    <div class="legend-content">
        
        <!-- KECAMATAN SECTION -->
        <div class="legend-section">
            <div class="legend-section-title">Admin Kecamatan</div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #A0522D;"></span>
                <span>Berbah</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #FFE4B5;"></span>
                <span>Cangkringan</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #0000FF;"></span>
                <span>Depok</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #8B008B;"></span>
                <span>Gamping</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #00FFFF;"></span>
                <span>Godean</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #8B4513;"></span>
                <span>Kalasan</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #90EE90;"></span>
                <span>Minggir</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #FF0000;"></span>
                <span>Mlati</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #FFFFE0;"></span>
                <span>Moyudan</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #FF69B4;"></span>
                <span>Ngaglik</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #9370DB;"></span>
                <span>Ngemplak</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #87CEEB;"></span>
                <span>Pakem</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #FFB6C1;"></span>
                <span>Prambanan</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #FFFF00;"></span>
                <span>Seyegan</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #4B0082;"></span>
                <span>Sleman</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #D2B48C;"></span>
                <span>Tempel</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-color" style="background: #00FF00;"></span>
                <span>Turi</span>
            </div>
        </div>

        <!-- JALAN SECTION -->
        <div class="legend-section">
            <div class="legend-section-title">Jalan Sleman</div>
            
            <div class="legend-item">
                <span class="legend-line" style="background: #FFB6C1;"></span>
                <span>Jalan Arteri</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-line" style="background: #DEB887;"></span>
                <span>Jalan Kereta Api</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-line" style="background: #FF6347;"></span>
                <span>Jalan Kolektor</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-line" style="background: #90EE90;"></span>
                <span>Jalan Lain</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-line" style="background: #00CED1;"></span>
                <span>Jalan Lokal</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-line" style="background: #9370DB;"></span>
                <span>Jalan Setapak</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-line" style="background: #FF69B4;"></span>
                <span>Jalan Titian</span>
            </div>
            
            <div class="legend-item">
                <span class="legend-line" style="background: #FFD700;"></span>
                <span>Jembatan</span>
            </div>
        </div>
        <!-- TITIK LOKASI -->
        <div class="legend-section">
            <div class="legend-section-title">Titik Kecamatan</div>

            <div class="legend-item">
                <span class="legend-color" style="background: red; width:10px; height:10px; border-radius:50%;"></span>
                <span>Lokasi Titik</span>
            </div>
        </div>
    </div>
</div>

<!-- INFO CARD -->
<div id="infoCard" class="info-card"></div>

<script>
// ======================
// INIT MAP
// ======================
var map = L.map("map", {
    zoomControl: false
}).setView([-7.677567, 110.406899], 11);

// ======================
// BASEMAP LAYERS
// ======================
var osmLayer = L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: '© OpenStreetMap'
}).addTo(map);

var satelliteLayer = L.tileLayer("https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}", {
    attribution: '© Esri'
});

var terrainLayer = L.tileLayer("https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}", {
    attribution: '© Esri'
});

var currentBasemap = osmLayer;

// ======================
// WMS LAYERS
// ======================
var admLayer = L.tileLayer.wms("http://localhost:8080/geoserver/wms", {
    layers: "PG_WEB:Sleman_Admin_Kec",
    format: "image/png",
    transparent: true
}).addTo(map);

var jalanLayer = L.tileLayer.wms("http://localhost:8080/geoserver/wms", {
    layers: "PG_WEB:Jalan_SL",
    format: "image/png",
    transparent: true
}).addTo(map);

var pointLayer = L.tileLayer.wms("http://localhost:8080/geoserver/wms", {
    layers: "PG_WEB:data_kecamatan_view",
    format: "image/png",
    transparent: true
});


// ======================
// BASEMAP CHANGE FUNCTION
// ======================
function changeBasemap(type) {
    map.removeLayer(currentBasemap);
    
    if (type === 'osm') {
        currentBasemap = osmLayer;
        document.getElementById('osm').checked = true;
    } else if (type === 'satellite') {
        currentBasemap = satelliteLayer;
        document.getElementById('satellite').checked = true;
    } else if (type === 'terrain') {
        currentBasemap = terrainLayer;
        document.getElementById('terrain').checked = true;
    }
    
    map.addLayer(currentBasemap);
    
    // Pastikan layer WMS tetap di atas
    admLayer.bringToFront();
    jalanLayer.bringToFront();
}

// ======================
// LAYER TOGGLE
// ======================
document.getElementById("layerKec").addEventListener("change", function(e) {
    if (e.target.checked) {
        map.addLayer(admLayer);
    } else {
        map.removeLayer(admLayer);
    }
});

document.getElementById("layerJalan").addEventListener("change", function(e) {
    if (e.target.checked) {
        map.addLayer(jalanLayer);
    } else {
        map.removeLayer(jalanLayer);
    }
});

document.getElementById("layerPoint").addEventListener("change", function(e) {
    if (e.target.checked) {
        map.addLayer(pointLayer);
        pointLayer.bringToFront();
    } else {
        map.removeLayer(pointLayer);
    }
});

// ======================
// INFO CARD FOLLOW CURSOR
// ======================
var infoCard = document.getElementById("infoCard");

map.on("mousemove", function(e){
    infoCard.style.left = (e.originalEvent.clientX + 15) + "px";
    infoCard.style.top  = (e.originalEvent.clientY + 15) + "px";
});

// ======================
// CLICK = GetFeatureInfo
// ======================
map.on("click", function(e){

    var size = map.getSize();
    var bounds = map.getBounds();
    var sw = bounds.getSouthWest();
    var ne = bounds.getNorthEast();
    var bbox = `${sw.lng},${sw.lat},${ne.lng},${ne.lat}`;

    var x = Math.floor(map.latLngToContainerPoint(e.latlng).x);
    var y = Math.floor(map.latLngToContainerPoint(e.latlng).y);

    var url =
        "http://localhost:8080/geoserver/wms" +
        "?SERVICE=WMS" +
        "&VERSION=1.1.1" +
        "&REQUEST=GetFeatureInfo" +
        "&FORMAT=image/png" +
        "&TRANSPARENT=true" +
        "&QUERY_LAYERS=PG_WEB:Sleman_Admin_Kec" +
        "&LAYERS=PG_WEB:Sleman_Admin_Kec" +
        "&INFO_FORMAT=application/json" +
        "&FEATURE_COUNT=5" +
        `&X=${x}` +
        `&Y=${y}` +
        `&WIDTH=${size.x}` +
        `&HEIGHT=${size.y}` +
        "&SRS=EPSG:4326" +
        `&BBOX=${bbox}`;

    fetch(url)
    .then(r => r.json())
    .then(data => {
        infoCard.style.display = "block";

        if (!data.features || data.features.length === 0) {
            infoCard.innerHTML = "<b>Feature Info</b><br>Tidak ada data.";
            return;
        }

        let props = data.features[0].properties;
        let html = "<b>Feature Info</b><br>";

        for (let k in props) {
            html += `<b>${k}</b>: ${props[k]}<br>`;
        }

        infoCard.innerHTML = html;
    })
    .catch(() => {
        infoCard.style.display = "block";
        infoCard.innerHTML = "<b>Feature Info</b><br>Error mengambil data.";
    });
});
</script>

</body>
</html>