<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIGCOCA | Iniciar sesión</title>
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
        .login-card {
            background: #ffffffd9;
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(18, 45, 28, 0.18);
        }
        .brand {
            letter-spacing: 0.1em;
            font-weight: 700;
            color: #1f6f3f;
        }
        .login-logo {
            width: clamp(140px, 40vw, 220px);
            height: auto;
        }
        @media (max-width: 576px) {
            .login-logo {
                width: clamp(120px, 60vw, 200px);
            }
        }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="login-card p-4 p-md-5">
                    <div class="mb-4 text-center">
                        <img
                            src="{{ asset('images/sig-coca.png') }}"
                            alt="SIG-COCA"
                            class="login-logo mb-3"
                        >
                        <div class="brand">SIGCOCA</div>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="vstack gap-3">
                        @csrf
                        <div>
                            <label for="email" class="form-label">Correo</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required
                                autofocus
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
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Recordarme</label>
                        </div>
                        <button class="btn btn-success w-100" type="submit">Ingresar</button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('password.request') }}" class="text-decoration-none">¿Olvidó su contraseña?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
