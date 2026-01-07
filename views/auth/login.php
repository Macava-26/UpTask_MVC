<div class="contenedor">
    <h1>UP-Task</h1>
    <p class="tagline">Crea y Administra tus Proyectos</p>

    <div class="contenedor-sm">
        <p class="descripcion-pagina">Iniciar Sesión</p>
        <form class="formulario" method="POST" action="/">
            <div class="campo">
                <label for="email">Email</label>
                <input type="email"
                    id="email"
                    placeholder="Tu Email"
                    name="email">
            </div>
            <div class="campo">
                <label for="password">Password</label>
                <input type="password"
                    id="password"
                    placeholder="Tu Password"
                    name="password">
            </div>
            <input type="submit" class="boton" value="Iniciar Sesión">
        </form>

        <div class="acciones">
        <a href="/crear">Aun no tienes una cuenta? Registrate!</a>
        <a href="/olvidar">Olvidaste tu contraseña? Click Aqui!</a>
        </div>
    </div>

</div>