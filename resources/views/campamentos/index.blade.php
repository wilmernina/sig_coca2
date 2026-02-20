@extends('layouts.admin')

@section('title', 'SIGCOCA | Campamentos')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Geoportal de Campamentos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Campamentos</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
                    <span class="text-muted">Tabla origen: cam_chapare</span>
                    <div class="d-flex align-items-center">
                        <div class="custom-control custom-switch mr-3">
                            <input type="checkbox" class="custom-control-input" id="toggle-inactivos" checked>
                            <label class="custom-control-label" for="toggle-inactivos">Mostrar inactivos</label>
                        </div>
                        <button class="btn btn-sm btn-success" id="btn-add-camp">
                            <i class="fas fa-plus"></i> Nuevo campamento
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div id="map" style="height: calc(100vh - 260px); min-height: 420px;"></div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="modalCamp" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar campamento</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="form-camp">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            Haga clic en el mapa para abrir el formulario con coordenadas.
                        </div>
                        <input type="hidden" id="camp_id" name="camp_id">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="x">Longitud (X)</label>
                                <input type="number" step="any" class="form-control" id="x" name="x" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="y">Latitud (Y)</label>
                                <input type="number" step="any" class="form-control" id="y" name="y" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="fecha">Fecha</label>
                                <input type="date" class="form-control" id="fecha" name="fecha">
                            </div>
                            <div class="form-group col-md-6 d-flex align-items-center">
                                <div class="custom-control custom-switch mt-3">
                                    <input type="hidden" name="activo" value="0">
                                    <input type="checkbox" class="custom-control-input" id="activo" name="activo" value="1" checked>
                                    <label class="custom-control-label" for="activo">Activo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="ggtt">GGTT</label>
                                <input type="text" class="form-control" id="ggtt" name="ggtt">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="ubica">Ubicación</label>
                                <input type="text" class="form-control" id="ubica" name="ubica">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="cuadros">Cuadros</label>
                                <input type="text" class="form-control" id="cuadros" name="cuadros">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="upe">UPE</label>
                                <input type="text" class="form-control" id="upe" name="upe">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="pol_bol">Pol. Bol</label>
                                <input type="text" class="form-control" id="pol_bol" name="pol_bol">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="udestro">UDESTRO</label>
                                <input type="text" class="form-control" id="udestro" name="udestro">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >
    <style>
        #map {
            border-radius: 6px;
        }
        .leaflet-popup-content {
            margin: 8px 12px;
        }
        .camp-label {
            font-weight: 600;
            margin-bottom: 4px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const csrfToken = '{{ csrf_token() }}';
        const map = L.map('map', {
            zoomControl: true
        }).setView([-16.5, -64.8], 6);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const campLayer = L.geoJSON([], {
            pointToLayer: (feature, latlng) => {
                const activo = feature.properties?.activo !== false && feature.properties?.activo !== 0;
                return L.circleMarker(latlng, {
                    radius: 6,
                    color: activo ? '#0f6f6c' : '#6c757d',
                    weight: 2,
                    fillColor: activo ? '#13b7b1' : '#adb5bd',
                    fillOpacity: 0.8
                });
            },
            onEachFeature: (feature, layer) => {
                const p = feature.properties || {};
                const estado = (p.activo === false || p.activo === 0) ? 'INACTIVO' : 'ACTIVO';
                const html = `
                    <div class="camp-label">Campamento #${p.id ?? ''}</div>
                    <div><strong>Estado:</strong> ${estado}</div>
                    <div><strong>Fecha:</strong> ${p.fecha ?? ''}</div>
                    <div><strong>GGTT:</strong> ${p.ggtt ?? ''}</div>
                    <div><strong>Ubica:</strong> ${p.ubica ?? ''}</div>
                    <div><strong>Cuadros:</strong> ${p.cuadros ?? ''}</div>
                    <div><strong>UPE:</strong> ${p.upe ?? ''}</div>
                    <div><strong>Pol. Bol:</strong> ${p.pol_bol ?? ''}</div>
                    <div><strong>UDESTRO:</strong> ${p.udestro ?? ''}</div>
                    <div><strong>X:</strong> ${p.x ?? ''}</div>
                    <div><strong>Y:</strong> ${p.y ?? ''}</div>
                    <div class="mt-2">
                        <button class="btn btn-sm btn-outline-primary js-edit" data-id="${p.id}">Editar</button>
                        <button class="btn btn-sm btn-outline-secondary js-toggle" data-id="${p.id}">
                            ${estado === 'ACTIVO' ? 'Desactivar' : 'Activar'}
                        </button>
                    </div>
                `;
                layer.bindPopup(html);
            }
        }).addTo(map);

        async function loadCampamentos() {
            let response;
            try {
                response = await fetch(`{{ route('campamentos.geojson') }}`);
                if (!response.ok) {
                    const text = await response.text();
                    console.error('GeoJSON error', response.status, text);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo cargar campamentos.'
                    });
                    return;
                }
            } catch (err) {
                console.error('GeoJSON fetch error', err);
                return;
            }

            const data = await response.json();
            campLayer.clearLayers();
            const showInactive = $('#toggle-inactivos').is(':checked');
            if (showInactive) {
                campLayer.addData(data);
            } else {
                const filtered = {
                    type: 'FeatureCollection',
                    features: data.features.filter(f => f.properties?.activo !== false && f.properties?.activo !== 0)
                };
                campLayer.addData(filtered);
            }
            if (campLayer.getLayers().length > 0) {
                map.fitBounds(campLayer.getBounds(), { padding: [20, 20] });
            }
        }

        loadCampamentos();

        const markerTmp = L.marker([0, 0], { opacity: 0 });
        markerTmp.addTo(map);

        map.on('click', (e) => {
            if ($('#modalCamp').hasClass('show')) {
                return;
            }
            const { lat, lng } = e.latlng;
            $('#x').val(lng.toFixed(6));
            $('#y').val(lat.toFixed(6));
            markerTmp.setLatLng(e.latlng).setOpacity(1);
            $('#camp_id').val('');
            $('#activo').prop('checked', true);
            $('#modalCamp .modal-title').text('Registrar campamento');
            $('#modalCamp').modal('show');
        });

        $('#btn-add-camp').on('click', () => {
            $('#form-camp')[0].reset();
            markerTmp.setOpacity(0);
            $('#camp_id').val('');
            $('#activo').prop('checked', true);
            $('#modalCamp .modal-title').text('Registrar campamento');
            $('#modalCamp').modal('show');
        });

        $('#toggle-inactivos').on('change', loadCampamentos);

        function fillFormFromProperties(p) {
            $('#camp_id').val(p.id || '');
            $('#x').val(p.x ?? '');
            $('#y').val(p.y ?? '');
            $('#fecha').val(p.fecha ?? '');
            $('#ggtt').val(p.ggtt ?? '');
            $('#ubica').val(p.ubica ?? '');
            $('#cuadros').val(p.cuadros ?? '');
            $('#upe').val(p.upe ?? '');
            $('#pol_bol').val(p.pol_bol ?? '');
            $('#udestro').val(p.udestro ?? '');
            const activo = p.activo !== false && p.activo !== 0;
            $('#activo').prop('checked', activo);
        }

        map.on('popupopen', (e) => {
            const container = e.popup.getElement();
            if (!container) return;
            const editBtn = container.querySelector('.js-edit');
            const toggleBtn = container.querySelector('.js-toggle');

            if (editBtn) {
                editBtn.addEventListener('click', () => {
                    const id = Number(editBtn.dataset.id);
                    const feature = campLayer.getLayers().map(l => l.feature).find(f => f?.properties?.id === id);
                    if (!feature) return;
                    fillFormFromProperties(feature.properties || {});
                    $('#modalCamp .modal-title').text('Editar campamento');
                    $('#modalCamp').modal('show');
                });
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', async () => {
                    const id = Number(toggleBtn.dataset.id);
                    const response = await fetch(`{{ url('/campamentos') }}/${id}/toggle`, {
                        method: 'PATCH',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    if (response.ok) {
                        await loadCampamentos();
                    }
                });
            }
        });

        $('#form-camp').on('submit', async function (e) {
            e.preventDefault();
            const formData = $(this).serialize();
            const id = $('#camp_id').val();
            const url = id ? `{{ url('/campamentos') }}/${id}` : `{{ route('campamentos.store') }}`;
            const method = id ? 'PUT' : 'POST';

            const response = await fetch(url, {
                method,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: formData
            });

            if (!response.ok) {
                const text = await response.text();
                console.error('Save error', response.status, text);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo registrar el campamento.'
                });
                return;
            }

            $('#modalCamp').modal('hide');
            await loadCampamentos();
            Swal.fire({
                icon: 'success',
                title: id ? 'Actualizado' : 'Registrado',
                showConfirmButton: false,
                timer: 1200
            });
        });
    </script>
@endpush
