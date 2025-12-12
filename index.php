<?php
require_once "autoload.php";

$gestor = new Gestor();
//Crear 50 productos
for ($i=1;$i<=50;$i++){
    $gestor->agregar(new disco(30, "LLNM $i", "anuel aa", $i));
}
for ($i=26;$i<=50;$i++){
    $gestor->agregar(new vinilo(25, "RHLM $i", "anuel aa", $i));
}

//Actualizamos 2 productos
$gestor->actualizar(1, "****", "----");
$gestor->actualizar(2, "****", "----");

//Eliminamos 2 productos
$gestor->eliminar(10);
$gestor->eliminar(40);

//Listamos
foreach ($gestor->listar() as $musica){
    $musica->mostrar();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD PHP con POO y Arrays</title>
</head>
<body>

<!-- LISTADO -->
<h2>Listado de Productos</h2>

<?php if (empty($productos)): ?>
    <p>No hay musica aun.</p>
<?php else: ?>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Titulo</th>
        <th>Valor</th>
    </tr>

    <?php foreach ($musica as $musica): ?>
    <tr>
        <td><?= $musica->getId() ?></td>
        <td><?= $musica->getTitulo() ?></td>
        <td><?= $musica->getValor() ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php endif; ?>

</body>
</html>
