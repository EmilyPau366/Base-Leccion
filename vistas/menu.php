<?php include __DIR__ . '/layout/header.php'; ?>
<div class="container mt-5">
    <h2 class="m-0">Menu Principal</h2>
    <a class="btn btn-outline-primary" href="index.php?accion=logout">Cerrar Sesion</a>
    <p>
        Bienvenido, <?= isset($_SESSION['usuario'])? $_SESSION['usuario']: 'Usuario'?>
    </p>
</div>
<?php include __DIR__ . '/layout/footer.php'; ?>