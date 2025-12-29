<h2>Editar Todo</h2>
<form action="" method="post">
  <div>
    <label for="id">ID:</label>
    <input id="id" name="id" type="text" value="<?php echo $todo->id ?>" readonly>
  </div>
  <div>
    <label for="name">Edit name:</label>
    <input id="name" name="name" type="text" value="<?php echo $todo->name ?>" required>
  </div>
  <div>
    <label for="completed">Completed</label>
    <input id="completed" name="completed" type="text" value="<?php echo $todo->completed ?>" readonly>
  </div>
  <button type="submit">Edit</button>
  <a href="?controller=todos&action=index">Cancel</a>
</form>
