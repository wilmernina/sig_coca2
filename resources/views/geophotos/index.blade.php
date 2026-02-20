@extends('layouts.admin')

@section('title', 'SIGCOCA | Geofotos')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Gestión de Geofotos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Geofotos</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Subir Nueva Geofoto</h3>
                </div>
                <form action="{{ route('geophotos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="geophoto">Seleccionar Foto</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="geophoto" name="geophoto" required>
                                    <label class="custom-file-label" for="geophoto">Elegir archivo</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description">Descripción (Opcional)</label>
                            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Añadir una descripción para la geofoto"></textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Subir Geofoto</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Geofotos Subidas</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Foto</th>
                                <th>Descripción</th>
                                <th>Coordenadas</th>
                                <th>Altitud</th>
                                <th>Fecha Tomada</th>
                                <th>Subida Por</th>
                                <th>Fecha Subida</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($geophotos as $geophoto)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img src="{{ $geophoto->path }}" alt="{{ $geophoto->filename }}" style="width: 100px;"></td>
                                    <td>{{ $geophoto->description }}</td>
                                    <td>{{ $geophoto->latitude }}, {{ $geophoto->longitude }}</td>
                                    <td>{{ $geophoto->altitude ?? 'N/A' }}</td>
                                    <td>{{ $geophoto->taken_at ? $geophoto->taken_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                    <td>{{ $geophoto->user->name ?? 'N/A' }}</td>
                                    <td>{{ $geophoto->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No hay geofotos subidas aún.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix">
                    {{-- Pagination can go here if needed --}}
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    $(function () {
      bsCustomFileInput.init();
    });
</script>
@endpush
