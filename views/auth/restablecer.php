<div class="contenedor restablecer">
    <?php include_once __DIR__ . '/../templates/nombre-sitio.php';?>

    <div class="contenedor-sm">
        <p class="descripcion-pagina">Restablecer Password</p>
        <form class="formulario" method="POST" action="/restablecer">
            <div class="campo">
                <label for="password">Nuevo Password:</label>
                <input type="password"
                    id="password"
                    placeholder="Nuevo Password"
                    name="password">
            </div>
                        <div class="campo">
                <label for="password1">Confirmar Password:</label>
                <input type="password1"
                    id="password1"
                    placeholder="Confirmar Password"
                    name="password1">
            </div>
            <input type="submit" class="boton" value="Actualizar Password">
        </form>

        <div class="acciones">
        <a href="/crear">Aun no tienes una cuenta? Registrate!</a>
        <a href="/olvide">Olvidaste tu contraseña?</a>
        </div>
    </div>
</div>