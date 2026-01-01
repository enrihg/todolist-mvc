<?php

include_once (__DIR__ . '/../models/User.php');
include_once (__DIR__ . '/../conection.php');

class UsersController
{
  public function showLoginForm()
  {
    include_once (__DIR__ . '/../views/auth/login.php');
  }

  public function login()
  {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $user = User::login();
    }
  }

  public function logout()
  {
    User::logout();
  }

  public function showRegisterForm()
  {
    include_once (__DIR__ . '/../views/auth/register.php');
  }

  public function register()
  {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      User::register();
      header('Location:?controller=users&action=showLoginForm');
    }
  }
}
