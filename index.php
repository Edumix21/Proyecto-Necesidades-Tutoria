<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio de Sesión</title>
  <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css">
  <link rel="stylesheet" type="text/css" href="alertifyjs/css/alertify.css">
  <link rel="stylesheet" type="text/css" href="alertifyjs/css/themes/default.css">
  <script src="librerias/jquery-3.7.1.js"></script>
  <script src="librerias/alertify.js"></script>
  <script src="librerias/alertify.min.js"></script>
  <script src="bootstrap/bootstrap-5.1.3-dist/js/bootstrap.js"></script>
  <script src="./js/funciones.js"></script>
</head>
<body>
  <!-- HEADER -->
  <div class="container d-flex justify-content-center">
    <div>
      <h1 style="font-family: 'Red Hat Display', serif;">Inicio de Sesión</h1>
      <hr class="border border-danger border-2 opacity-50 w-100">
    </div>
  </div>
  <!-- Formulario de Login -->
  <div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 400px;">
      <form action="utilities/login.php" method="POST">
        <div class="mb-3">
          <label for="usuario" class="form-label">Usuario</label>
          <input type="text" class="form-control" id="usuario" name="usuario" required>
        </div>
        <div class="mb-3">
          <label for="contraseña" class="form-label">Contraseña</label>
          <input type="password" class="form-control" id="contraseña" name="contraseña" required>
        </div>
        <button type="submit" class="btn btn-primary">Ingresar</button>
      </form>
    </div>
  </div>
</body>
</html>
