<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Directo - TPLink Bolivia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Login Directo - Sin CSRF</h3>
                    </div>
                    <div class="card-body">
                        <form action="login_direct.php" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="admin@tplinkbolivia.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" value="admin123" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
                        </form>
                        
                        <hr>
                        
                        <h5>Credenciales disponibles:</h5>
                        <ul>
                            <li>admin@tplinkbolivia.com / admin123</li>
                            <li>gerente@tplinkbolivia.com / gerente123</li>
                            <li>tecnico1@tplinkbolivia.com / tecnico123</li>
                        </ul>
                        
                        <a href="/login" class="btn btn-secondary mt-3">Volver al Login Normal</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
