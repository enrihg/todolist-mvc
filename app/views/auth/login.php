<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>
<body>
  <h2>Login</h2>
  <form action="?controller=users&action=login" method="post">
    <div>
      <label for="email">Email:</label>
      <input id="email" name="email" type="text" >
    </div>
    <div>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" >
    </div>
    <button type="submit">Login</button>
    <a href="?controller=users&action=showRegisterForm">Register</a>
  </form>
</body>
</html>