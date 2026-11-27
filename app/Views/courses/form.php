<?php if ($error !== ''): ?>
  <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form action="<?= e($action) ?>" method="POST">
  <p>
    <label for="name">Nombre</label>
    <input type="text" id="name" name="name" required value="<?= e($course['name']) ?>">
  </p>
  <p>
    <label for="code">Código de curso</label>
    <input type="text" id="code" name="code" required value="<?= e($course['code']) ?>">
  </p>
  <p>
    <label for="career_id">Carrera</label>
    <select id="career_id" name="career_id" required>
      <option value="">-- Seleccione --</option>
      <?php foreach ($careers as $career): ?>
        <option value="<?= e($career['id']) ?>" <?= (int) $career['id'] === (int) $course['career_id'] ? 'selected' : '' ?>>
          <?= e($career['id']) ?> - <?= e($career['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </p>
  <p>
    <label for="credits">Créditos</label>
    <input type="number" id="credits" name="credits" min="1" required value="<?= e($course['credits']) ?>">
  </p>
  <p>
    <label for="description">Descripción del curso</label>
    <textarea id="description" name="description" rows="4"><?= e($course['description']) ?></textarea>
  </p>
  <button type="submit"><?= e($submitLabel) ?></button>
  <a href="<?= url('/courses') ?>">Cancelar</a>
</form>
