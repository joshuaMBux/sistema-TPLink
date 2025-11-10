<?php
require_once '../vendor/autoload.php';

// Inicializar Laravel
$app = require_once '../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

if ($_POST) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Buscar usuario
    $user = User::where('email', $email)->first();
    
    if ($user && Hash::check($password, $user->password)) {
        // Login exitoso
        Auth::login($user);
        
        // Redirigir al dashboard
        header('Location: /dashboard');
        exit;
    } else {
        // Login fallido
        echo "Credenciales incorrectas";
        echo "<br><a href='login_simple.php'>Volver</a>";
    }
} else {
    header('Location: login_simple.php');
}
?>
