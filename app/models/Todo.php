<?php
class Todo
{
  public $id;
  public $name;
  public $completed;

  public function __construct($id, $name, $completed)
  {
    $this->id = $id;
    $this->name = $name;
    $this->completed = $completed;
  }

  public static function show()
  {
    $todolist = [];
    $dbConection = DB::createInstance();
    $sql = $dbConection->prepare('SELECT * FROM todos WHERE user_id = ?');
    $sql->execute(array($_SESSION['user_id']));

    foreach ($sql->fetchAll() as $todo) {
      $todolist[] = new Todo($todo['id'], $todo['name'], $todo['completed']);
    }

    return $todolist;
  }

  public static function create($name)
  {
    $dbConection = DB::createInstance();
    $sql = $dbConection->prepare('INSERT INTO todos(name, user_id) VALUES(?, ?)');
    $sql->execute(array($name, $_SESSION['user_id']));
  }

  public static function search($id)
  {
    $dbConection = DB::createInstance();
    $sql = $dbConection->prepare('SELECT * FROM todos WHERE id=?');
    $sql->execute(array($id));
    $todo = $sql->fetchObject();

    return $todo;
  }

  public static function edit($id, $name, $completed)
  {
    $dbConection = DB::createInstance();
    $sql = $dbConection->prepare('UPDATE todos SET name=?, completed=? WHERE id=?');
    $sql->execute(array($name, $completed, $id));
  }

  public static function delete($id)
  {
    $dbConection = DB::createInstance();
    $sql = $dbConection->prepare('DELETE FROM todos WHERE id= ?');
    $sql->execute(array($id));
  }
}
