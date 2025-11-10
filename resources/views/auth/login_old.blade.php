<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | TPLink Bolivia</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow: hidden;
        }
        
        /* Antenas de telecomunicaciones en el fondo */
        .antenna-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800"><g stroke="%23ffffff" stroke-width="2" fill="none" opacity="0.1"><path d="M100 400 L100 100 M80 200 L120 200 M70 300 L130 300"/><circle cx="100" cy="120" r="15"/><circle cx="100" cy="180" r="10"/><circle cx="100" cy="240" r="8"/><path d="M300 500 L300 150 M280 250 L320 250 M270 350 L330 350"/><circle cx="300" cy="170" r="12"/><circle cx="300" cy="220" r="9"/><path d="M500 450 L500 200 M485 300 L515 300 M475 380 L525 380"/><circle cx="500" cy="220" r="14"/><circle cx="500" cy="280" r="11"/><path d="M800 420 L800 180 M785 280 L815 280 M775 360 L825 360"/><circle cx="800" cy="200" r="13"/><circle cx="800" cy="260" r="10"/><path d="M1000 480 L1000 220 M985 320 L1015 320 M975 400 L1025 400"/><circle cx="1000" cy="240" r="16"/><circle cx="1000" cy="300" r="12"/></g></svg>') no-repeat center center;
            background-size: cover;
            pointer-events: none;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            padding: 0;
            max-width: 400px;
            width: 100%;
            border: 1px solid rgba(255,255,255,0.3);
            position: relative;
            z-index: 1;
        }
        
        .login-header {
            text-align: center;
            padding: 50px 40px 30px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .login-header h1 {
            font-size: 2rem;
            font-weight: 300;
            color: #2c3e50;
            margin: 0 0 10px 0;
            letter-spacing: 0.5px;
        }
        
        .login-header p {
            color: #7f8c8d;
            margin: 0;
            font-size: 0.9rem;
            font-weight: 300;
        }
        
        .login-form {
            padding: 40px;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-control {
            border: none;
            border-bottom: 2px solid #ecf0f1;
            border-radius: 0;
            padding: 15px 0;
            background: transparent;
            font-size: 1rem;
            color: #2c3e50;
            transition: all 0.3s ease;
            box-shadow: none;
        }
        
        .form-control:focus {
            outline: none;
            border-bottom-color: #667eea;
            box-shadow: none;
            background: transparent;
        }
        
        .form-control::placeholder {
            color: #bdc3c7;
            font-weight: 300;
        }
        
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 50px;
            color: white;
            font-size: 1rem;
            font-weight: 400;
            transition: all 0.3s ease;
            margin-top: 30px;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 20px 0;
            font-size: 0.9rem;
        }
        
        .form-check {
            display: flex;
            align-items: center;
        }
        
        .form-check-input {
            border: 2px solid #bdc3c7;
            border-radius: 3px;
            margin-right: 8px;
        }
        
        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }
        
        .form-check-label {
            color: #7f8c8d;
            font-weight: 300;
        }
        
        .forgot-password {
            color: #667eea;
            text-decoration: none;
            font-weight: 300;
        }
        
        .forgot-password:hover {
            color: #5a67d8;
            text-decoration: underline;
        }
        
        .input-icon {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            color: #bdc3c7;
            transition: all 0.3s ease;
        }
        
        .form-control:focus + .input-icon {
            color: #667eea;
        }
        
        .form-control {
            padding-left: 35px;
        }
        
        @media (max-width: 480px) {
            .login-container {
                margin: 20px;
                max-width: none;
            }
            
            .login-header {
                padding: 30px 20px 20px;
            }
            
            .login-form {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="antenna-bg"></div>
    
    <div class="login-container">
        <div class="login-header">
            <h1>Iniciar Sesión</h1>
            <p>Accede a tu panel de control</p>
        </div>
        
        <div class="login-form">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <i class="fas fa-user input-icon"></i>
                    <input 
                        type="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="email" 
                        autofocus
                        placeholder="Correo electrónico"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <i class="fas fa-lock input-icon"></i>
                    <input 
                        type="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        placeholder="Contraseña"
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-options">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Recordarme
                        </label>
                    </div>
                    
                    @if (Route::has('password.request'))
                        <a class="forgot-password" href="{{ route('password.request') }}">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>
                
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Iniciar Sesión
                </button>
            </form>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
        
        .form-check-label {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-left: 8px;
        }
        
        .forgot-password {
            color: #3498db;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .forgot-password:hover {
            color: #2980b9;
        }
        
        .company-info {
            text-align: center;
            padding: 20px;
            border-top: 1px solid rgba(0,0,0,0.1);
            background: rgba(52, 152, 219, 0.05);
        }
        
        .company-info small {
            color: #7f8c8d;
            font-size: 0.8rem;
        }
        
        /* Animaciones */
        .login-container {
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                margin: 20px;
                max-width: 100%;
            }
            
            .login-header {
                padding: 30px 30px 15px;
            }
            
            .login-form {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="antenna-bg"></div>
    
    <div class="login-container">
        <div class="login-header">
            <h1>Iniciar Sesión</h1>
            <p>Sistema de Gestión TPLink</p>
        </div>
        
        <div class="login-form">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-floating">
                    <input type="email" class="form-control" id="email" name="email" placeholder=" " value="{{ old('email') }}" required>
                    <label for="email">Usuario o Email</label>
                </div>
                
                <div class="form-floating">
                    <input type="password" class="form-control" id="password" name="password" placeholder=" " required>
                    <label for="password">Contraseña</label>
                </div>
                
                <div class="form-check">
                    <div>
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                            Recordarme
                        </label>
                    </div>
                    <a href="#" class="forgot-password">¿Olvidó su contraseña?</a>
                </div>
                
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Iniciar Sesión
                </button>
            </form>
        </div>
        
        <div class="company-info">
            <small>
                <i class="fas fa-wifi me-1"></i>
                TPLink Bolivia - Sistema de Gestión
                <br>
                <i class="fas fa-calendar me-1"></i>
                {{ date('d/m/Y H:i') }}
            </small>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Efecto de entrada suave
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html>
        
        .login-left .content {
            position: relative;
            z-index: 2;
        }
        
        .login-right {
            padding: 60px;
        }
        
        .logo {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 20px;
            font-size: 16px;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }
        
        .input-group {
            margin-bottom: 20px;
        }
        
        .input-group-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px 0 0 10px;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .form-check {
            margin: 20px 0;
        }
        
        .company-info {
            margin-top: 30px;
            opacity: 0.9;
        }
        
        .company-info h3 {
            margin-bottom: 15px;
        }
        
        .company-info p {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="row g-0">
            <div class="col-md-6 login-left">
                <div class="content">
                    <div class="logo">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h2>TPLink Bolivia</h2>
                    <p class="lead">Sistema de Información Web Centralizado</p>
                    <p>Optimizando el flujo de trabajo, mejorando la eficiencia operativa y garantizando la trazabilidad de los procesos técnicos, comerciales y administrativos.</p>
                    
                    <div class="company-info">
                        <h3>Características del Sistema</h3>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <i class="fas fa-users me-2"></i>
                                <strong>Gestión de Clientes</strong>
                                <p class="small">Control completo de información de clientes y servicios</p>
                            </div>
                            <div class="col-12 mb-3">
                                <i class="fas fa-boxes me-2"></i>
                                <strong>Control de Inventario</strong>
                                <p class="small">Seguimiento de productos y alertas de stock</p>
                            </div>
                            <div class="col-12 mb-3">
                                <i class="fas fa-headset me-2"></i>
                                <strong>Soporte Técnico</strong>
                                <p class="small">Sistema de tickets para atención al cliente</p>
                            </div>
                            <div class="col-12 mb-3">
                                <i class="fas fa-file-invoice-dollar me-2"></i>
                                <strong>Facturación</strong>
                                <p class="small">Gestión completa de facturación y pagos</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 login-right">
                <div class="text-center mb-4">
                    <h3>Iniciar Sesión</h3>
                    <p class="text-muted">Ingresa tus credenciales para acceder al sistema</p>
                </div>
                
                @if(session('error'))
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ session('error') }}
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               name="email" placeholder="Email" value="{{ old('email') }}" required>
                    </div>
                    
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               name="password" placeholder="Contraseña" required>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">
                            Recordar mi sesión
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Iniciar Sesión
                    </button>
                </form>
                
                <div class="text-center mt-4">
                    <small class="text-muted">
                        ¿Problemas para acceder? Contacta al administrador del sistema
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
