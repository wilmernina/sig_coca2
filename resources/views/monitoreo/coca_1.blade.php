@extends('layouts.admin')

@section('title', 'SIGCOCA | Monitoreo coca_1_YLPZ')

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
            display: none;
        }
        .leaflet-control-home, .leaflet-control-gps, .leaflet-control-register, .leaflet-control-clear {
            background: #fff;
            width: 30px;
            height: 30px;
            line-height: 30px;
            text-align: center;
            cursor: pointer;
            border-radius: 4px;
            box-shadow: 0 1px 5px rgba(0,0,0,0.4);
            font-size: 16px;
            color: #333;
            margin-bottom: 5px !important;
        }
        .leaflet-control-home:hover, .leaflet-control-gps:hover, .leaflet-control-register:hover, .leaflet-control-clear:hover {
            background: #f4f4f4;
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
            <span class="nav-link">Monitoreo coca_1_YLPZ</span>
        </li>
    @endsection

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body p-0 position-relative">
                    <div class="scale-panel">
                        <h6>Rangos de visualización</h6>
                        <ul>
                            <li><strong>delim_Ylpz</strong>: 100 km a 20 km</li>
                            <li><strong>centrales_caranavi</strong>: 30 km a 3 km</li>
                            <li><strong>centrales_la_asunta</strong>: 30 km a 3 km</li>
                            <li><strong>sindicatos_la_asunta</strong>: 5 km a 2 km</li>
                            <li><strong>sindicatos_caranavi</strong>: 5 km a 500 m</li>
                            <li><strong>cc_24_ylpz</strong>: 3 km a 30 m</li>
                            <li><strong>INRA_ZONA_19</strong>: 1 km a 100 m</li>
                            <li><strong>reg_point_er_26</strong>: 50 km a 100 m</li>
                        </ul>
                        <div id="current-scale" class="current-scale">Escala actual: --</div>
                    </div>
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Registrar Datos -->
    <div class="modal fade" id="modalRegister" tabindex="-1" role="dialog" aria-labelledby="modalRegisterLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document" style="max-width: 400px;">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white py-2">
                    <h5 class="modal-title" id="modalRegisterLabel" style="font-size: 1rem;">REGISTRAR DATOS (YLPZ)</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="formRegisterData">
                        @csrf
                        <div class="card mb-3 border-info">
                            <div class="card-header py-1 bg-info text-white text-center" style="font-size: 0.8rem;">Coordenadas</div>
                            <div class="card-body py-2 px-2">
                                <div class="row no-gutters">
                                    <div class="col-6 pr-1">
                                        <button type="button" class="btn btn-primary btn-block btn-xs" id="btn-modal-gps" style="font-size: 0.7rem;">MI UBICACION</button>
                                    </div>
                                    <div class="col-6 pl-1">
                                        <button type="button" class="btn btn-info btn-block btn-xs" id="btn-modal-map" style="font-size: 0.7rem;">VER EN EL MAPA</button>
                                    </div>
                                </div>
                                <div class="row no-gutters mt-2">
                                    <div class="col-6 pr-1">
                                        <input type="text" class="form-control form-control-sm text-center" name="X" id="reg-x" placeholder="X" readonly required style="font-size: 0.75rem;">
                                    </div>
                                    <div class="col-6 pl-1">
                                        <input type="text" class="form-control form-control-sm text-center" name="Y" id="reg-y" placeholder="Y" readonly required style="font-size: 0.75rem;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3 border-secondary">
                            <div class="card-body py-2">
                                <div class="custom-control custom-radio mb-1">
                                    <input class="custom-control-input" type="radio" name="tipo" id="tipo1" value="Erradicación Racionalización" checked>
                                    <label class="custom-control-label" for="tipo1" style="font-size: 0.85rem;">Erradicación Racionalización</label>
                                </div>
                                <div class="custom-control custom-radio">
                                    <input class="custom-control-input" type="radio" name="tipo" id="tipo2" value="Reconocimiento">
                                    <label class="custom-control-label" for="tipo2" style="font-size: 0.85rem;">Reconocimiento</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label style="font-size: 0.85rem;">CAMPAMENTO - GGTTA:</label>
                            <input type="text" class="form-control form-control-sm" name="ggtt" id="reg-ggtt" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer justify-content-center border-0 py-2">
                    <button type="button" class="btn btn-success btn-sm px-4" id="btn-save-registration">ACEPTAR</button>
                    <button type="button" class="btn btn-danger btn-sm px-4" data-dismiss="modal">CANCELAR</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
    ></script>
    <script>
        const qgisWmsUrl = 'https://sig-vds.mingobierno.gob.bo/gisserver/?MAP=/projects/service_test.qgz';
        const delimYlpzCenter = [-16.0, -67.4]; 
        const initialZoom = 9;
        const scaleLabelEl = document.getElementById('current-scale');

        const map = L.map('map', { zoomControl: true }).setView(delimYlpzCenter, initialZoom);

        const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 20,
            attribution: '&copy; OpenStreetMap contributors'
        });

        const googleSat = L.tileLayer('https://mt1.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            attribution: '&copy; Google Sat'
        });

        osm.addTo(map);

        const baseMaps = {
            "OpenStreetMap": osm,
            "Google Satélite": googleSat
        };

        L.control.layers(baseMaps).addTo(map);

        // Control de Home / Centrar
        const homeControl = L.control({ position: 'topleft' });
        homeControl.onAdd = function() {
            const div = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-home');
            div.innerHTML = '<i class="fas fa-home"></i>';
            div.title = 'Centrar en DELIM_Ylpz';
            div.onclick = function() {
                map.setView(delimYlpzCenter, initialZoom);
            };
            return div;
        };
        homeControl.addTo(map);

        // Variables para marcadores
        let userMarker = null;
        let userCircle = null;
        let tempMarker = null;

        // Control de GPS
        const gpsControl = L.control({ position: 'topleft' });
        gpsControl.onAdd = function() {
            const div = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-gps');
            div.innerHTML = '<i class="fas fa-crosshairs"></i>';
            div.title = 'Mi ubicación exacta';
            div.onclick = function() {
                map.locate({ setView: true, maxZoom: 16, enableHighAccuracy: true });
            };
            return div;
        };
        gpsControl.addTo(map);

        @if(in_array(auth()->user()->role?->slug, ['admin', 'registrar_yungas']))
        // Control Registro
        const registerControl = L.control({ position: 'topleft' });
        registerControl.onAdd = function() {
            const div = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-register');
            div.innerHTML = '<i class="fas fa-file-signature"></i>';
            div.title = 'Registrar nuevos datos';
            div.onclick = function() {
                $('#modalRegister').modal('show');
            };
            return div;
        };
        registerControl.addTo(map);

        // Control Borrar
        const clearControl = L.control({ position: 'topleft' });
        clearControl.onAdd = function() {
            const div = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-clear');
            div.innerHTML = '<i class="fas fa-trash-alt"></i>';
            div.title = 'Borrar marcadores del mapa';
            div.onclick = function() {
                if (tempMarker) map.removeLayer(tempMarker);
                if (userMarker) map.removeLayer(userMarker);
                if (userCircle) map.removeLayer(userCircle);
                tempMarker = null; userMarker = null; userCircle = null;
            };
            return div;
        };
        clearControl.addTo(map);
        @endif

        let selectingFromMap = false;

        document.getElementById('btn-modal-gps').onclick = function() {
            map.locate({ enableHighAccuracy: true });
            map.once('locationfound', function(e) {
                document.getElementById('reg-x').value = e.latlng.lng.toFixed(6);
                document.getElementById('reg-y').value = e.latlng.lat.toFixed(6);
                if (tempMarker) map.removeLayer(tempMarker);
                tempMarker = L.marker(e.latlng).addTo(map);
            });
        };

        document.getElementById('btn-modal-map').onclick = function() {
            selectingFromMap = true;
            $('#modalRegister').modal('hide');
            map.getContainer().style.cursor = 'crosshair';
        };

        map.on('click', function(e) {
            if (selectingFromMap) {
                document.getElementById('reg-x').value = e.latlng.lng.toFixed(6);
                document.getElementById('reg-y').value = e.latlng.lat.toFixed(6);
                if (tempMarker) map.removeLayer(tempMarker);
                tempMarker = L.marker(e.latlng).addTo(map);
                selectingFromMap = false;
                map.getContainer().style.cursor = '';
                $('#modalRegister').modal('show');
            }
        });

        document.getElementById('btn-save-registration').onclick = function() {
            const formData = new FormData(document.getElementById('formRegisterData'));
            const data = Object.fromEntries(formData.entries());

            if (!data.X || !data.Y || !data.ggtt) {
                Swal.fire({ icon: 'warning', title: 'Campos incompletos', text: 'Por favor, complete todos los campos.' });
                return;
            }

            Swal.fire({
                title: '¿Confirmar registro?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, guardar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    const btn = this;
                    btn.disabled = true; btn.textContent = 'GUARDANDO...';

                    fetch('{{ route("reg-point-er-26.store") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify(data)
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            Swal.fire({ icon: 'success', title: '¡Guardado!', text: result.message, timer: 2000, showConfirmButton: false });
                            $('#modalRegister').modal('hide');
                            document.getElementById('formRegisterData').reset();
                            if (tempMarker) map.removeLayer(tempMarker);
                            layerRules.forEach(rule => { if (rule.key === 'reg_point_er_26') rule.layer.redraw(); });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error', text: result.message });
                        }
                    })
                    .catch(error => { Swal.fire({ icon: 'error', title: 'Error', text: 'Error de red.' }); })
                    .finally(() => { btn.disabled = false; btn.textContent = 'ACEPTAR'; });
                }
            });
        };

        map.on('locationfound', (e) => {
            const radius = e.accuracy / 2;
            if (userMarker) { map.removeLayer(userMarker); map.removeLayer(userCircle); }
            userMarker = L.marker(e.latlng).addTo(map).bindPopup(`Precisión: ${radius.toFixed(2)}m`).openPopup();
            userCircle = L.circle(e.latlng, radius, { color: '#28a745', fillColor: '#28a745', fillOpacity: 0.15 }).addTo(map);
        });

        const createLayer = (name, zIndex) => L.tileLayer.wms(qgisWmsUrl, {
            layers: name, format: 'image/png', transparent: true, version: '1.3.0', zIndex: zIndex
        });

        const layerRules = [
            { key: 'delim_Ylpz', fromKm: 100, toKm: 20, layer: createLayer('delim_Ylpz', 400) },
            { key: 'centrales_caranavi', fromKm: 30, toKm: 3, layer: createLayer('centrales_caranavi', 410) },
            { key: 'centrales_la_asunta', fromKm: 30, toKm: 3, layer: createLayer('centrales_la_asunta', 410) },
            { key: 'sindicatos_la_asunta', fromKm: 5, toKm: 2, layer: createLayer('sindicatos_la_asunta', 420) },
            { key: 'sindicatos_caranavi', fromKm: 5, toKm: 0.5, layer: createLayer('sindicatos_caranavi', 420) },
            { key: 'cc_24_ylpz', fromKm: 3, toKm: 0.03, layer: createLayer('cc_24_ylpz', 430) },
            { key: 'INRA_ZONA_19', fromKm: 1, toKm: 0.1, layer: createLayer('INRA_ZONA_19', 440) },
            { key: 'reg_point_er_26', fromKm: 50, toKm: 0.1, layer: createLayer('reg_point_er_26', 450) }
        ];

        const getRoundNum = (num) => {
            const pow10 = Math.pow(10, (`${Math.floor(num)}`).length - 1);
            let d = num / pow10;
            d = d >= 10 ? 10 : d >= 5 ? 5 : d >= 3 ? 3 : d >= 2 ? 2 : 1;
            return pow10 * d;
        };

        const referenceScaleKm = () => {
            const size = map.getSize();
            const maxWidthPx = 220;
            const left = map.containerPointToLatLng([0, size.y / 2]);
            const right = map.containerPointToLatLng([maxWidthPx, size.y / 2]);
            return getRoundNum(map.distance(left, right)) / 1000;
        };

        const updateVisibilityByScale = () => {
            const scaleKm = referenceScaleKm();
            scaleLabelEl.textContent = `Escala (barra): ${scaleKm < 1 ? Math.round(scaleKm*1000)+' m' : scaleKm.toFixed(2)+' km'}`;
            layerRules.forEach((rule) => {
                const shouldShow = scaleKm <= rule.fromKm && scaleKm > rule.toKm;
                const isOnMap = map.hasLayer(rule.layer);
                if (shouldShow && !isOnMap) rule.layer.addTo(map);
                else if (!shouldShow && isOnMap) map.removeLayer(rule.layer);
            });
        };

        map.on('zoomend moveend resize', updateVisibilityByScale);
        L.control.scale({ imperial: false, maxWidth: 220 }).addTo(map);
        updateVisibilityByScale();
    </script>
@endpush
