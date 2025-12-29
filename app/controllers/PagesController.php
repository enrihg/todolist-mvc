<?php

class PagesController
{
  public function index()
  {
    include_once (__DIR__ . '/../views/pages/index.php');
  }

  public function error()
  {
    include_once (__DIR__ . '/../views/pages/error.php');
  }
}
