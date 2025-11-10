<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test - TPLink Bolivia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Test de Acceso</h3>
                    </div>
                    <div class="card-body">
                        <h5>Credenciales de Prueba:</h5>
                        <ul>
                            <li><strong>Email:</strong> admin@wispnett.com</li>
                            <li><strong>Contraseña:</strong> admin123</li>
                        </ul>
                        
                        <hr>
                        
                        <h5>Verificación de Base de Datos:</h5>
                        <?php
                        try {
                            require_once '../vendor/autoload.php';
                            
                            // Inicializar Laravel
                            $app = require_once '../bootstrap/app.php';
                            $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
                            $kernel->bootstrap();
                            
                            // Verificar usuarios
                            $users = \App\Models\User::all();
                            echo '<p>Usuarios en base de datos: ' . $users->count() . '</p>';
                            
                            foreach ($users as $user) {
                                echo '<p>Usuario: ' . $user->email . ' - Rol: ' . $user->rol . '</p>';
                            }
                            
                            // Verificar hash
                            $admin = \App\Models\User::where('email', 'admin@wispnett.com')->first();
                            if ($admin) {
                                $passwordCheck = \Illuminate\Support\Facades\Hash::check('admin123', $admin->password);
                                echo '<p>Password válido: ' . ($passwordCheck ? 'Sí' : 'No') . '</p>';
                            } else {
                                echo '<p>Usuario admin no encontrado</p>';
                            }
                            
                        } catch (Exception $e) {
                            echo '<p class="text-danger">Error: ' . $e->getMessage() . '</p>';
                        }
                        ?>
                        
                        <hr>
                        
                        <a href="/login" class="btn btn-primary">Ir a Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
