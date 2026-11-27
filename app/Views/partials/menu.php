<nav>
  <a href="<?= url('/dashboard') ?>">Inicio</a>
  <a href="<?= url('/profile') ?>">Mi perfil</a>
  <a href="<?= url('/courses') ?>">Cursos</a>
  <a href="<?= url('/logout') ?>">Cerrar sesión</a>
  <span>Usuario: <?= e($_SESSION['user']['name']) ?></span>
</nav>
