<?php
require_once('../../models/Cliente.php');

$resultado = new cliente();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_usuario'])) {
    $usuarioId = $_POST['id'];
    $resultado->eliminarUsuario($usuarioId);
}

// Obtener la lista de usuarios después de eliminar
$usuarios = $resultado->obtenerUsuarios();
?>

<div class="col-md-12">
    <div class="box box-warning box-solid">
        <div class="box-header with-border">
            <h3 class="box-title">Gestión de Usuarios</h3>
        </div>
        <div class="box-body">

            <a href="/view/Usuarios/agregarUsuario.php" class="btn btn-success mb-3">
                <i class="fas fa-plus"></i> Agregar Usuario
            </a>

            <div class="table-responsive">
                <table id="datatable_users" class="table table-striped">
                    <thead>
                        <tr>
                            <th class="centered">ID</th>
                            <th class="centered">Identificación</th>
                            <th class="centered">Nombre</th>
                            <th class="centered">Apellido(as)</th>
                            <th class="centered">Edad</th>
                            <th class="centered">Teléfono</th>
                            <th class="centered">Correo</th>
                            <th class="centered">Rol</th>
                            <th class="centered">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuariO): ?>
                            <tr>
                                <td><?php echo $usuariO['id'] ?></td>
                                <td><?php echo $usuariO['cedula'] ?></td>
                                <td><?php echo $usuariO['nombre'] ?></td>
                                <td><?php echo $usuariO['apellido'] ?></td>
                                <td><?php echo $usuariO['edad'] ?></td>
                                <td><?php echo $usuariO['telefono'] ?></td>
                                <td><?php echo $usuariO['correo'] ?></td>
                                <td><?php echo $usuariO['rol_tipo'] ?></td>
                                <td>
                                    <a href="/view/Usuarios/editarUsuario.php?id=<?php echo $usuariO['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-pencil"></i>
                                    </a>
                                    <form method="post" action="" style="display:inline;">
                                        <input type="hidden" name="usuario_id" value="<?php echo $usuariO['id']; ?>">
                                        <button type="submit" name="eliminar_usuario" class="btn btn-sm btn-danger">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div><!-- /.box-body -->
    </div><!-- /.box -->
</div>

