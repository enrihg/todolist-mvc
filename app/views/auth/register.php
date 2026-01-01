<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
</head>
<body>
  <div class="card position-absolute z-3 top-0 w-100 h-100 py-5">
    <div class="mx-auto">
      <h1 class="text-center mb-4">Todolist-MVC</h1>
      <h2>Registro</h2>
      <form class="card-body" action="?controller=users&action=register" method="post">
        <div class="mb-2">
          <label for="firstName" class="form-label">Nombre:</label>
          <input id="firstName" class="form-control" name="firstName" type="text" required>
        </div>
        <div class="mb-2">
          <label for="lastName" class="form-label">Apellido:</label>
          <input id="lastName" class="form-control" name="lastName" type="text" required>
        </div>
        <div class="mb-2">
          <label for="email" class="form-label" >Email:</label>
          <input id="email" class="form-control" name="email" type="email" required>
        </div>
        <div class="mb-2">
          <label for="password" class="form-label">Contraseña:</label>
          <input id="password" class="form-control" name="password" type="password" required>
        </div>
        <div class="mb-2">
          <label for="confirmPassword" class="form-label">Confirmar contraseña:</label>
          <input id="confirmPassword" class="form-control" name="confirmPassword" type="password" required >
        </div>
        <button type="submit" class="btn btn-success mt-2">Registro</button>
      </form>
    </div>
  </div>
</body>
</html>