<div class="contenedor crear">
    <?php include_once __DIR__ . '/../templates/nombre-sitio.php'; ?>

    <div class="contenedor-sm">
        <p class="descripcion-pagina">Crear Cuenta</p>

    <?php include_once __DIR__ . '/../templates/alertas.php'; ?>

        <form class="formulario" method="POST" action="/crear">
            <div class="campo">
                <label for="nombre">Nombre:</label>
                <input type="text"
                    id="nombre"
                    placeholder="Tu Nombre"
                    name="nombre"
                    value="<?php echo $usuario->nombre; ?>">
                    
            </div>
            <div class="campo">
                <label for="email">Email:</label>
                <input type="email"
                    id="email"
                    placeholder="Tu Email"
                    name="email"
                    value="<?php echo $usuario->email; ?>">
            </div>

            <div class="campo">
                <label for="password">Password:</label>
                <input type="password"
                    id="password"
                    placeholder="Tu Password"
                    name="password">
            </div>
            <div class="campo">
                <label for="password2">Confirmar Password:</label>
                <input type="password"
                    id="password2"
                    placeholder="Confirmar Password"
                    name="password2">
            </div>
            <input type="submit" class="boton" value="Crear cuenta">
        </form>

        <div class="acciones">
            <a href="/">Ya tienes una cuenta? Inicia Sesión</a>
            <a href="/olvide">Olvidaste tu contraseña?</a>
        </div>
    </div>
</div>