<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portal de Ingreso</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column justify-content-center align-items-center vh-100">

  <div class="text-center">
    <h2 class="mb-4">Bienvenido al Portal</h2>

    <a href="{{ route('login.admin') }}" class="btn btn-success btn-lg m-2">Ingreso Admin</a>
    <a href="{{ route('login.inspector') }}" class="btn btn-warning btn-lg m-2">Ingreso Inspector</a>
    <a href="{{ route('login.personal') }}" class="btn btn-primary btn-lg m-2">Ingreso Personal</a>
  </div>

</body>
</html>
