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
            background: linear-gradient(rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)), url('/images/antenas-bg.webp');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow: hidden;
        }
        
        /* Overlay sutil sobre la imagen */
        .antenna-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(102, 126, 234, 0.1);
            pointer-events: none;
            animation: float 20s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(0.5deg); }
        }
        
        /* Señales WiFi flotantes */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 1;
        }
        
        .particle {
            position: absolute;
            width: 30px;
            height: 30px;
            animation: floatUp 15s infinite linear;
        }
        
        /* Crear señales WiFi con CSS */
        .particle::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 50% 80%, transparent 30%, rgba(255, 255, 255, 0.2) 32%, rgba(255, 255, 255, 0.2) 35%, transparent 37%),
                radial-gradient(circle at 50% 80%, transparent 45%, rgba(255, 255, 255, 0.15) 47%, rgba(255, 255, 255, 0.15) 50%, transparent 52%),
                radial-gradient(circle at 50% 80%, transparent 60%, rgba(255, 255, 255, 0.1) 62%, rgba(255, 255, 255, 0.1) 65%, transparent 67%);
        }
        
        .particle::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
        }
        
        .particle:nth-child(1) { left: 10%; width: 25px; height: 25px; animation-delay: -2s; }
        .particle:nth-child(2) { left: 20%; width: 30px; height: 30px; animation-delay: -4s; }
        .particle:nth-child(3) { left: 30%; width: 20px; height: 20px; animation-delay: -6s; }
        .particle:nth-child(4) { left: 40%; width: 28px; height: 28px; animation-delay: -8s; }
        .particle:nth-child(5) { left: 50%; width: 25px; height: 25px; animation-delay: -10s; }
        .particle:nth-child(6) { left: 60%; width: 32px; height: 32px; animation-delay: -12s; }
        .particle:nth-child(7) { left: 70%; width: 22px; height: 22px; animation-delay: -14s; }
        .particle:nth-child(8) { left: 80%; width: 27px; height: 27px; animation-delay: -16s; }
        .particle:nth-child(9) { left: 90%; width: 24px; height: 24px; animation-delay: -18s; }
        
        @keyframes floatUp {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-10vh) rotate(360deg);
                opacity: 0;
            }
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            padding: 0;
            max-width: 480px;
            width: 100%;
            margin: 20px;
            border: 1px solid rgba(255,255,255,0.3);
            animation: slideInUp 0.8s ease-out;
            position: relative;
            z-index: 10;
        }
        
        @keyframes slideInUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .login-header {
            text-align: center;
            padding: 40px 40px 20px 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px 16px 0 0;
            color: white;
        }
        
        .login-header h1 {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .login-header p {
            font-size: 0.9rem;
            opacity: 0.9;
            margin: 0 0 15px 0;
        }
        
        .security-badges {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
        }
        
        .security-badges span {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }
        
        .badge-iso {
            background: rgba(40, 167, 69, 0.3) !important;
            border-color: rgba(40, 167, 69, 0.5) !important;
        }
        
        .badge-secure {
            background: rgba(23, 162, 184, 0.3) !important;
            border-color: rgba(23, 162, 184, 0.5) !important;
        }
        
        .login-form {
            padding: 50px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333333;
            font-size: 0.9rem;
        }
        
        .form-control {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fff;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .form-control.is-invalid {
            border-color: #dc3545;
        }
        
        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 5px;
        }
        
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            background: linear-gradient(135deg, #5a67d8 0%, #6b5b95 100%);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .form-check {
            margin: 20px 0;
        }
        
        .form-check-input {
            margin-right: 8px;
        }
        
        .form-check-label {
            font-size: 0.9rem;
            color: #333333;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-muted {
            color: #333333;
            font-size: 0.85rem;
        }
        
        .logo-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
            opacity: 0.9;
            color: white;
        }
        
        .alert {
            padding: 12px 16px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 0.9rem;
        }
        
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        
        @media (max-width: 480px) {
            .login-container {
                margin: 10px;
                max-width: 100%;
            }
            
            .login-header {
                padding: 30px 30px 15px 30px;
            }
            
            .login-form {
                padding: 30px;
            }
        }
        
        .footer-copyright {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(15px);
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            padding: 15px 0;
            text-align: center;
            z-index: 1000;
        }
        
        .footer-copyright p {
            margin: 0;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
            font-weight: 300;
            letter-spacing: 0.5px;
        }
        
        .footer-copyright .brand {
            color: #fff;
            font-weight: 500;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }
        
        .footer-copyright .security-info {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 400;
        }
        
        .footer-copyright .year {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
            margin-top: 3px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="antenna-bg"></div>
    
    <!-- Partículas flotantes -->
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>
    
    <div class="login-container">
        <div class="login-header">
            <div class="logo-icon">
                <i class="fas fa-wifi"></i>
            </div>
            <h1>TPLink Bolivia</h1>
            <p>Sistema de Gestión Web Centralizado</p>
            <div class="security-badges">
                <span class="badge-iso"><i class="fas fa-shield-alt"></i> ISO 27001</span>
                <span class="badge-secure"><i class="fas fa-lock"></i> Seguro</span>
            </div>
        </div>
        
        <div class="login-form">
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="current-password">
                    @error('password')
                        <span class="invalid-feedback">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        Recordarme
                    </label>
                </div>

                <button type="submit" class="btn-login">
                    Iniciar Sesión
                </button>
            </form>
            
            <div class="text-center" style="margin-top: 20px;">
                <p class="text-muted">
                    <i class="fas fa-shield-alt"></i>
                    Sistema de Gestión Seguro<br>
                    <small>Tecnología Confiable • {{ date('Y') }}</small>
                </p>
            </div>
        </div>
    </div>

    <!-- Footer con derechos de autor -->
    <div class="footer-copyright">
        <p>
            Desarrollado y mejorado por <span class="brand">Wispnett</span> 
            <span class="year">© {{ date('Y') }}</span>
        </p>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
