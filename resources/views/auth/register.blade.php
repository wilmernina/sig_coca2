<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIGCOCA | Registro</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >
    <style>
        body {
            background: radial-gradient(circle at top, #eef3ea 0%, #e6efe9 40%, #f8f5eb 100%);
            min-height: 100vh;
        }
        .register-card {
            background: #ffffffd9;
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(18, 45, 28, 0.18);
        }
        .brand {
            letter-spacing: 0.1em;
            font-weight: 700;
            color: #1f6f3f;
        }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="register-card p-4 p-md-5">
                    <div class="mb-4 text-center">
                        <div class="brand">SIGCOCA</div>
                        <h1 class="h4 mt-2">Crear usuario</h1>
                        <p class="text-muted mb-0">Acceso para visor SIGCOCA.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ url('/register') }}" class="vstack gap-3">
                        @csrf
                        <div>
                            <label for="name" class="form-label">Nombre</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                required
                                autofocus
                            >
                        </div>
                        <div>
                            <label for="email" class="form-label">Correo</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required
                            >
                        </div>
                        <div>
                            <label for="password" class="form-label">Contraseña</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                required
                            >
                        </div>
                        <div>
                            <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                required
                            >
                        </div>
                        <button class="btn btn-success w-100" type="submit">Registrar</button>
                    </form>

                    <div class="text-center mt-4">
                        <small class="text-muted">¿Ya tiene cuenta?</small>
                        <a href="{{ url('/login') }}" class="text-decoration-none">Iniciar sesión</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
