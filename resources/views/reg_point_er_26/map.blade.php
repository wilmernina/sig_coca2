<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa Registros ER-26</title>
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    />
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3ee;
            color: #233126;
        }

        .page {
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .panel {
            background: #fff;
            border: 1px solid #d7e1d6;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 8px 20px rgba(27, 57, 31, 0.05);
        }

        .meta {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .chip {
            background: #e8f4eb;
            color: #1e6a39;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 14px;
            font-weight: 600;
        }

        #map {
            width: 100%;
            height: 70vh;
            border-radius: 12px;
            border: 1px solid #d7e1d6;
        }

        .legend {
            margin-top: 16px;
            font-size: 14px;
            color: #516055;
        }

        .btn {
            border: 0;
            border-radius: 8px;
            padding: 10px 14px;
            background: #1e8e4e;
            color: white;
            cursor: pointer;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <div>
                <h1>Mapa local de registros ER-26</h1>
                <div>Visualiza los puntos guardados en tu PostgreSQL local.</div>
            </div>
            <button class="btn" id="btn-refresh">Actualizar puntos</button>
        </div>

        <div class="panel">
            <div class="meta">
                <div class="chip">Fuente: PostgreSQL local</div>
                <div class="chip">Ruta: {{ route('reg-point-er-26.geojson') }}</div>
            </div>
            <div id="map"></div>
            <div class="legend" id="status">Cargando registros...</div>
        </div>
    </div>

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
    ></script>
    <script>
        const map = L.map('map').setView([-16.5, -68.15], 6);
        const statusEl = document.getElementById('status');
        let dataLayer = null;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 20,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        function pointColor(tipo) {
            if (tipo === 'Reconocimiento') {
                return '#6c757d';
            }
            return '#1976e8';
        }

        function popupContent(properties) {
            return `
                <strong>ID:</strong> ${properties.id}<br>
                <strong>Usuario:</strong> ${properties.usuario ?? ''}<br>
                <strong>Tipo:</strong> ${properties.tipo ?? ''}<br>
                <strong>GGTTA:</strong> ${properties.ggtt ?? ''}<br>
                <strong>X:</strong> ${properties.x ?? ''}<br>
                <strong>Y:</strong> ${properties.y ?? ''}<br>
                <strong>Fecha:</strong> ${properties.created_at ?? ''}
            `;
        }

        async function loadPoints() {
            statusEl.textContent = 'Cargando registros...';

            try {
                const response = await fetch(`{{ route('reg-point-er-26.geojson') }}`);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const geojson = await response.json();

                if (dataLayer) {
                    map.removeLayer(dataLayer);
                }

                dataLayer = L.geoJSON(geojson, {
                    pointToLayer: (feature, latlng) => L.circleMarker(latlng, {
                        radius: 7,
                        color: '#ffffff',
                        weight: 1.5,
                        fillColor: pointColor(feature.properties?.tipo),
                        fillOpacity: 0.9,
                    }),
                    onEachFeature: (feature, layer) => {
                        layer.bindPopup(popupContent(feature.properties || {}));
                    }
                }).addTo(map);

                const bounds = dataLayer.getBounds();
                if (bounds.isValid()) {
                    map.fitBounds(bounds.pad(0.2));
                }

                statusEl.textContent = `Registros cargados: ${geojson.features?.length ?? 0}`;
            } catch (error) {
                console.error(error);
                statusEl.textContent = 'No se pudieron cargar los registros del mapa local.';
            }
        }

        document.getElementById('btn-refresh').addEventListener('click', loadPoints);
        loadPoints();
    </script>
</body>
</html>
