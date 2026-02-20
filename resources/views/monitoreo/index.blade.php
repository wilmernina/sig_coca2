@extends('layouts.admin')

@section('title', 'SIGCOCA | Monitoreo Coca')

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
            min-height: 600px;
        }
        .legend-note {
            font-size: 0.85rem;
            color: #0f6f6c;
        }
        .content-wrapper .content {
            padding: 0;
        }
        .card {
            margin: 0;
            border-radius: 0;
        }
        .layer-panel {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 900;
            background: rgba(25, 32, 42, 0.92);
            color: #fff;
            border-radius: 10px;
            padding: 12px;
            width: 240px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
            font-size: 0.9rem;
        }
        .layer-panel button {
            color: #fff;
        }
        .layer-panel.collapsed {
            width: auto;
            padding: 8px 10px;
        }
        .layer-panel .panel-body {
            margin-top: 8px;
        }
        .layer-panel.collapsed .panel-body {
            display: none;
        }
        .layer-panel .panel-title {
            cursor: pointer;
        }
        .layer-panel.collapsed .panel-title span {
            display: inline;
        }
        .layer-panel.collapsed #btn-toggle-panel {
            display: none;
        }
        .layer-panel h6 {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 8px;
            color: #c7d0e0;
        }
        .layer-panel .section-title {
            margin-top: 10px;
            font-weight: 600;
        }
        .layer-panel .custom-control-label {
            cursor: pointer;
        }
        .layer-panel .btn-group-sm .btn {
            font-size: 0.75rem;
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
            <span class="nav-link">Monitoreo Coca</span>
        </li>
    @endsection

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body p-0 position-relative">
                    <div class="layer-panel">
                        <div class="d-flex justify-content-between align-items-center panel-title">
                            <strong><i class="fas fa-layer-group mr-2"></i><span>Capas</span></strong>
                            <button class="btn btn-sm btn-outline-light" type="button" id="btn-toggle-panel">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                        <div class="panel-body">
                        <div class="section-title">Mapas Base:</div>
                        <div class="custom-control custom-radio">
                            <input class="custom-control-input" type="radio" name="baseMap" id="base-osm" checked>
                            <label class="custom-control-label" for="base-osm">OpenStreetMap</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input class="custom-control-input" type="radio" name="baseMap" id="base-sat">
                            <label class="custom-control-label" for="base-sat">Satelite</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input class="custom-control-input" type="radio" name="baseMap" id="base-dark">
                            <label class="custom-control-label" for="base-dark">Oscuro</label>
                        </div>
                        <hr class="bg-secondary my-2">
                        <div class="section-title">Capas Adicionales:</div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-yungas" checked>
                            <label class="custom-control-label" for="lyr-yungas">CAMP YUNGAS</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-chapare" checked>
                            <label class="custom-control-label" for="lyr-chapare">CAMP CHAPARE</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-udey">
                            <label class="custom-control-label" for="lyr-udey">ER UDESY 2025</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-udestro">
                            <label class="custom-control-label" for="lyr-udestro">ER UDESTRO 2025</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-ylpz" checked>
                            <label class="custom-control-label" for="lyr-ylpz">COCA 2024 YLPZ</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-tcbba">
                            <label class="custom-control-label" for="lyr-tcbba">COCA 2024 TCBBA</label>
                        </div>
                        </div>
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
        const wmsUrl = 'https://sig-vds.mingobierno.gob.bo/ows/?MAP=/projects/service_test.qgz';
        const centerBolivia = [-16.2902, -63.5887];

        const map = L.map('map', {
            zoomControl: true
        }).setView(centerBolivia, 6);

        map.createPane('basePane');
        map.getPane('basePane').style.zIndex = 200;
        map.createPane('overlayPane');
        map.getPane('overlayPane').style.zIndex = 400;

        const baseOSM = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors',
            pane: 'basePane'
        });

        const baseDark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
            pane: 'basePane'
        });

        const baseGoogleSat = L.tileLayer('https://mt1.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            attribution: '&copy; Google',
            pane: 'basePane'
        });

        baseOSM.addTo(map);

        const layers = {
            CAMP_YUNGAS: L.tileLayer.wms(wmsUrl, {
                layers: 'CAMP_YUNGAS',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                pane: 'overlayPane'
            }),
            CAMP_CHAPARE: L.tileLayer.wms(wmsUrl, {
                layers: 'CAMP_CHAPARE',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                pane: 'overlayPane'
            }),
            ER_UDESY_2025_prelim: L.tileLayer.wms(wmsUrl, {
                layers: 'ER_UDESY_2025_prelim',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                pane: 'overlayPane'
            }),
            ER_UDESTRO_2025_prelim: L.tileLayer.wms(wmsUrl, {
                layers: 'ER_UDESTRO_2025_prelim',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                pane: 'overlayPane'
            }),
            COCA_2024_YLPZ_UNODC: L.tileLayer.wms(wmsUrl, {
                layers: 'COCA_2024_YLPZ_UNODC',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                pane: 'overlayPane'
            }),
            COCA_2024_TCBBA_UNODC: L.tileLayer.wms(wmsUrl, {
                layers: 'COCA_2024_TCBBA_UNODC',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                pane: 'overlayPane'
            })
        };

        layers.CAMP_YUNGAS.addTo(map);
        layers.CAMP_CHAPARE.addTo(map);
        layers.COCA_2024_YLPZ_UNODC.addTo(map);

        const overlayMap = {
            yungas: layers.CAMP_YUNGAS,
            chapare: layers.CAMP_CHAPARE,
            udesy: layers.ER_UDESY_2025_prelim,
            udestro: layers.ER_UDESTRO_2025_prelim,
            ylpz: layers.COCA_2024_YLPZ_UNODC,
            tcbba: layers.COCA_2024_TCBBA_UNODC
        };

        L.control.scale({ imperial: false, maxWidth: 200 }).addTo(map);

        const recenterControl = L.control({ position: 'topleft' });
        recenterControl.onAdd = function () {
            const button = L.DomUtil.create('button', 'btn btn-sm btn-info');
            button.type = 'button';
            button.title = 'Centrar Bolivia';
            button.style.margin = '8px';
            button.innerHTML = '<i class="fas fa-crosshairs"></i>';
            L.DomEvent.on(button, 'click', function (e) {
                L.DomEvent.stopPropagation(e);
                map.setView(centerBolivia, 6, { animate: true });
            });
            return button;
        };
        recenterControl.addTo(map);

        document.getElementById('base-osm').addEventListener('change', () => {
            map.addLayer(baseOSM);
            map.removeLayer(baseGoogleSat);
            map.removeLayer(baseDark);
        });
        document.getElementById('base-sat').addEventListener('change', () => {
            map.addLayer(baseGoogleSat);
            map.removeLayer(baseOSM);
            map.removeLayer(baseDark);
        });
        document.getElementById('base-dark').addEventListener('change', () => {
            map.addLayer(baseDark);
            map.removeLayer(baseOSM);
            map.removeLayer(baseGoogleSat);
        });

        const toggleLayer = (id, layer) => {
            const el = document.getElementById(id);
            const apply = () => {
                if (el.checked) {
                    layer.addTo(map);
                } else {
                    map.removeLayer(layer);
                }
            };
            el.addEventListener('change', apply);
            apply();
        };

        toggleLayer('lyr-yungas', overlayMap.yungas);
        toggleLayer('lyr-chapare', overlayMap.chapare);
        toggleLayer('lyr-udey', overlayMap.udesy);
        toggleLayer('lyr-udestro', overlayMap.udestro);
        toggleLayer('lyr-ylpz', overlayMap.ylpz);
        toggleLayer('lyr-tcbba', overlayMap.tcbba);

        const panel = document.querySelector('.layer-panel');
        L.DomEvent.disableClickPropagation(panel);
        const toggleBtn = document.getElementById('btn-toggle-panel');
        const panelTitle = panel.querySelector('.panel-title');
        let panelOpen = false;

        const updatePanel = () => {
            panel.classList.toggle('collapsed', !panelOpen);
            toggleBtn.innerHTML = panelOpen ? '<i class="fas fa-chevron-up"></i>' : '<i class="fas fa-chevron-down"></i>';
        };

        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            panelOpen = !panelOpen;
            updatePanel();
        });

        panelTitle.addEventListener('click', (e) => {
            e.stopPropagation();
            panelOpen = !panelOpen;
            updatePanel();
        });

        updatePanel();
    </script>
@endpush
