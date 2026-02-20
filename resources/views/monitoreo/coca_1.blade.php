@extends('layouts.admin')

@section('title', 'SIGCOCA | Monitoreo coca_1')

@push('styles')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >
    <style>
        #map {
            height: calc(100vh - 120px);
            min-height: 620px;
        }
        .content-wrapper .content {
            padding: 0;
        }
        .card {
            margin: 0;
            border-radius: 0;
        }
        .scale-panel {
            position: absolute;
            top: 18px;
            right: 18px;
            z-index: 900;
            background: rgba(15, 23, 42, 0.9);
            color: #fff;
            border-radius: 10px;
            width: 320px;
            max-width: calc(100% - 36px);
            padding: 12px;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
            font-size: 0.86rem;
            line-height: 1.35;
        }
        .scale-panel h6 {
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin: 0 0 8px;
            color: #bfdbfe;
        }
        .scale-panel ul {
            margin: 0;
            padding-left: 18px;
        }
        .scale-panel .current-scale {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 600;
            color: #fde68a;
        }
    </style>
@endpush

@section('content')
    @section('navbar-left')
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ url('/') }}" class="nav-link">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <span class="nav-link text-muted">/</span>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <span class="nav-link">Monitoreo coca_1</span>
        </li>
    @endsection

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body p-0 position-relative">
                    <div class="scale-panel">
                        <h6>Rangos de visualizacion</h6>
                        <ul>
                            <li><strong>tcbba_federacion</strong>: 100 km a 20 km</li>
                            <li><strong>tcbba_centrales</strong>: 30 km a 3 km</li>
                            <li><strong>tcbba_sindicatos</strong>: 5 km a 800 m</li>
                            <li><strong>cc_24_tcbba</strong>: 3 km a 40 m</li>
                        </ul>
                        <div id="current-scale" class="current-scale">Escala actual: --</div>
                    </div>
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
    ></script>
    <script>
        const qgisWmsUrl = 'https://sig-vds.mingobierno.gob.bo/gisserver/?MAP=/projects/service_test.qgz';
        const boliviaCenter = [-16.6, -65.5];
        const scaleLabelEl = document.getElementById('current-scale');

        const map = L.map('map', { zoomControl: true }).setView(boliviaCenter, 8);

        const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        });
        osm.addTo(map);

        const createLayer = (name) => L.tileLayer.wms(qgisWmsUrl, {
            layers: name,
            format: 'image/png',
            transparent: true,
            version: '1.3.0'
        });

        const layerRules = [
            { key: 'tcbba_federacion', fromKm: 100, toKm: 20, layer: createLayer('tcbba_federacion') },
            { key: 'tcbba_centrales', fromKm: 30, toKm: 3, layer: createLayer('tcbba_centrales') },
            { key: 'tcbba_sindicatos', fromKm: 5, toKm: 0.8, layer: createLayer('tcbba_sindicatos') },
            { key: 'cc_24_tcbba', fromKm: 3, toKm: 0.04, layer: createLayer('cc_24_tcbba') }
        ];

        const getRoundNum = (num) => {
            const pow10 = Math.pow(10, (`${Math.floor(num)}`).length - 1);
            let d = num / pow10;
            d = d >= 10 ? 10 : d >= 5 ? 5 : d >= 3 ? 3 : d >= 2 ? 2 : 1;
            return pow10 * d;
        };

        const referenceScaleKm = () => {
            const size = map.getSize();
            const midY = size.y / 2;
            const maxWidthPx = 220;
            const left = map.containerPointToLatLng([0, midY]);
            const right = map.containerPointToLatLng([maxWidthPx, midY]);
            const meters = map.distance(left, right);
            const roundedMeters = getRoundNum(meters);
            return roundedMeters / 1000;
        };

        const formatDistance = (km) => {
            if (km < 1) {
                return `${Math.round(km * 1000)} m`;
            }
            return `${km.toFixed(2)} km`;
        };

        const updateVisibilityByScale = () => {
            const scaleKm = referenceScaleKm();
            scaleLabelEl.textContent = `Escala actual (barra): ${formatDistance(scaleKm)}`;

            layerRules.forEach((rule) => {
                const shouldShow = scaleKm <= rule.fromKm && scaleKm > rule.toKm;
                const isOnMap = map.hasLayer(rule.layer);

                if (shouldShow && !isOnMap) {
                    rule.layer.addTo(map);
                } else if (!shouldShow && isOnMap) {
                    map.removeLayer(rule.layer);
                }
            });
        };

        map.on('zoomend moveend resize', updateVisibilityByScale);
        L.control.scale({ imperial: false, maxWidth: 220 }).addTo(map);
        updateVisibilityByScale();
    </script>
@endpush
