@extends('layouts.admin')

@section('title', 'Configuración de Ubicaciones')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-success"><i class="fas fa-cog"></i> Configuración de Ubicaciones (Mensura)</h1>
            </div>
            <div class="col-sm-6 text-right">
                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#modalAdd">
                    <i class="fas fa-plus"></i> AGREGAR NUEVA UBICACIÓN
                </button>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card card-dark">
            <div class="card-header">
                <h3 class="card-title">Listado de Provincias / Municipios / Federaciones</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped datatable">
                    <thead>
                        <tr>
                            <th>Unidad</th>
                            <th>Zona</th>
                            <th>Provincia / Federación</th>
                            <th>Municipio / Área</th>
                            <th>Orden</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ubicaciones as $u)
                        <tr>
                            <td>{{ $u->unidad_ejecutora }}</td>
                            <td>{{ $u->tipo_zona }}</td>
                            <td>{{ $u->provincia_federacion }}</td>
                            <td>{{ $u->municipio_area }}</td>
                            <td>{{ $u->orden }}</td>
                            <td>
                                @if($u->activo)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-danger">Inactivo</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" class="btn btn-xs btn-info btn-edit" 
                                    data-id="{{ $u->id }}" 
                                    data-unidad="{{ $u->unidad_ejecutora }}"
                                    data-zona="{{ $u->tipo_zona }}"
                                    data-prov="{{ $u->provincia_federacion }}"
                                    data-mun="{{ $u->municipio_area }}"
                                    data-orden="{{ $u->orden }}"
                                    data-activo="{{ $u->activo ? 1 : 0 }}"
                                    data-toggle="modal" data-target="#modalEdit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form id="delete-form-{{ $u->id }}" action="{{ route('ubicaciones-mensura.destroy', $u->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-xs btn-danger btn-delete" data-id="{{ $u->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal AGREGAR -->
<div class="modal fade" id="modalAdd" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('ubicaciones-mensura.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Agregar Ubicación</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Unidad Ejecutora:</label>
                        <select name="unidad_ejecutora" class="form-control" required>
                            <option value="UDESY">UDESY (Yungas)</option>
                            <option value="UDESTRO">UDESTRO (Trópico)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tipo de Zona:</label>
                        <select name="tipo_zona" class="form-control" required>
                            <option value="AUTORIZADA">AUTORIZADA (RACIONALIZACIÓN)</option>
                            <option value="NO AUTORIZADA">NO AUTORIZADA (ERRADICACIÓN)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Provincia / Federación:</label>
                        <input type="text" name="provincia_federacion" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Municipio / Área / Otros:</label>
                        <input type="text" name="municipio_area" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Orden de visualización:</label>
                        <input type="number" name="orden" class="form-control" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal EDITAR -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="editFormUbic" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Editar Ubicación</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Unidad Ejecutora:</label>
                        <select name="unidad_ejecutora" id="edit_unidad" class="form-control" required>
                            <option value="UDESY">UDESY (Yungas)</option>
                            <option value="UDESTRO">UDESTRO (Trópico)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tipo de Zona:</label>
                        <select name="tipo_zona" id="edit_zona" class="form-control" required>
                            <option value="AUTORIZADA">AUTORIZADA (RACIONALIZACIÓN)</option>
                            <option value="NO AUTORIZADA">NO AUTORIZADA (ERRADICACIÓN)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Provincia / Federación:</label>
                        <input type="text" name="provincia_federacion" id="edit_prov" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Municipio / Área / Otros:</label>
                        <input type="text" name="municipio_area" id="edit_mun" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Orden:</label>
                        <input type="number" name="orden" id="edit_orden" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Estado:</label>
                        <select name="activo" id="edit_activo" class="form-control">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-info">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.datatable').DataTable({
            "language": { "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" }
        });

        $(document).on('click', '.btn-edit', function(e) {
            e.preventDefault();
            var btn = $(this);
            var id = btn.data('id');
            var unidad = btn.data('unidad');
            var zona = btn.data('zona');
            var prov = btn.data('prov');
            var mun = btn.data('mun');
            var orden = btn.data('orden');
            var activo = btn.data('activo');

            // Actualizar action del form
            $('#editFormUbic').attr('action', "{{ url('config-ubicaciones') }}/" + id);

            // Poblar campos
            $('#edit_unidad').val(unidad);
            $('#edit_zona').val(zona);
            $('#edit_prov').val(prov);
            $('#edit_mun').val(mun);
            $('#edit_orden').val(orden);
            $('#edit_activo').val(activo == 1 ? '1' : '0');

            console.log("Editando ID: " + id, {prov, mun, orden}); // Para depuración en consola
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: '¿Eliminar ubicación?',
                text: "Esto puede afectar los formularios de registro",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar'
            }).then((result) => {
                if (result.isConfirmed) { $('#delete-form-' + id).submit(); }
            });
        });
    });
</script>
@endpush
