    <?php include_once __DIR__ . '/header.php'; ?>



    <button type="button"
        class="agregar-tarea"
        id="agregar-tarea">
        &#43;
    </button>
    <div class="contenedor-sm">
        <div class="contenedor-nueva-tarea">
        </div>

        <div id="filtros" class="filtros">
            <div class="filtros-input">
                <h2>Filtros:</h2>
                <div class="campo">
                    <label for="todas">Tareas</label>
                    <input type="radio"
                        id="todas"
                        name="filtro"
                        value=""
                        checked>
                </div>

                <div class="campo">
                    <label for="completadas">Tareas Completadas</label>
                    <input type="radio"
                        id="completadas"
                        name="filtro"
                        value="1">
                </div>
                                <div class="campo">
                    <label for="pendientes">Tareas Pendientes</label>
                    <input type="radio"
                        id="pendientes"
                        name="filtro"
                        value="0">
                </div>

            </div>
        </div>

        <ul id="listado-tareas" class="listado-tareas"></ul>

    </div>


    <?php include_once __DIR__ . '/footer.php'; ?>

    <?php
    $script .= '
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="build/js/tareas.js"></script>
    ';

    ?>