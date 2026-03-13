@extends('layouts.admin')

@section('title', 'Registro Masivo Mensura Yungas (UDESY)')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Mensura de Cultivos de Coca - Yungas (UDESY)</h1>
            </div>
            <div class="col-sm-6 text-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalRegistroMasivo">
                    <i class="fas fa-plus-circle"></i> NUEVO REGISTRO DIARIO (MASIVO)
                </button>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">Historial de Reportes Diarios</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label>Desde:</label>
                        <input type="date" id="min_date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>Hasta:</label>
                        <input type="date" id="max_date" class="form-control">
                    </div>
                </div>
                <table id="tableYungas" class="table table-bordered datatable">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Zona</th>
                            <th>Provincia / Municipio</th>
                            <th>Hectáreas (Día)</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mensuras as $mensura)
                        <tr>
                            <td>{{ $mensura->fecha->format('Y-m-d') }}</td>
                            <td>{{ $mensura->tipo_zona }}</td>
                            <td>{{ $mensura->ubicacion_detalle }}</td>
                            <td>{{ number_format($mensura->del_dia, 4) }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info btn-edit" 
                                    data-id="{{ $mensura->id }}" 
                                    data-fecha="{{ $mensura->fecha->format('Y-m-d') }}"
                                    data-valor="{{ $mensura->del_dia }}"
                                    data-toggle="modal" data-target="#modalEdit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form id="delete-form-{{ $mensura->id }}" action="{{ route('mensuras.destroy', $mensura->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $mensura->id }}">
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

<!-- Modal Registro Masivo (Sin cambios) -->
<div class="modal fade" id="modalRegistroMasivo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <form action="{{ route('mensuras.store_massive') }}" method="POST">
                @csrf
                <input type="hidden" name="unidad_ejecutora" value="UDESY">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">FORMULARIO DE REGISTRO - MENSURA YUNGAS</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>FECHA DEL REPORTE:</label>
                            <input type="date" name="fecha" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="card card-info">
                        <div class="card-header py-2" style="background-color: #008080;">
                            <h6 class="m-0 text-uppercase font-weight-bold">ZONAS AUTORIZADAS (LA PAZ)</h6>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="30%">PROVINCIA</th>
                                        <th width="40%">MUNICIPIO</th>
                                        <th width="30%">REGISTRAR DATOS (ha.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($autorizadas as $prov => $ubics)
                                        @foreach($ubics as $index => $u)
                                        <tr>
                                            @if($index == 0)
                                                <td rowspan="{{ $ubics->count() }}" class="align-middle font-weight-bold">{{ $prov }}</td>
                                            @endif
                                            <td>{{ $u->municipio_area }}</td>
                                            <td>
                                                <input type="number" step="0.0001" name="datos[AUTORIZADA][{{ $prov }} - {{ $u->municipio_area }}]" 
                                                       class="form-control form-control-sm input-hectarea-aut text-right" value="0.0000">
                                            </td>
                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light font-weight-bold">
                                    <tr>
                                        <td colspan="2">TOTAL SUPERFICIE (ha.)</td>
                                        <td id="total-aut" class="text-right">0.0000</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="card card-warning mt-3">
                        <div class="card-header py-2" style="background-color: #a0522d; color: white;">
                            <h6 class="m-0 text-uppercase font-weight-bold">ZONAS NO AUTORIZADAS (LA PAZ)</h6>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="30%">PROVINCIA</th>
                                        <th width="40%">MUNICIPIO</th>
                                        <th width="30%">REGISTRAR DATOS (ha.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($no_autorizadas as $prov => $ubics)
                                        @foreach($ubics as $index => $u)
                                        <tr>
                                            @if($index == 0)
                                                <td rowspan="{{ $ubics->count() }}" class="align-middle font-weight-bold">{{ $prov }}</td>
                                            @endif
                                            <td>{{ $u->municipio_area }}</td>
                                            <td>
                                                <input type="number" step="0.0001" name="datos[NO AUTORIZADA][{{ $prov }} - {{ $u->municipio_area }}]" 
                                                       class="form-control form-control-sm input-hectarea-noaut text-right" value="0.0000">
                                            </td>
                                        </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light font-weight-bold">
                                    <tr>
                                        <td colspan="2">TOTAL SUPERFICIE (ha.)</td>
                                        <td id="total-noaut" class="text-right">0.0000</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light d-flex justify-content-center">
                    <button type="submit" class="btn btn-dark px-5">GUARDAR REGISTRO</button>
                    <button type="button" class="btn btn-secondary px-5" data-dismiss="modal">CANCELAR</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edición Individual -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Editar Registro</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Ubicación:</label>
                        <p id="edit_ubicacion" class="font-weight-bold"></p>
                    </div>
                    <div class="form-group">
                        <label>Fecha:</label>
                        <input type="date" name="fecha" id="edit_fecha" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Hectáreas (Día):</label>
                        <input type="number" step="0.0001" name="del_dia" id="edit_del_dia" class="form-control" required>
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
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        // Filtro de fechas
        $.fn.dataTable.ext.search.push(
            function(settings, data, dataIndex) {
                var min = $('#min_date').val();
                var max = $('#max_date').val();
                var date = data[0]; // Columna 0 es la fecha

                if (
                    (min === "" && max === "") ||
                    (min === "" && date <= max) ||
                    (min <= date && max === "") ||
                    (min <= date && date <= max)
                ) {
                    return true;
                }
                return false;
            }
        );

        var table = $('#tableYungas').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
            },
            "order": [[0, "desc"]]
        });

        $('#min_date, #max_date').on('change', function() {
            table.draw();
        });

        // Edición
        $('.btn-edit').on('click', function() {
            var id = $(this).data('id');
            var fecha = $(this).data('fecha');
            var valor = $(this).data('valor');
            var ubicacion = $(this).data('ubicacion');

            $('#editForm').attr('action', "{{ url('mensuras') }}/" + id);
            $('#edit_fecha').val(fecha);
            $('#edit_del_dia').val(valor);
            $('#edit_ubicacion').text(ubicacion);
        });

        // Eliminar con SweetAlert2
        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: '¿Eliminar registro?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#delete-form-' + id).submit();
                }
            });
        });

        // Totales Masivos
        function calcularTotales() {
            let totalAut = 0;
            $('.input-hectarea-aut').each(function() {
                totalAut += parseFloat($(this).val()) || 0;
            });
            $('#total-aut').text(totalAut.toFixed(4));

            let totalNoAut = 0;
            $('.input-hectarea-noaut').each(function() {
                totalNoAut += parseFloat($(this).val()) || 0;
            });
            $('#total-noaut').text(totalNoAut.toFixed(4));
        }

        $(document).on('input', '.input-hectarea-aut, .input-hectarea-noaut', function() {
            calcularTotales();
        });
    });
</script>
@endpush
