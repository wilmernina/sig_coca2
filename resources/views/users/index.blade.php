@extends('layouts.admin')

@section('title', 'SIGCOCA | Usuarios')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Usuarios</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Usuarios</li>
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
                    <div class="p-3 d-flex justify-content-between align-items-start flex-wrap" id="toolbar-usuarios">
                        <div id="toolbar-left" class="d-flex flex-column align-items-start">
                            <button
                                type="button"
                                class="btn btn-sm btn-success mb-2"
                                data-toggle="modal"
                                data-target="#modalUsuario"
                                id="btn-nuevo"
                            >
                                <i class="fas fa-plus"></i> Nuevo
                            </button>
                            <div id="dt-buttons-container"></div>
                        </div>
                        <div id="dt-search-container"></div>
                    </div>
                    <table class="table table-hover text-nowrap" id="tabla-usuarios">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->role?->name ?? 'Sin rol' }}</td>
                                    <td>
                                        @if ($user->status)
                                            <span class="badge badge-success">ACTIVADO</span>
                                        @else
                                            <span class="badge badge-secondary">INACTIVO</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary js-edit-user"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-role="{{ $user->role_id }}"
                                            title="Editar"
                                        >
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        @if ($user->status)
                                            <form
                                                method="POST"
                                                action="{{ route('usuarios.destroy', $user) }}"
                                                class="d-inline js-confirm-status"
                                                data-title="¿Desactivar usuario?"
                                                data-text="El usuario quedará inactivo."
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
                                                action="{{ route('usuarios.activate', $user) }}"
                                                class="d-inline js-confirm-status"
                                                data-title="¿Activar usuario?"
                                                data-text="El usuario quedará activo."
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
                                    <td colspan="6" class="text-center text-muted">Sin usuarios registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="modalUsuario" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="{{ route('usuarios.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-md-6">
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
                            <div class="form-group col-md-6">
                                <label for="email">Correo</label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="password">Contraseña</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    required
                                >
                            </div>
                            <div class="form-group col-md-6">
                                <label for="password_confirmation">Confirmar contraseña</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="role_id">Rol</label>
                            <select class="form-control" id="role_id" name="role_id">
                                <option value="">Sin rol</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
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

    <div class="modal fade" id="modalUsuarioEdit" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" id="form-edit-user">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="edit-name">Nombre</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="edit-name"
                                    name="name"
                                    required
                                >
                            </div>
                            <div class="form-group col-md-6">
                                <label for="edit-email">Correo</label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="edit-email"
                                    name="email"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="edit-password">Nueva contraseña (opcional)</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    id="edit-password"
                                    name="password"
                                >
                            </div>
                            <div class="form-group col-md-6">
                                <label for="edit-password-confirmation">Confirmar contraseña</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    id="edit-password-confirmation"
                                    name="password_confirmation"
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="edit-role">Rol</label>
                            <select class="form-control" id="edit-role" name="role_id">
                                <option value="">Sin rol</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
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
        #toolbar-usuarios {
            background: var(--aqua-soft);
            border-bottom: 1px solid #cfeeed;
        }
        #toolbar-usuarios .btn-success {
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
            const table = $('#tabla-usuarios').DataTable({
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
                    emptyTable: 'Sin usuarios registrados'
                }
            });

            $('#dt-buttons-container').append($('.dt-buttons'));
            $('#dt-search-container').append($('.dataTables_filter'));

            $('.js-edit-user').on('click', function () {
                const $btn = $(this);
                const id = $btn.data('id');
                const name = $btn.data('name');
                const email = $btn.data('email');
                const roleId = $btn.data('role');

                $('#edit-name').val(name);
                $('#edit-email').val(email);
                $('#edit-password').val('');
                $('#edit-password-confirmation').val('');
                $('#edit-role').val(roleId || '');
                $('#form-edit-user').attr('action', `{{ url('/usuarios') }}/${id}`);
                $('#modalUsuarioEdit').modal('show');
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
                $('#modalUsuario').modal('show');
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
