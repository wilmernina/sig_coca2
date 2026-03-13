@extends('layouts.admin')

@section('title', 'SIGCOCA | Dashboard')

@push('styles')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >
    <style>
        #map {
            height: 360px;
            border-radius: 12px;
        }
        .bg-green-dark { background-color: #1b5e20 !important; color: white !important; }
        .bg-green-medium-dark { background-color: #2e7d32 !important; color: white !important; }
        .bg-green-medium { background-color: #43a047 !important; color: white !important; }
        .bg-green-light { background-color: #81c784 !important; color: white !important; }
        .bg-green-dark .small-box-footer, 
        .bg-green-medium-dark .small-box-footer, 
        .bg-green-medium .small-box-footer, 
        .bg-green-light .small-box-footer {
            color: rgba(255,255,255,0.8) !important;
        }
    </style>
@endpush

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-green-dark">
                        <div class="inner">
                            <h3>0</h3>
                            <p>Hectareas Erradicadas/Racionalizadas</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <a href="#" class="small-box-footer">Más info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-green-medium-dark">
                        <div class="inner">
                            <h3>0%</h3>
                            <p>Avance de la E/R</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <a href="#" class="small-box-footer">Más info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-green-medium">
                        <div class="inner">
                            <h3>0</h3>
                            <p>Hectáreas E/R FTC Yungas</p>
                        </div>
                        <div class="icon">
                            <i class="fab fa-envira"></i>
                        </div>
                        <a href="#" class="small-box-footer">Más info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-green-light">
                        <div class="inner">
                            <h3>0</h3>
                            <p>hectáreas E/R FTC Chapare</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-spa"></i>
                        </div>
                        <a href="#" class="small-box-footer">Más info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="row">
                <section class="col-lg-7 connectedSortable">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-area mr-1"></i>
                                Datos de E/R por mes:
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="er-chart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </section>

                <section class="col-lg-5 connectedSortable d-none">
                    <div class="card bg-gradient-primary">
                        <div class="card-header border-0">
                            <h3 class="card-title">
                                <i class="fas fa-map-marked-alt mr-1"></i>
                                Visor SIGCOCA
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-primary btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="map"></div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="row text-center">
                                <div class="col">
                                    <div class="text-white">Visitas</div>
                                </div>
                                <div class="col">
                                    <div class="text-white">Online</div>
                                </div>
                                <div class="col">
                                    <div class="text-white">Reportes</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="row d-none">
                <section class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-comments mr-1"></i>
                                Chat directo
                            </h3>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">Sin mensajes por ahora.</p>
                        </div>
                    </div>
                </section>
                <section class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-satellite-dish mr-1"></i>
                                Resumen SIG
                            </h3>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">Próximamente indicadores SIGCOCA.</p>
                        </div>
                    </div>
                </section>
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Configuración del Mapa
        const centerMain = [-16.2902, -63.5887];
        const map = L.map('map', {
            zoomControl: true,
            minZoom: 3
        }).setView(centerMain, 6);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.geoJSON([], {
            style: () => ({
                color: '#ffffff',
                weight: 2,
                fillOpacity: 0.2
            })
        }).addTo(map);

        // Gráfico de Barras - Tendencia E/R
        const ctx = document.getElementById('er-chart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio'],
                datasets: [{
                    label: 'Hectáreas E/R',
                    data: [0, 0, 0, 0, 0, 0],
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endpush
