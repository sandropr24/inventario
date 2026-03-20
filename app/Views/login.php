<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login - Sistema de Inventario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#f5f5f5;
}

.login-box{
width:400px;
margin:auto;
margin-top:120px;
padding:30px;
background:white;
border-radius:10px;
box-shadow:0px 0px 10px rgba(0,0,0,0.1);
}
</style>

</head>
<body>

<div class="login-box">

<h3 class="text-center mb-4">Sistema de Inventario</h3>

<form action="/login" method="post">

<div class="mb-3">
<label class="form-label">Correo</label>
<input type="email" name="correo" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Contraseña</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="d-grid">
<button type="submit" class="btn btn-primary">
Iniciar Sesión
</button>
</div>

</form>

</div>

</body>
</html>