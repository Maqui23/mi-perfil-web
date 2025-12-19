// --- LÓGICA JAVASCRIPT ---

// Ejecutar mostrarPersona al cargar la página
document.addEventListener('DOMContentLoaded', mostrarPersona);

// 1. Función auxiliar para leer datos de la memoria
function obtenerDatos() {
    var lista = localStorage.getItem('listaPersonas');
    if (!lista) {
        return []; // Si no hay nada, devuelve array vacío
    }
    return JSON.parse(lista); // Convierte texto a objetos JS
}

// 2. Función auxiliar para guardar datos en la memoria
function guardarEnStorage(lista) {
    localStorage.setItem('listaPersonas', JSON.stringify(lista));
    mostrarPersona(); // Actualiza la tabla visualmente
}

// 3. MOSTRAR TABLA
function mostrarPersona() {
    var lista = obtenerDatos();
    var tbody = document.getElementById("tbody");
    tbody.innerHTML = '';

    lista.forEach(function(persona) {
        // Usamos comillas invertidas (template literals) para un código más limpio
        tbody.innerHTML += `
            <tr>
                <td>${persona.id}</td>
                <td>${persona.nombres}</td>
                <td>${persona.apellidos}</td>
                <td>
                    <button onclick="editarPersona(${persona.id})">Editar</button>
                    <button onclick="borrarPersona(${persona.id})">Borrar</button>
                </td>
            </tr>`;
    });
}

// 4. GUARDAR O EDITAR (Lógica unificada)
function guardarPersona() {
    var idInput = document.getElementById("idp").value;
    var nombres = document.getElementById("nombres").value;
    var apellidos = document.getElementById("apellidos").value;

    if (nombres === '' || apellidos === '') {
        alert("Por favor llena los campos");
        return;
    }

    var lista = obtenerDatos();

    if (idInput === '') {
        // MODO CREAR: Generamos un ID nuevo basado en la hora actual (siempre único)
        var nuevaPersona = {
            id: new Date().getTime(), 
            nombres: nombres,
            apellidos: apellidos
        };
        lista.push(nuevaPersona);
    } else {
        // MODO EDITAR: Buscamos el ID y actualizamos los datos
        for (var i = 0; i < lista.length; i++) {
            if (lista[i].id == idInput) {
                lista[i].nombres = nombres;
                lista[i].apellidos = apellidos;
                break;
            }
        }
        document.getElementById("idp").value = ""; // Limpiamos ID oculto después de editar
    }

    guardarEnStorage(lista);
    document.getElementById("formu").reset(); // Limpia las cajas de texto
}

// 5. PREPARAR EDICIÓN (Sube los datos a las cajas de texto)
function editarPersona(id) {
    var lista = obtenerDatos();
    var persona = lista.find(p => p.id == id); // Busca la persona por ID
    if (persona) {
        document.getElementById("idp").value = persona.id;
        document.getElementById("nombres").value = persona.nombres;
        document.getElementById("apellidos").value = persona.apellidos;
    }
}

// 6. BORRAR UNO
function borrarPersona(id) {
    if (confirm("¿Seguro que deseas eliminar este registro?")) {
        var lista = obtenerDatos();
        // Filtramos la lista para quedarnos con todos MENOS el que queremos borrar
        var nuevaLista = lista.filter(p => p.id != id);
        guardarEnStorage(nuevaLista);
    }
}

// 7. BORRAR TODO
function borrarTodo() {
    if (confirm("¿Estás seguro de borrar TODA la lista?")) {
        localStorage.removeItem('listaPersonas');
        mostrarPersona();
    }
}