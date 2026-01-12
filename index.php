<?php
require_once "autoload.php";
session_start();

$gestor = new Gestor();

// OPERACIONES DEL CRUD
$accion = $_GET['accion'] ?? null;

if ($accion === 'crear'){
    $id = uniqid();
    $titulo = $_POST['titulo'];
    $artista = $_POST['artista'];

    $musica = new Musica($id, $titulo, $artista);
    $gestor->agregar($musica);

    header("Location: index.php");
    exit;
}

if ($accion === 'editar') {
    $gestor->actualizar($_POST['id'], $_POST['titulo'], $_POST['artista']);
    header("Location: index.php");
    exit;
}

if ($accion === 'eliminar') {
    $gestor->eliminar($_GET['id']);
    header("Location: index.php");
    exit;
}

if ($accion === 'borrar') {
    session_unset();
    header("Location: index.php");
    exit;
}

$musica = $gestor->listar();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD PHP con POO y Arrays</title>
</head>
<body>

<h1>Gestión de Productos</h1>
<hr>
<!-- FORMULARIO CREAR -->
<h2>Crear Producto</h2>

<form method="POST" action="index.php?accion=crear" style="display:inline;">
    Titulo: 
    <input type="text" name="titulo" required>

    Artista: 
    <input type="text" name="artista" required>

    <button type="submit">Agregar</button>
</form>

<hr>

<!-- LISTADO -->
<h2>Listado de Productos</h2>

<?php if (empty($musica)): ?>
    <p>No hay productos aún.</p>
<?php else: ?>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Artista</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($musica as $musica): ?>
    <tr>
        <td><?= $musica->getId() ?></td>
        <td><?= $musica->getTitulo() ?></td>
        <td><?= $musica->getArtista() ?></td>
        <td>
            <!-- Botón Editar -->
            <form method="POST" action="index.php?accion=editar" style="display:inline;">
                <input type="hidden" name="id" value="<?= $musica->getId() ?>">
                Titulo: <input type="text" name="titulo" value="<?= $musica->getTitulo() ?>" required>
                Artista: <input type="text" name="artista" value="<?= $musica->getArtista() ?>" required>
                <button type="submit">Editar</button>
            </form>

            <!-- Botón Eliminar -->
            <a href="index.php?accion=eliminar&id=<?= $musica->getId() ?>">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<?php endif; ?>
<h3>Borrar todos los Productos</h3>
<form method="POST" action="index.php?accion=borrar" style="display:inline;">
    <button type="submit">Borrar</button>
</form>

</body>
</html>
