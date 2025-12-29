<?php

include_once (__DIR__ . '/../models/Todo.php');
include_once (__DIR__ . '/../conection.php');

class TodosController
{
  public function index()
  {
    $todos = Todo::show();
    include_once (__DIR__ . '/../views/todos/index.php');
  }

  public function create()
  {
    if ($_POST) {
      $name = $_POST['name'];
      Todo::create($name);
      header('Location:?controller=todos&action=index');
    }
    include_once (__DIR__ . '/../views/todos/create.php');
  }

  public function edit()
  {
    if ($_POST) {
      $id = $_POST['id'];
      $name = $_POST['name'];
      $completed = $_POST['completed'];

      Todo::edit($id, $name, $completed);
      header('Location:?controller=todos&action=index');
    }

    $id = $_GET['id'];
    $todo = Todo::search($id);
    include_once (__DIR__ . '/../views/todos/edit.php');
  }

  public function delete()
  {
    if (isset($_GET)) {
      $id = $_GET['id'];
      Todo::delete($id);
      header('Location:?controller=todos&action=index');
    }
  }
}
