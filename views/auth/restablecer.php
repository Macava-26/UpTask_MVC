<div class="contenedor restablecer">
    <?php include_once __DIR__ . '/../templates/nombre-sitio.php'; ?>

    <div class="contenedor-sm">
        <p class="descripcion-pagina">Restablecer Password</p>

        <?php include_once __DIR__ . '/../templates/alertas.php'; ?>

        <?php if ($mostrar) {  ?>

            <form class="formulario" method="POST">
                <div class="campo">
                    <label for="password">Nuevo Password:</label>
                    <input type="password"
                        id="password"
                        placeholder="Nuevo Password"
                        name="password">
                </div>
                <div class="campo">
                    <label for="password2">Confirmar Password:</label>
                    <input type="password2"
                        id="password2"
                        placeholder="Confirmar Password"
                        name="password2">
                </div>
                <input type="submit" class="boton" value="Actualizar Password">
            </form>
        <?php } ?>

        <div class="acciones">
            <a href="/crear">Aun no tienes una cuenta? Registrate!</a>
            <a href="/olvide">Olvidaste tu contraseña?</a>
        </div>
    </div>
</div>