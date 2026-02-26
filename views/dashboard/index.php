    <?php include_once __DIR__ . '/header.php'; ?>
    <div class="contenedor-boton">
        <a href="/crear-proyectos" class="boton-crear">Crear Proyecto</a>
    </div>
    <?php if (count($proyecto) === 0) { ?>
        <p class="no-proyectos">No Hay Proyectos</p>
    <?php } else { ?>
        <ul class="listado-proyectos">
            <?php foreach ($proyecto as $proyecto) { ?>
                <li class="proyecto">
                    <a href="/proyecto?id=<?php echo $proyecto->url; ?>">
                        <?php echo $proyecto->proyecto; ?>
                    </a>
                </li>
            <?php } ?>
        </ul>
    <?php } ?>

    <?php include_once __DIR__ . '/footer.php'; ?>