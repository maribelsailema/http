<html>
<head>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
 <script src="{{ asset('js/jquery.js') }}"></script>
</head>

<body>

<!-- ===== AUTORES ===== -->
<h3>Autores</h3>

<input type="text" id="idAutor" placeholder="id">
<input type="text" id="nombreAutor" placeholder="nombre">
<input type="text" id="apellidoAutor" placeholder="apellido">
<input type="text" id="correoAutor" placeholder="correo">

<br><br>

<button id="btnInsertarAutor">Insertar</button>
<button id="btnActualizarAutor">Actualizar</button>

<div id="tablaAutores"></div>

<hr>

<!-- ===== LIBROS ===== -->
<h3>Libros</h3>

<input type="text" id="idLibro" placeholder="id">
<input type="text" id="titulo" placeholder="titulo">
<input type="text" id="anio" placeholder="año">

<select id="id_autor"></select>

<br><br>
<input type="text" id="buscarTitulo" placeholder="Buscar libro">
<button id="btnBuscarLibro">Buscar</button>
    
<button id="btnInsertarLibro">Insertar</button>
<button id="btnActualizarLibro">Actualizar</button>

<div id="tablaLibros"></div>

<script>

const apiAutores = '{{ url("/api/autores") }}';
const apiLibros = '{{ url("/api/libros") }}';

$(document).ready(function(){
    listarAutores();
    listarLibros();
    cargarAutores();
});

// ===== AUTORES =====
function listarAutores(){

    $.ajax({
        url: apiAutores,
        type: "GET",
        dataType: "json",

        success: function(response){

            let tabla = "<table border=1><tr><th>id</th><th>nombre</th><th>apellido</th><th>correo</th><th></th></tr>";

            response.forEach(e => {
                tabla += `
                <tr>
                <td>${e.idAutor}</td>
                <td>${e.nombre}</td>
                <td>${e.apellido}</td>
                <td>${e.correo}</td>
                <td>
                <button onclick="editarAutor('${e.idAutor}','${e.nombre}','${e.apellido}','${e.correo}')">editar</button>
                <button onclick="eliminarAutor('${e.idAutor}')">eliminar</button>
                </td>
                </tr>`;
            });

            tabla += "</table>";
            $("#tablaAutores").html(tabla);
        }
    });
}

$("#btnInsertarAutor").click(function(){

    $.ajax({
        url: apiAutores,
        type: "POST",
        dataType: "json",

        data:{
            idAutor: $("#idAutor").val(),
            nombre: $("#nombreAutor").val(),
            apellido: $("#apellidoAutor").val(),
            correo: $("#correoAutor").val()
        },

        success:function(){
            alert("Insertado");
            listarAutores();
            cargarAutores();
        }
    });

});

$("#btnActualizarAutor").click(function(){

    $.ajax({
        url: apiAutores + "/" + $("#idAutor").val(),
        type: "PUT",
        dataType: "json",

        data:{
            nombre: $("#nombreAutor").val(),
            apellido: $("#apellidoAutor").val(),
            correo: $("#correoAutor").val()
        },

        success:function(){
            alert("Actualizado");
            listarAutores();
        }
    });

});

function editarAutor(id,n,a,c){
    $("#idAutor").val(id);
    $("#nombreAutor").val(n);
    $("#apellidoAutor").val(a);
    $("#correoAutor").val(c);
}

function eliminarAutor(id){

    $.ajax({
        url: apiAutores + "/" + id,
        type: "DELETE",
        dataType: "json",

        success:function(){
            alert("Eliminado");
            listarAutores();
        }
    });

}

// ===== LIBROS =====

function cargarAutores(){

    $.ajax({
        url: apiAutores,
        type: "GET",
        dataType: "json",

        success:function(response){

            let opciones = "";

            response.forEach(a => {
                opciones += `<option value="${a.idAutor}">
                ${a.nombre} ${a.apellido}
                </option>`;
            });

            $("#id_autor").html(opciones);
        }
    });

}

function listarLibros(){

    $.ajax({
        url: apiLibros,
        type: "GET",
        dataType: "json",

        success:function(response){

            let tabla = "<table border=1><tr><th>id</th><th>titulo</th><th>año</th><th>autor</th><th></th></tr>";

            response.forEach(e => {

                tabla += `
                <tr>
                <td>${e.idLibro}</td>
                <td>${e.titulo}</td>
                <td>${e.anio_publicacion}</td>
                <td>${e.id_autor}</td>
                <td>
                <button onclick="editarLibro('${e.idLibro}','${e.titulo}','${e.anio_publicacion}','${e.id_autor}')">editar</button>
                <button onclick="eliminarLibro('${e.idLibro}')">eliminar</button>
                </td>
                </tr>`;
            });

            tabla += "</table>";
            $("#tablaLibros").html(tabla);
        }
    });

}

$("#btnInsertarLibro").click(function(){

    $.ajax({
        url: apiLibros,
        type: "POST",
        dataType: "json",

        data:{
            idLibro: $("#idLibro").val(),
            titulo: $("#titulo").val(),
            anio_publicacion: $("#anio").val(),
            id_autor: $("#id_autor").val()
        },

        success:function(){
            alert("Insertado");
            listarLibros();
        }
    });

});

$("#btnActualizarLibro").click(function(){

    $.ajax({
        url: apiLibros + "/" + $("#idLibro").val(),
        type: "PUT",
        dataType: "json",

        data:{
            titulo: $("#titulo").val(),
            anio_publicacion: $("#anio").val(),
            id_autor: $("#id_autor").val()
        },

        success:function(){
            alert("Actualizado");
            listarLibros();
        }
    });

});

function editarLibro(id,t,a,aut){
    $("#idLibro").val(id);
    $("#titulo").val(t);
    $("#anio").val(a);
    $("#id_autor").val(aut);
}

function eliminarLibro(id){

    $.ajax({
        url: apiLibros + "/" + id,
        type: "DELETE",
        dataType: "json",

        success:function(){
            alert("Eliminado");
            listarLibros();
        }
    });

}
    $("#btnBuscarLibro").click(function(){

    let titulo = $("#buscarTitulo").val();

    $.ajax({
        url: apiLibros + "/buscar/" + titulo,
        type: "GET",
        dataType: "json",

        success: function(response){

            let tabla = "<table border=1><tr><th>id</th><th>titulo</th><th>año</th><th>autor</th></tr>";

            response.forEach(e => {
                tabla += `
                <tr>
                <td>${e.idLibro}</td>
                <td>${e.titulo}</td>
                <td>${e.anio_publicacion}</td>
                <td>${e.autor ? e.autor.nombre + " " + e.autor.apellido : ''}</td>
                </tr>`;
            });

            tabla += "</table>";
            $("#tablaLibros").html(tabla);
        }
    });

});

</script>
</body>
</html>
