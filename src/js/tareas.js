(function () {

    obtenerTareas();
    let tareas = [];
    let filtradas = [];

    //Boton de Modal "Agregar Tareas"
    const nuevaTareaBtn = document.querySelector('#agregar-tarea');
    nuevaTareaBtn.addEventListener('click', function () {
        mostrarFormulario();
    });

    //Filtros de busqueda
    const filtros = document.querySelectorAll('#filtros input[type="radio"]')
    filtros.forEach(radio => {
        radio.addEventListener('input', filtrarTareas);
    });

    function filtrarTareas(e) {
        const filtro = e.target.value;

        if (filtro !== '') {
            filtradas = tareas.filter(tarea => tarea.estado === filtro);
        } else {
            filtradas = [];
        }
        mostrarTareas();
    }


    async function obtenerTareas() {
        try {
            const id = obtenerProyecto();
            const url = `/api/tareas?id=${id}`;
            const respuesta = await fetch(url);
            const resultado = await respuesta.json();

            tareas = resultado.tareas;
            mostrarTareas();

        } catch (error) {

            console.log(error);
        }
    }

    function mostrarTareas() {
        limpiarTareas();
        totalPendientes();
        totalCompletas();

        const arrayTareas = filtradas.length ? filtradas : tareas;

        if (arrayTareas.length === 0) {
            const contenedorTareas = document.querySelector('#listado-tareas');

            const textoNoTareas = document.createElement('LI');
            textoNoTareas.textContent = 'No hay Tareas';
            textoNoTareas.classList.add('no-tareas');
            contenedorTareas.appendChild(textoNoTareas);
            return;
        }
        const estados = {
            0: 'pendiente',
            1: 'completa'
        }
        arrayTareas.forEach(tarea => {
            const contenedorTarea = document.createElement('LI');
            contenedorTarea.dataset.tareaId = tarea.id;
            contenedorTarea.classList.add('tarea');

            const nombreTarea = document.createElement('P');
            nombreTarea.textContent = tarea.nombre;
            nombreTarea.ondblclick = function () {
                mostrarFormulario(editar = true, { ...tarea });
            }

            const opcionesDiv = document.createElement('DIV');
            opcionesDiv.classList.add('opciones')

            //Botones
            const btnEstadoTarea = document.createElement('BUTTON');
            btnEstadoTarea.classList.add('estado-tarea');
            btnEstadoTarea.classList.add(`${estados[tarea.estado]}`)
            btnEstadoTarea.textContent = estados[tarea.estado];
            btnEstadoTarea.dataset.estadoTarea = tarea.estado;
            btnEstadoTarea.ondblclick = function () {
                cambiarEstadoTarea({ ...tarea });

            }

            const btnEliminarTarea = document.createElement('BUTTON');
            btnEliminarTarea.classList.add('eliminar-tarea');
            btnEliminarTarea.dataset.idTarea = tarea.id;
            btnEliminarTarea.textContent = 'Eliminar';
            btnEliminarTarea.ondblclick = function () {
                confirmarEliminarTarea({ ...tarea });

            }

            opcionesDiv.appendChild(btnEstadoTarea);
            opcionesDiv.appendChild(btnEliminarTarea);

            contenedorTarea.appendChild(nombreTarea);
            contenedorTarea.appendChild(opcionesDiv);

            const listadoTareas = document.querySelector('#listado-tareas');
            listadoTareas.appendChild(contenedorTarea);


        });

    }
    function totalCompletas() {
        const totalCompletas = tareas.filter(tarea => tarea.estado === "1");
        const completasRadio = document.querySelector('#completadas');

        if (totalCompletas.length === 0) {
            completasRadio.disabled = true;
        } else {
            completasRadio.disabled = false;
        }
    }

    function totalPendientes() {
        const totalPendientes = tareas.filter(tarea => tarea.estado === "0");
        const pendientesRadio = document.querySelector('#pendientes');

        if (totalPendientes.length === 0) {
            pendientesRadio.disabled = true;
        } else {
            pendientesRadio.disabled = false;
        }
    }

    function mostrarFormulario(editar = false, tarea = {}) {
        console.log(tarea);
        const modal = document.createElement('DIV');
        modal.classList.add('modal');
        modal.innerHTML = `
            <form class="formulario nueva-tarea">
                    <legend>${editar ? 'Editar Tarea' : 'Agregar Nueva Tarea'}</legend>
                <div class="campo">
                    <label>Tarea:</label>
                    <input
                        type="text"
                        name="tarea"
                        placeholder="${tarea.nombre ? 'Editar Tarea' : 'Agregar Tarea'}"
                        id="tarea"
                        value="${tarea.nombre ? tarea.nombre : ''}"
                        />
                </div>  
                <div class="opciones">
                    <input 
                    type="submit" 
                    class="submit-tarea" 
                    value="${tarea.nombre ? 'Guardar Cambios' : 'Agregar Tarea'}"/>
                    <button 
                    type="button" 
                    class="cerrar-modal">Cancelar</button>
                </div>
            </form>
        `;

        setTimeout(() => {
            const formulario = document.querySelector('.formulario');
            formulario.classList.add('animar');
        }, 0);


        modal.addEventListener('click', function (e) {
            e.preventDefault();

            if (e.target.classList.contains('cerrar-modal')) {
                const formulario = document.querySelector('.formulario');
                formulario.classList.add('cerrar');
                setTimeout(() => {
                    modal.remove();
                }, 0);
            }
            if (e.target.classList.contains('submit-tarea')) {
                // Obtener el valor del input. Se usa 'nombreTarea' (string) para no sobrescribir
                // el objeto 'tarea' del parámetro que contiene {id, nombre, estado, proyectoId}
                const nombreTarea = document.querySelector('#tarea').value.trim();

                if (nombreTarea === '') {
                    //Mostrar alerta de error
                    mostrarAlerta('Escribe el nombre de la Tarea', 'error',
                        document.querySelector('.formulario legend'));
                    return;
                }

                if (editar) {
                    // Actualizar el nombre en el objeto tarea y enviarlo al servidor
                    tarea.nombre = nombreTarea;
                    actualizarTarea(tarea);
                } else {
                    // Agregar nueva tarea enviando solo el string del nombre
                    agregarTarea(nombreTarea);
                }

                // submitFormularioNT();
            }
        })

        document.querySelector('.dashboard').appendChild(modal);
    }
    // function submitFormularioNT() {
    //     const tarea = document.querySelector('#tarea').value.trim();

    //     if (tarea === '') {
    //         //Mostrar alerta de error
    //         mostrarAlerta('Escribe el nombre de la Tarea', 'error',
    //             document.querySelector('.formulario legend'));
    //         return;
    //     }
    //     agregarTarea(tarea);
    // }

    function mostrarAlerta(mensaje, tipo, referencia) {


        const alertaPrevia = document.querySelector('.alerta');
        if (alertaPrevia) {
            alertaPrevia.remove();
        }

        const alerta = document.createElement('DIV');
        alerta.classList.add('alerta', tipo);
        alerta.textContent = mensaje;


        //Inserta alerta antes del Legend
        referencia.parentElement.insertBefore(alerta, referencia.nextElementSibling);

        //Eliminar alerta de la vista
        setTimeout(() => {
            alerta.remove();
        }, 3000);
    }

    //Enlaza a un servidor para añadir Tareas
    async function agregarTarea(tarea) {
        //Construir peticion
        const datos = new FormData();
        datos.append('nombre', tarea);
        datos.append('proyectoId', obtenerProyecto());

        try {
            const url = '/api/tarea'
            const respuesta = await fetch(url, {
                method: 'POST',
                body: datos
            });
            const resultado = await respuesta.json();

            mostrarAlerta(resultado.mensaje, resultado.tipo,
                document.querySelector('.formulario legend'));

            if (resultado.tipo === 'exito') {
                const modal = document.querySelector('.modal');
                setTimeout(() => {
                    modal.remove();
                }, 1000);

                // Aquí puedes agregar la tarea al DOM si quieres mostrarla inmediatamente
                // Al agregar correctamente, vuelve a obtener las tareas del backend para asegurar sincronización
                await obtenerTareas();
            }

        } catch (error) {
            console.log(error);
        }
    }

    function cambiarEstadoTarea(tarea) {
        const nuevoEstado = tarea.estado === "1" ? "0" : "1";
        tarea.estado = nuevoEstado;
        actualizarTarea(tarea);

    }

    async function actualizarTarea(tarea) {
        const { estado, id, nombre, proyectoId } = tarea;

        const datos = new FormData();
        datos.append('id', id);
        datos.append('nombre', nombre);
        datos.append('estado', estado);
        datos.append('proyectoId', obtenerProyecto());

        try {
            const url = 'http://localhost:3000/api/tarea/actualizar';

            const respuesta = await fetch(url, {
                method: 'POST',
                body: datos
            });
            const resultado = await respuesta.json();
            // console.log(resultado);
            if (resultado.respuesta.tipo === 'exito') {
                // Mostrar alerta de éxito
                Swal.fire(
                    resultado.respuesta.mensaje,
                    resultado.respuesta.mensaje,
                    'success'
                );

                // Cerrar modal solo si existe (cuando se edita nombre hay modal, cuando se cambia estado no)
                const modal = document.querySelector('.modal');
                if (modal) {
                    modal.remove();
                }

                // Código anterior - Solo actualizaba el estado manualmente, no sincronizaba nombre desde servidor
                // Problema: No reflejaba cambios de nombre hasta recargar página
                // tareas = tareas.map(tareaMemoria => {
                //     if (tareaMemoria.id === id) {
                //         tareaMemoria.estado = estado;
                //     }
                //     return tareaMemoria;
                // });
                // mostrarTareas();

                // Solución: Obtener todas las tareas actualizadas desde el servidor
                // Esto sincroniza nombre, estado y cualquier otro cambio + actualiza el DOM
                await obtenerTareas();
            }
        } catch (error) {
            console.log(error);
        }

    }

    function confirmarEliminarTarea(tarea) {
        Swal.fire({
            title: "Estas seguro de Eliminar Tarea?",
            text: "No puedes revertir esta Acción!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            cancelButtonText: "No",
            confirmButtonText: "Si"
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Eliminada",
                    text: "La Tarea fue Eliminada.",
                    icon: "success"
                });
                eliminarTarea(tarea);
            }
        });
    }

    async function eliminarTarea(tarea) {

        const { estado, id, nombre } = tarea;

        const datos = new FormData();
        datos.append('id', id);
        datos.append('nombre', nombre);
        datos.append('estado', estado);
        datos.append('proyectoId', obtenerProyecto());

        try {
            const url = 'http://localhost:3000/api/tarea/eliminar';
            const respuesta = await fetch(url, {
                method: 'POST',
                body: datos
            });
            const resultado = await respuesta.json();

            if (resultado.resultado) {
                // mostrarAlerta(
                //     resultado.mensaje,
                //     resultado.tipo,
                //     document.querySelector('.contenedor-nueva-tarea'));

                Swal.fire('Eliminado', resultado.mensaje, 'success');

                tareas = tareas.filter(tareaMemoria => tareaMemoria.id !== tarea.id);
                mostrarTareas();
            }


        } catch (error) {

        }
    }

    function obtenerProyecto() {
        const proyectoParams = new URLSearchParams(window.location.search);
        const proyecto = Object.fromEntries(proyectoParams.entries());
        return proyecto.id;
    }

    function limpiarTareas() {
        const listadoTareas = document.querySelector('#listado-tareas');

        while (listadoTareas.firstChild) {
            listadoTareas.removeChild(listadoTareas.firstChild);
        }
    }



})();
