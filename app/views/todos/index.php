<h2>Bandeja de entrada</h2>
<h3>Bienvenido <?php echo $_SESSION['user_name'] ?></h3>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Completed</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($todos as $todo) { ?>
    <tr>
      <td><?php echo $todo->id ?></td>
      <td><?php echo $todo->name ?></td>
      <td><?php echo $todo->completed ?></td>
      <td>
        <a href="?controller=todos&action=edit&id=<?php echo $todo->id ?>">Editar</a>
        <button onclick="openDialog()">Borrar</button>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>

<dialog id="confirmDialog">
  <form method="dialog">
    <p>¿Seguro desea borrar?</p>
    <a href="?controller=todos&action=delete&id=<?php echo $todo->id ?>">Confirmar</a>
    <button type="reset" onclick="closeDialog()">Cancelar</button>
  </form>
</dialog>

<a href="?controller=todos&action=create">Agregar tarea</a>