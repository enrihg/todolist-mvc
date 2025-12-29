<?php
class User
{
  public static function login()
  {
    $errores = array();
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;
    $login = false;

    if (empty($email)) {
      $errors['email'] = 'Debe ingresar email';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors['email'] = 'Formato de email incorrecto';
    }
    if (empty($password)) {
      $errors['password'] = 'Debe Ingresar password';
    }

    if (empty($errores)) {
      try {
        $dbConection = DB::createInstance();
        $sql = $dbConection->prepare('SELECT * FROM users WHERE email = ?');
        $sql->execute(array($email));
        $users = $sql->fetchAll(PDO::FETCH_ASSOC);

        foreach ($users as $user) {
          if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['firstName'];
            $login = true;
          }
        }

        if ($login) {
          echo 'existe en la db';
          header('Location:?controller=todos&action=index');
        } else {
          echo 'no existe en la db';
        }
      } catch (PDOException $e) {
        echo 'error de conexión' . $e->getMessage();
      }
    } else {
      foreach ($errors as $error) {
        echo $error . '<br/>';
        echo "<a href='?controller=users&action=showLoginForm'>Regresar</a>";
      }
    }
  }

  public static function logout()
  {
    if (isset($_SESSION)) {
      session_destroy();
      header('Location:?controller=users&action=showLoginForm');
    } else {
      echo 'no pasa nada';
    }
  }

  public static function register()
  {
    $errors = array();
    $firstName = isset($_POST['firstName']) ? $_POST['firstName'] : null;
    $lastName = isset($_POST['lastName']) ? $_POST['lastName'] : null;
    $email = isset($_POST['email']) ? $_POST['email'] : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;
    $confirmPassword = isset($_POST['confirmPassword']) ? $_POST['confirmPassword'] : null;
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Validación de campos
    if (empty($firstName)) {
      $errors['firstName'] = 'Debe ingresar nombre';
    }
    if (empty($lastName)) {
      $errors['lastName'] = 'Debe ingresar apellido';
    }
    if (empty($email)) {
      $errors['email'] = 'Debe ingresar email';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors['email'] = 'Formato de email incorrecto';
    }
    if (empty($password)) {
      $errors['password'] = 'Debe Ingresar password';
    }
    if (empty($confirmPassword)) {
      $errors['confirmPassword'] = 'Confirme la contraseña';
    } elseif ($password !== $confirmPassword) {
      $errors['confirmPassword'] = 'La contraseña no coincide';
    };

    foreach ($errors as $error) {
      echo $error . '<br/>';
    }

    if (empty($errors)) {
      try {
        $dbConection = DB::createInstance();
        $sql = $dbConection->prepare('INSERT INTO users (firstName, lastName, email, password) VALUES (?, ?, ?, ?)');
        $sql->execute(array($firstName, $lastName, $email, $passwordHash));
      } catch (PDOException $e) {
        echo 'error de conexión' . $e->getMessage();
      }
    } else {
      echo "<a href='?controller=users&action=showRegisterForm'>Regresar</a>";
    }

    // return $errors;
  }
}
