<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
</head>
<body>
  <h2>Register</h2>
  <form action="?controller=users&action=register" method="post">
    <div>
      <label for="firstName">First name:</label>
      <input id="firstName" name="firstName" type="text">
    </div>
    <div>
      <label for="lastName">Last name:</label>
      <input id="lastName" name="lastName" type="text">
    </div>
    <div>
      <label for="email">Email:</label>
      <input id="email" name="email" type="email"  >
    </div>
    <div>
      <label for="password">Password:</label>
      <input id="password" name="password" type="password" >
    </div>
    <div>
      <label for="confirmPassword">Confirm password:</label>
      <input id="confirmPassword" name="confirmPassword" type="password"  >
    </div>
    <button type="submit">Register</button>
  </form>
</body>
</html>