<?php

include_once (__DIR__ . '/../config/config.php');

class DB
{
  private static $instance = NULL;

  public static function createInstance()
  {
    $host = DB_HOST;
    $dbname = DB_NAME;
    $user = DB_USER;
    $pass = DB_PASSWORD;

    // HACER MANEJO DE ERRORES

    if (!isset(self::$instance)) {
      self::$instance = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
      // echo 'conexión realizada';
    }
    return self::$instance;
  }
}
