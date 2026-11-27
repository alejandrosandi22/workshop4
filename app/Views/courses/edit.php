<?php
$title = 'Editar curso';
$action = url('/courses/' . $course['id'] . '/update');
$submitLabel = 'Guardar cambios';
?>
<h1>Editar curso</h1>
<?php require __DIR__ . '/form.php'; ?>
