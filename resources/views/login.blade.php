<!DOCTYPE html>
<html lang="es" class="light-style customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="assets/"
    data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Iniciar Sesión - Transportes AMÉRICA</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Google Fonts (Public Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/tabler-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/fontawesome.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-default.css') }}"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    <style>
        * {
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            overflow-x: hidden;
        }

        /* Contenedor dividido en 2 columnas */
        .login-split-container {
            min-height: 100vh;
            display: flex;
            width: 100%;
        }

        /* Columna Izquierda: Fondo oscuro moderno con el bus de Transportes América */
        .login-cover-left {
            flex: 0 0 65%;
            max-width: 65%;
            background: radial-gradient(circle at 55% 45%, #1a2238 0%, #0d121f 75%, #050811 100%);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3.5rem;
            overflow: hidden;
        }

        /* Resplandor suave detrás del bus */
        .bus-glow-aura {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 700px;
            height: 420px;
            background: radial-gradient(ellipse at center, rgba(249, 115, 22, 0.28) 0%, rgba(234, 88, 12, 0.15) 50%, transparent 75%);
            filter: blur(50px);
            border-radius: 50%;
            z-index: 1;
            pointer-events: none;
        }

        /* Imagen del bus Transportes América */
        .bus-featured-image {
            max-width: 95%;
            max-height: 54vh;
            object-fit: contain;
            filter: drop-shadow(0 25px 35px rgba(0, 0, 0, 0.9));
            transition: transform 0.5s ease;
            z-index: 2;
        }

        .bus-featured-image:hover {
            transform: scale(1.025);
        }

        /* Suelo / carretera sutil */
        .road-accent-line {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 140px;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, transparent 100%);
            z-index: 1;
            pointer-events: none;
        }

        /* Columna Derecha: Formulario limpio y moderno */
        .login-form-right {
            flex: 0 0 35%;
            max-width: 35%;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem 3.5rem;
            min-height: 100vh;
        }

        .login-form-inner {
            width: 100%;
            max-width: 380px;
        }

        /* Tipografía del formulario */
        .form-heading-title {
            color: #1e293b;
            font-weight: 700;
            font-size: 1.65rem;
            margin-bottom: 0.35rem;
            letter-spacing: -0.3px;
        }

        .form-heading-subtitle {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        /* Inputs estilizados */
        .login-input-label {
            color: #334155;
            font-weight: 600;
            font-size: 0.88rem;
            margin-bottom: 0.45rem;
            display: block;
        }

        .custom-login-input {
            border: 1.5px solid #d8d6de !important;
            border-radius: 8px !important;
            padding: 0.72rem 1rem !important;
            font-size: 0.95rem !important;
            color: #1e293b !important;
            background-color: #ffffff !important;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .custom-login-input:focus {
            border-color: #7367f0 !important;
            box-shadow: 0 0 0 3px rgba(115, 103, 240, 0.15) !important;
            background-color: #ffffff !important;
            color: #1e293b !important;
        }

        .custom-login-input::placeholder {
            color: #94a3b8 !important;
        }

        .custom-input-group .custom-login-input {
            border-right: none !important;
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .custom-input-group .input-group-text {
            border: 1.5px solid #d8d6de !important;
            border-left: none !important;
            border-top-right-radius: 8px !important;
            border-bottom-right-radius: 8px !important;
            background-color: #ffffff !important;
            color: #94a3b8 !important;
            padding: 0.72rem 1rem !important;
        }

        .custom-input-group:focus-within .custom-login-input,
        .custom-input-group:focus-within .input-group-text {
            border-color: #7367f0 !important;
        }

        /* Botón Ingresar */
        .btn-login-submit {
            background-color: #7367f0 !important;
            border-color: #7367f0 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 0.98rem !important;
            padding: 0.75rem 1rem !important;
            border-radius: 8px !important;
            box-shadow: 0 4px 12px rgba(115, 103, 240, 0.35) !important;
            transition: all 0.2s ease;
        }

        .btn-login-submit:hover {
            background-color: #655bd3 !important;
            border-color: #655bd3 !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(115, 103, 240, 0.45) !important;
        }

        /* Responsive para Tablets y Móviles */
        @media (max-width: 991.98px) {
            .login-cover-left {
                display: none !important;
            }

            .login-form-right {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                padding: 2.5rem 1.5rem !important;
            }
        }
    </style>
</head>

<body>
    <div class="login-split-container">

        <!-- ==============================================
             COLUMNA IZQUIERDA: BUS TRANSPORTES AMÉRICA
             ============================================== -->
        <div class="login-cover-left">
            <div class="road-accent-line"></div>
            <div class="bus-glow-aura"></div>

            <!-- Cabecera Superior Izquierda -->
            <div class="position-relative z-index-2">
                <span class="badge text-white px-3 py-2 fw-bold text-uppercase"
                    style="letter-spacing: 0.5px; font-size: 0.78rem; background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); box-shadow: 0 4px 12px rgba(249, 115, 22, 0.4);">
                    <i class="ti ti-bus me-1"></i> Flota Interprovincial Premium
                </span>
            </div>

            <!-- Centro: Bus de Transportes América -->
            <div
                class="d-flex align-items-center justify-content-center flex-grow-1 my-auto position-relative z-index-2">
                <img src="{{ asset('assets/img/illustrations/bus-america.png') }}"
                     alt="Bus Transportes América"
                     class="img-fluid bus-featured-image" />
            </div>

            <!-- Pie Inferior Izquierda: Nombre de la Empresa y Lema -->
            <div class="position-relative z-index-2">
                <h1 class="text-white fw-bold mb-2"
                    style="font-size: 2.5rem; letter-spacing: -0.5px; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);">
                    Transportes AMÉRICA
                </h1>
                <p class="text-white-50 fs-5 mb-0"
                    style="max-width: 580px; line-height: 1.4; text-shadow: 0 1px 6px rgba(0, 0, 0, 0.6);">
                    Servicio exclusivo de transporte interprovincial de pasajeros y viajes. Seguridad, puntualidad y el
                    máximo confort en tu destino.
                </p>
            </div>
        </div>

        <!-- ==============================================
             COLUMNA DERECHA: FORMULARIO DE ACCESO
             ============================================== -->
        <div class="login-form-right">
            <div class="login-form-inner">
                <!-- Título y Subtítulo idénticos a la referencia -->
                <h3 class="form-heading-title">Bienvenido de nuevo 👋</h3>
                <p class="form-heading-subtitle">Inicia sesión en tu cuenta para continuar</p>

                {{-- Alerta de Error de Credenciales --}}
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4 p-3" role="alert"
                        style="border-radius: 8px;">
                        <div class="d-flex align-items-center">
                            <i class="ti ti-alert-circle fs-4 me-2"></i>
                            <span class="small fw-semibold">{{ $errors->first() }}</span>
                        </div>
                    </div>
                @endif

                <!-- Formulario de Autenticación -->
                <form id="formAuthentication" action="{{ route('login') }}" method="POST">
                    @csrf

                    <!-- Campo 1: Nombre de usuario -->
                    <div class="mb-3">
                        <label for="user" class="login-input-label">Nombre de usuario</label>
                        <input type="text" class="form-control custom-login-input @error('user') is-invalid @enderror"
                            id="user" name="user" value="{{ old('user') }}" placeholder="Introduce tu usuario" autofocus
                            required />
                    </div>

                    <!-- Campo 2: Contraseña con toggle -->
                    <div class="mb-3">
                        <label for="password" class="login-input-label">Contraseña</label>
                        <div class="input-group custom-input-group">
                            <input type="password" id="password"
                                class="form-control custom-login-input @error('password') is-invalid @enderror"
                                name="password" placeholder="••••••••••••" required />
                            <span class="input-group-text cursor-pointer" onclick="togglePasswordVisibility()">
                                <i class="ti ti-eye-off" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Botón de Inicio de Sesión -->
                    <button class="btn btn-login-submit d-grid w-100 mt-4" type="submit">
                        Ingresar al Sistema
                    </button>
                </form>

                <!-- Pie de Página de Derechos Reservados -->
                <div class="text-center mt-5 pt-3" style="font-size: 0.82rem; color: #64748b;">
                    &copy; {{ date('Y') }} <strong>TRANSPORTES AMÉRICA</strong>. Todos los derechos reservados.<br />
                    <span class="text-muted" style="font-size: 0.75rem;">v2.0.0</span>
                </div>

            </div>
        </div>

    </div>

    <!-- Core JS -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>

    <!-- Script para Alternar Visibilidad de la Contraseña -->
    <script>
        function togglePasswordVisibility() {
            const pwd = document.getElementById("password");
            const icon = document.getElementById("toggleIcon");
            if (pwd.type === "password") {
                pwd.type = "text";
                icon.classList.remove("ti-eye-off");
                icon.classList.add("ti-eye");
            } else {
                pwd.type = "password";
                icon.classList.remove("ti-eye");
                icon.classList.add("ti-eye-off");
            }
        }
    </script>
</body>

</html>