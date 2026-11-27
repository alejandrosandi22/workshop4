<?php $title = 'Cursos'; ?>
<h1>Cursos</h1>

<p><a class="button" href="<?= url('/courses/create') ?>">Crear Curso</a></p>

<table>
  <thead>
    <tr>
      <th>Nombre</th>
      <th>Código</th>
      <th>Id Carrera</th>
      <th>Créditos</th>
      <th>Descripción</th>
      <th>Opciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($courses as $course): ?>
      <tr>
        <td><?= e($course['name']) ?></td>
        <td><?= e($course['code']) ?></td>
        <td><?= e($course['career_id']) ?> - <?= e($course['career_name']) ?></td>
        <td><?= e($course['credits']) ?></td>
        <td><?= e($course['description']) ?></td>
        <td class="actions">
          <a class="button" href="<?= url('/courses/' . $course['id'] . '/edit') ?>">Editar</a>
          <form action="<?= url('/courses/' . $course['id'] . '/delete') ?>" method="POST">
            <button type="submit">Eliminar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
