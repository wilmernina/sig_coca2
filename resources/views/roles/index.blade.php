@extends('layouts.admin')

@section('title', 'SIGCOCA | Roles')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Roles</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Roles</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="card">
                <div class="card-header"></div>
                <div class="card-body table-responsive p-0">
                    <div class="p-3 d-flex justify-content-between align-items-start flex-wrap" id="toolbar-roles">
                        <div id="toolbar-left-roles" class="d-flex flex-column align-items-start">
                            <button
                                type="button"
                                class="btn btn-sm btn-success mb-2"
                                data-toggle="modal"
                                data-target="#modalRole"
                                id="btn-nuevo-role"
                            >
                                <i class="fas fa-plus"></i> Nuevo
                            </button>
                            <div id="dt-buttons-container-roles"></div>
                        </div>
                        <div id="dt-search-container-roles"></div>
                    </div>
                    <table class="table table-hover text-nowrap" id="tabla-roles">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Slug</th>
                                <th>Estado</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($roles as $role)
                                <tr>
                                    <td>{{ $role->id }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>{{ $role->slug }}</td>
                                    <td>
                                        @if ($role->status)
                                            <span class="badge badge-success">ACTIVADO</span>
                                        @else
                                            <span class="badge badge-secondary">INACTIVO</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary js-edit-role"
                                            data-id="{{ $role->id }}"
                                            data-name="{{ $role->name }}"
                                            data-slug="{{ $role->slug }}"
                                            title="Editar"
                                        >
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @if ($role->status)
                                            <form
                                                method="POST"
                                                action="{{ route('roles.destroy', $role) }}"
                                                class="d-inline js-confirm-status"
                                                data-title="¿Desactivar rol?"
                                                data-text="El rol quedará inactivo."
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" type="submit" title="Desactivar">
                                                    <i class="fas fa-user-slash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form
                                                method="POST"
                                                action="{{ route('roles.activate', $role) }}"
                                                class="d-inline js-confirm-status"
                                                data-title="¿Activar rol?"
                                                data-text="El rol quedará activo."
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-outline-success" type="submit" title="Activar">
                                                    <i class="fas fa-user-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Sin roles registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="modalRole" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo rol</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="{{ route('roles.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">Nombre</label>
                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label for="slug">Slug (opcional)</label>
                            <input
                                type="text"
                                class="form-control"
                                id="slug"
                                name="slug"
                                value="{{ old('slug') }}"
                                placeholder="admin / operador / visor"
                            >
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

    <div class="modal fade" id="modalRoleEdit" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar rol</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" id="form-edit-role">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="edit-name">Nombre</label>
                            <input
                                type="text"
                                class="form-control"
                                id="edit-name"
                                name="name"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label for="edit-slug">Slug (opcional)</label>
                            <input
                                type="text"
                                class="form-control"
                                id="edit-slug"
                                name="slug"
                            >
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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
        #toolbar-roles {
            background: var(--aqua-soft);
            border-bottom: 1px solid #cfeeed;
        }
        #toolbar-roles .btn-success {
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
        .badge-success {
            background: var(--aqua-strong);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            $('#tabla-roles').DataTable({
                responsive: true,
                autoWidth: false,
                order: [[0, 'asc']],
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
                    emptyTable: 'Sin roles registrados'
                }
            });

            $('#dt-buttons-container-roles').append($('.dt-buttons'));
            $('#dt-search-container-roles').append($('.dataTables_filter'));

            $('.js-edit-role').on('click', function () {
                const $btn = $(this);
                const id = $btn.data('id');
                const name = $btn.data('name');
                const slug = $btn.data('slug');

                $('#edit-name').val(name);
                $('#edit-slug').val(slug || '');
                $('#form-edit-role').attr('action', `{{ url('/roles') }}/${id}`);
                $('#modalRoleEdit').modal('show');
            });

            $(document).on('submit', '.js-confirm-status', function (e) {
                e.preventDefault();
                const form = this;
                const title = $(form).data('title') || '¿Confirmar?';
                const text = $(form).data('text') || '';

                Swal.fire({
                    title,
                    text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí',
                    cancelButtonText: 'No'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            @if ($errors->any())
                $('#modalRole').modal('show');
            @endif

            @if (session('swal') === 'Registrado')
                Swal.fire({
                    icon: 'success',
                    title: 'Registrado',
                    showConfirmButton: false,
                    timer: 1500
                });
            @endif

            @if (session('swal') === 'Actualizado')
                Swal.fire({
                    icon: 'success',
                    title: 'Actualizado',
                    showConfirmButton: false,
                    timer: 1500
                });
            @endif
        });
    </script>
@endpush
