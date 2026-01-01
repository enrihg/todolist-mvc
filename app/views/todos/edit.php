<h2>Editar tarea</h2>
<form action="" method="post">
  <!-- <div>
    <label for="id" class="form-label">ID:</label>
    <input id="id" class="form-control" name="id" type="text" value="<?php echo $todo->id ?>" readonly>
  </div> -->
  <div>
    <label for="name" class="form-label">Nombre de la tarea:</label>
    <input id="name" class="form-control" name="name" type="text" value="<?php echo $todo->name ?>" required>
  </div>
  <!-- <div>
    <label for="completed" class="form-label" >Completed:</label>
    <input id="completed" class="form-control" name="completed" type="text" value="<?php echo $todo->completed ?>" readonly>
  </div> -->
  <div class="mt-3 text-center">
    <button class="btn btn-primary" type="submit">Confirmar</button>
    <a class="btn btn-secondary" href="?controller=todos&action=index">Cancelar</a>
  </div>
</form>
