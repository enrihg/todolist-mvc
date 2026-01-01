<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>
<body>
  <div class="card position-absolute z-3 top-0 w-100 h-100 py-5">
    <div class="mx-auto">
      <h1 class="text-center mb-4">Todolist-MVC</h1>
      <h2>Login</h2>
      <form class="card-body" action="?controller=users&action=login" method="post">
        <div class="mb-2">
          <label for="email" class="form-label">Email:</label>
          <input id="email" class="form-control" name="email" type="text" required >
        </div>
        <div>
          <label for="password" class="form-label">Contraseña:</label>
          <input id="password" class="form-control" name="password" type="password" required>
        </div>
        <div class="mt-4">
          <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
          <a href="?controller=users&action=showRegisterForm" class="btn btn-secondary">Registro</a>
        </div>
      </form>
        </div>
    </div>
</body>
</html>