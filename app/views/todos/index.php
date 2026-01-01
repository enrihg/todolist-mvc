<h2 class="m-2">Bienvenido <?php echo $_SESSION['user_name'] ?></h3>
<table class="table px-4">
  <thead>
    <tr>
      <th>Tarea</th>
      <!-- <th>Completed</th> -->
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($todos as $todo) { ?>
    <tr>
      <td><?php echo $todo->name ?></td>
      <!-- <td><?php echo $todo->completed ?></td> -->
      <td>
        <a class="btn btn-primary" href="?controller=todos&action=edit&id=<?php echo $todo->id ?>">Editar</a>
        <button class="btn btn-secondary" onclick="openDialog()">Borrar</button>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<dialog id="confirmDialog">
  <form method="dialog">
    <p>¿Seguro desea borrar tarea?</p>
    <a class="btn btn-primary" href="?controller=todos&action=delete&id=<?php echo $todo->id ?>">Confirmar</a>
    <button class="btn btn-secondary" type="reset" onclick="closeDialog()">Cancelar</button>
  </form>
</dialog>

<div class="text-center"><a class="btn btn-primary" href="?controller=todos&action=create">Agregar tarea</a></div>