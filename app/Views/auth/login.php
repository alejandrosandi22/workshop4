<?php $title = 'Iniciar sesión'; ?>
<h1>Iniciar sesión</h1>

<?php if ($error !== ''): ?>
  <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form action="<?= url('/login') ?>" method="POST">
  <p>
    <label for="email">Correo</label>
    <input type="email" id="email" name="email" required>
  </p>
  <p>
    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required>
  </p>
  <button type="submit">Entrar</button>
</form>
