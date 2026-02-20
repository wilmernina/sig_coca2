@extends('layouts.admin')

@section('title', 'SIGCOCA | Ingresos')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Ingresos al sistema</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Ingresos</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header"></div>
                <div class="card-body table-responsive p-0">
                    <div class="p-3 d-flex justify-content-between align-items-start flex-wrap" id="toolbar-logs">
                        <form class="form-inline flex-wrap" method="GET" action="{{ route('login-logs.index') }}">
                            <div class="form-group mr-2 mb-2">
                                <label class="mr-2" for="user_id">Usuario</label>
                                <select class="form-control form-control-sm" id="user_id" name="user_id">
                                    <option value="">Todos</option>
                                    @foreach ($users as $user)
                                        <option
                                            value="{{ $user->id }}"
                                            @selected((string) request('user_id') === (string) $user->id)
                                        >
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mr-2 mb-2">
                                <label class="mr-2" for="from">Desde</label>
                                <input
                                    type="date"
                                    class="form-control form-control-sm"
                                    id="from"
                                    name="from"
                                    value="{{ request('from') }}"
                                >
                            </div>
                            <div class="form-group mr-2 mb-2">
                                <label class="mr-2" for="to">Hasta</label>
                                <input
                                    type="date"
                                    class="form-control form-control-sm"
                                    id="to"
                                    name="to"
                                    value="{{ request('to') }}"
                                >
                            </div>
                            <div class="form-group mr-2 mb-2">
                                <button class="btn btn-sm btn-success" type="submit">
                                    <i class="fas fa-filter"></i> Filtrar
                                </button>
                            </div>
                            <div class="form-group mb-2">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('login-logs.index') }}">
                                    Limpiar
                                </a>
                            </div>
                        </form>
                        <div class="d-flex flex-column align-items-end">
                            <div id="dt-buttons-container-logs"></div>
                            <div id="dt-search-container-logs"></div>
                        </div>
                    </div>

                    <table class="table table-hover text-nowrap" id="tabla-logs">
                        <thead>
                            <tr>
                                <th>Fecha/Hora</th>
                                <th>Usuario</th>
                                <th>Correo</th>
                                <th>IP</th>
                                <th>Agente</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($logs as $log)
                                <tr>
                                    <td>{{ $log->logged_in_at?->format('Y-m-d H:i:s') }}</td>
                                    <td>{{ $log->user?->name ?? 'N/A' }}</td>
                                    <td>{{ $log->email }}</td>
                                    <td>{{ $log->ip_address }}</td>
                                    <td class="text-truncate" style="max-width: 320px;">
                                        {{ $log->user_agent }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css"
    >
    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css"
    >
    <style>
        :root {
            --aqua-strong: #13b7b1;
            --aqua-soft: #e1f7f6;
            --aqua-dark: #0f6f6c;
        }
        #toolbar-logs {
            background: var(--aqua-soft);
            border-bottom: 1px solid #cfeeed;
        }
        #toolbar-logs .btn-success {
            background: var(--aqua-strong);
            border-color: var(--aqua-strong);
        }
        .dataTables_wrapper .dt-buttons .btn {
            background: var(--aqua-dark);
            border-color: var(--aqua-dark);
            color: #fff;
            margin-right: 6px;
            margin-bottom: 6px;
        }
        table.dataTable thead th {
            background: var(--aqua-soft);
            color: #094c4a;
        }
        .page-item.active .page-link {
            background-color: var(--aqua-strong);
            border-color: var(--aqua-strong);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script>
        $(function () {
            $('#tabla-logs').DataTable({
                responsive: true,
                autoWidth: false,
                order: [[0, 'desc']],
                dom: 'Bfrtip',
                buttons: ['copy', 'excel', 'pdf', 'print'],
                language: {
                    search: 'Buscar:',
                    lengthMenu: 'Mostrar _MENU_ registros',
                    info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',
                    paginate: {
                        previous: 'Anterior',
                        next: 'Siguiente'
                    },
                    emptyTable: 'Sin ingresos registrados'
                }
            });

            $('#dt-buttons-container-logs').append($('.dt-buttons'));
            $('#dt-search-container-logs').append($('.dataTables_filter'));
        });
    </script>
@endpush
