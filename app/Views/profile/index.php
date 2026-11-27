<?php $title = 'Mi perfil'; ?>
<h1>Mi perfil</h1>
<p><strong>Nombre:</strong> <?= e($user['name']) ?></p>
<p><strong>Apellido:</strong> <?= e($user['lastname']) ?></p>
<p><strong>Correo:</strong> <?= e($user['email']) ?></p>
