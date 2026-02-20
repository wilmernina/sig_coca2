@extends('layouts.admin')

@section('title', 'SIGCOCA | Control Coca Tropico')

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
            <span class="nav-link">Control Coca Tropico</span>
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
                            <input class="custom-control-input" type="checkbox" id="lyr-camp-chapare" checked>
                            <label class="custom-control-label" for="lyr-camp-chapare">CAMP CHAPARE</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-cc24">
                            <label class="custom-control-label" for="lyr-cc24">CC 24 TCBBA</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-er21">
                            <label class="custom-control-label" for="lyr-er21">ER 21 UDESTRO</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-er22">
                            <label class="custom-control-label" for="lyr-er22">ER 22 UDESTRO</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-er23">
                            <label class="custom-control-label" for="lyr-er23">ER 23 UDESTRO</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-er24">
                            <label class="custom-control-label" for="lyr-er24">ER 24 UDESTRO 07022025</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-er25">
                            <label class="custom-control-label" for="lyr-er25">ER 25 UDESTRO PREL</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-tcbba-federacion" checked>
                            <label class="custom-control-label" for="lyr-tcbba-federacion">TCBBA FEDERACION</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-tcbba-centrales">
                            <label class="custom-control-label" for="lyr-tcbba-centrales">TCBBA CENTRALES</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-tcbba-sindicatos">
                            <label class="custom-control-label" for="lyr-tcbba-sindicatos">TCBBA SINDICATOS</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input class="custom-control-input" type="checkbox" id="lyr-tcbba-cober25" checked>
                            <label class="custom-control-label" for="lyr-tcbba-cober25">TCBBA COBER 25</label>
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
        const wmsUrl = 'https://sig-vds.mingobierno.gob.bo/gisserver/?MAP=/projects/service_test.qgz';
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
            camp_chapare: L.tileLayer.wms(wmsUrl, {
                layers: 'camp_chapare',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            }),
            cc_24_tcbba: L.tileLayer.wms(wmsUrl, {
                layers: 'cc_24_tcbba',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            }),
            er_21_udestro: L.tileLayer.wms(wmsUrl, {
                layers: 'er_21_udestro',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            }),
            er_22_udestro: L.tileLayer.wms(wmsUrl, {
                layers: 'er_22_udestro',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            }),
            er_23_udestro: L.tileLayer.wms(wmsUrl, {
                layers: 'er_23_udestro',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            }),
            er_24_udestro_07022025: L.tileLayer.wms(wmsUrl, {
                layers: 'er_24_udestro_07022025',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            }),
            er_25_udestro_prel: L.tileLayer.wms(wmsUrl, {
                layers: 'er_25_udestro_prel',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            }),
            tcbba_federacion: L.tileLayer.wms(wmsUrl, {
                layers: 'tcbba_federacion',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            }),
            tcbba_centrales: L.tileLayer.wms(wmsUrl, {
                layers: 'tcbba_centrales',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            }),
            tcbba_sindicatos: L.tileLayer.wms(wmsUrl, {
                layers: 'tcbba_sindicatos',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            }),
            tcbba_cober25: L.tileLayer.wms(wmsUrl, {
                layers: 'tcbba_cober25',
                format: 'image/png',
                transparent: true,
                version: '1.3.0',
                crs: L.CRS.EPSG4326,
                pane: 'overlayPane'
            })
        };

        layers.camp_chapare.addTo(map);
        layers.tcbba_federacion.addTo(map);
        layers.tcbba_cober25.addTo(map);

        const overlayMap = {
            campChapare: layers.camp_chapare,
            cc24: layers.cc_24_tcbba,
            er21: layers.er_21_udestro,
            er22: layers.er_22_udestro,
            er23: layers.er_23_udestro,
            er24: layers.er_24_udestro_07022025,
            er25: layers.er_25_udestro_prel,
            tcbbaFederacion: layers.tcbba_federacion,
            tcbbaCentrales: layers.tcbba_centrales,
            tcbbaSindicatos: layers.tcbba_sindicatos,
            tcbbaCober25: layers.tcbba_cober25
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

        toggleLayer('lyr-camp-chapare', overlayMap.campChapare);
        toggleLayer('lyr-cc24', overlayMap.cc24);
        toggleLayer('lyr-er21', overlayMap.er21);
        toggleLayer('lyr-er22', overlayMap.er22);
        toggleLayer('lyr-er23', overlayMap.er23);
        toggleLayer('lyr-er24', overlayMap.er24);
        toggleLayer('lyr-er25', overlayMap.er25);
        toggleLayer('lyr-tcbba-federacion', overlayMap.tcbbaFederacion);
        toggleLayer('lyr-tcbba-centrales', overlayMap.tcbbaCentrales);
        toggleLayer('lyr-tcbba-sindicatos', overlayMap.tcbbaSindicatos);
        toggleLayer('lyr-tcbba-cober25', overlayMap.tcbbaCober25);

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

        const fitToLayer = async () => {
            try {
                const response = await fetch(`{{ url('/wms/capabilities') }}?layer=tcbba_cober25`);
                if (!response.ok) {
                    return;
                }
                const data = await response.json();
                if (data?.south === undefined || data?.west === undefined || data?.north === undefined || data?.east === undefined) {
                    return;
                }
                const bounds = L.latLngBounds(
                    [data.south, data.west],
                    [data.north, data.east]
                );
                map.fitBounds(bounds, { padding: [20, 20] });
            } catch (err) {
                console.error('Fit bounds error', err);
            }
        };
        fitToLayer();

        const formatCampHtml = (html) => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const rows = Array.from(doc.querySelectorAll('table tr'));
            if (!rows.length) {
                return html;
            }

            const allowedOrder = [
                'ggtt',
                'x',
                'y',
                'cuadros',
                'soldados'
            ];
            const labels = {
                ggtt: 'GGTT',
                x: 'X',
                y: 'Y',
                cuadros: 'Cuadros',
                soldados: 'Soldados'
            };
            const normalizeKey = (raw) => {
                return raw
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .replace(/\s+/g, '_')
                    .replace(/[^a-z0-9_]/g, '');
            };

            const values = {};
            rows.forEach((row) => {
                const cells = row.querySelectorAll('th,td');
                if (cells.length < 2) {
                    return;
                }
                const key = normalizeKey(cells[0].textContent.trim());
                const value = cells[1].textContent.trim();
                if (allowedOrder.includes(key)) {
                    values[key] = value;
                }
            });

            if (Object.keys(values).length === 0) {
                return html;
            }

            const body = allowedOrder.map((key) => {
                const value = values[key] ?? '';
                return `<tr><th style="text-align:left;padding:4px 8px 4px 0;">${labels[key] ?? key}</th><td style="padding:4px 0;">${value}</td></tr>`;
            }).join('');

            return `<table style="font-size:0.85rem;">${body}</table>`;
        };

        const getFeatureInfoUrl = (latlng) => {
            const size = map.getSize();
            const bounds = map.getBounds();
            const sw = bounds.getSouthWest();
            const ne = bounds.getNorthEast();
            const point = map.latLngToContainerPoint(latlng, map.getZoom());

            const params = {
                layer: 'camp_chapare',
                crs: 'EPSG:4326',
                bbox: `${sw.lat},${sw.lng},${ne.lat},${ne.lng}`,
                width: size.x,
                height: size.y,
                i: Math.round(point.x),
                j: Math.round(point.y)
            };

            const query = Object.keys(params)
                .map((k) => `${encodeURIComponent(k)}=${encodeURIComponent(params[k])}`)
                .join('&');
            return `{{ url('/wms/feature-info') }}?${query}`;
        };

        map.on('click', async (e) => {
            if (!map.hasLayer(layers.camp_chapare)) {
                return;
            }

            const url = getFeatureInfoUrl(e.latlng);
            try {
                const response = await fetch(url);
                const html = await response.text();
                if (!response.ok) {
                    L.popup()
                        .setLatLng(e.latlng)
                        .setContent(`<div><strong>Error ${response.status}</strong><br><small>${response.statusText}</small></div>`)
                        .openOn(map);
                    return;
                }
                if (!html) {
                    L.popup()
                        .setLatLng(e.latlng)
                        .setContent('<div><strong>Sin datos</strong></div>')
                        .openOn(map);
                    return;
                }
                L.popup()
                    .setLatLng(e.latlng)
                    .setContent(formatCampHtml(html))
                    .openOn(map);
            } catch (err) {
                L.popup()
                    .setLatLng(e.latlng)
                    .setContent('<div><strong>Error al consultar</strong></div>')
                    .openOn(map);
                console.error('GetFeatureInfo error', err);
            }
        });
    </script>
@endpush
