<html>
<head>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
 <script src="{{ asset('js/jquery.js') }}"></script>
</head>

<body>

<!-- ================= BODEGAS ================= -->
<h3>Bodegas</h3>

<input type="text" id="idBodega" placeholder="id">
<input type="text" id="nombreBodega" placeholder="nombre">
<input type="text" id="ubicacion" placeholder="ubicacion">

<br><br>

<input type="text" id="buscarBodega" placeholder="buscar bodega">
<button onclick="buscarBodega()">Buscar</button>

<br><br>

<button id="btnInsertarBodega">Insertar</button>
<button id="btnActualizarBodega">Actualizar</button>

<div id="tablaBodegas"></div>

<hr>

<!-- ================= PRODUCTOS ================= -->
<h3>Productos</h3>

<input type="text" id="idProducto" placeholder="id">
<input type="text" id="nombreProducto" placeholder="nombre">
<input type="text" id="cantidad" placeholder="cantidad">
<input type="text" id="stock" placeholder="stock">
<input type="text" id="precio" placeholder="precio">

<br><br>

<input type="text" id="buscarProducto" placeholder="buscar producto">
<button onclick="buscarProducto()">Buscar</button>

<br><br>

<select id="bodegas" multiple></select>

<br><br>

<button id="btnInsertarProducto">Insertar</button>
<button id="btnActualizarProducto">Actualizar</button>

<div id="tablaProductos"></div>

<script>

const apiBodegas = '{{ url("/api/bodegas") }}';
const apiProductos = '{{ url("/api/productos") }}';

$(document).ready(function(){
    listarBodegas();
    listarProductos();
    cargarBodegas();
});


// ================= BODEGAS =================

function listarBodegas(){

    $.ajax({
        url: apiBodegas,
        type: "GET",
        dataType: "json",

        success:function(response){
            renderBodegas(response);
        }
    });

}

function renderBodegas(response){

    let tabla = `
    <table border=1>
    <tr>
    <th>id</th>
    <th>nombre</th>
    <th>ubicacion</th>
    <th></th>
    </tr>
    `;

    response.forEach(e => {

        tabla += `
        <tr>
        <td>${e.id}</td>
        <td>${e.nombre}</td>
        <td>${e.ubicacion}</td>
        <td>
        <button onclick="editarBodega('${e.id}','${e.nombre}','${e.ubicacion}')">editar</button>
        <button onclick="eliminarBodega('${e.id}')">eliminar</button>
        </td>
        </tr>`;
    });

    tabla += "</table>";

    $("#tablaBodegas").html(tabla);
}


function buscarBodega(){

    let nombre = $("#buscarBodega").val();

    $.ajax({
        url: apiBodegas + "/buscar/" + nombre,
        type: "GET",
        dataType: "json",

        success:function(response){
            renderBodegas(response);
        }
    });

}


$("#btnInsertarBodega").click(function(){

    $.ajax({
        url: apiBodegas,
        type: "POST",
        dataType: "json",

        data:{
            id: $("#idBodega").val(),
            nombre: $("#nombreBodega").val(),
            ubicacion: $("#ubicacion").val()
        },

        success:function(){
            alert("Insertado");
            listarBodegas();
            cargarBodegas();
        }
    });

});


$("#btnActualizarBodega").click(function(){

    $.ajax({
        url: apiBodegas + "/" + $("#idBodega").val(),
        type: "PUT",
        dataType: "json",

        data:{
            nombre: $("#nombreBodega").val(),
            ubicacion: $("#ubicacion").val()
        },

        success:function(){
            alert("Actualizado");
            listarBodegas();
        }
    });

});


function editarBodega(id,n,u){
    $("#idBodega").val(id);
    $("#nombreBodega").val(n);
    $("#ubicacion").val(u);
}


function eliminarBodega(id){

    $.ajax({
        url: apiBodegas + "/" + id,
        type: "DELETE",
        dataType: "json",

        success:function(){
            alert("Eliminado");
            listarBodegas();
        }
    });

}


// ================= PRODUCTOS =================

function cargarBodegas(){

    $.ajax({
        url: apiBodegas,
        type: "GET",
        dataType: "json",

        success:function(response){

            let opciones = "";

            response.forEach(b => {
                opciones += `<option value="${b.id}">
                ${b.nombre}
                </option>`;
            });

            $("#bodegas").html(opciones);
        }
    });

}


function listarProductos(){

    $.ajax({
        url: apiProductos,
        type: "GET",
        dataType: "json",

        success:function(response){
            renderProductos(response);
        }
    });

}


function renderProductos(response){

    let tabla = `
    <table border=1>
    <tr>
    <th>id</th>
    <th>nombre</th>
    <th>cantidad</th>
    <th>stock</th>
    <th>precio</th>
    <th>bodegas</th>
    <th></th>
    </tr>
    `;

    response.forEach(e => {

        let bs = "";

        if(e.bodegas){
            e.bodegas.forEach(b => {
                bs += b.nombre + "<br>";
            });
        }

        tabla += `
        <tr>
        <td>${e.id}</td>
        <td>${e.nombre}</td>
        <td>${e.cantidad}</td>
        <td>${e.stock}</td>
        <td>${e.precio}</td>
        <td>${bs}</td>
        <td>
        <button onclick="editarProducto('${e.id}','${e.nombre}','${e.cantidad}','${e.stock}','${e.precio}')">editar</button>
        <button onclick="eliminarProducto('${e.id}')">eliminar</button>
        </td>
        </tr>`;
    });

    tabla += "</table>";

    $("#tablaProductos").html(tabla);
}


function buscarProducto(){

    let nombre = $("#buscarProducto").val();

    $.ajax({
        url: apiProductos + "/buscar/" + nombre,
        type: "GET",
        dataType: "json",

        success:function(response){
            renderProductos(response);
        }
    });

}


$("#btnInsertarProducto").click(function(){

    $.ajax({
        url: apiProductos,
        type: "POST",
        dataType: "json",

        data:{
            id: $("#idProducto").val(),
            nombre: $("#nombreProducto").val(),
            cantidad: $("#cantidad").val(),
            stock: $("#stock").val(),
            precio: $("#precio").val(),
            bodegas: $("#bodegas").val()
        },

        success:function(){
            alert("Insertado");
            listarProductos();
        }
    });

});


$("#btnActualizarProducto").click(function(){

    $.ajax({
        url: apiProductos + "/" + $("#idProducto").val(),
        type: "PUT",
        dataType: "json",

        data:{
            nombre: $("#nombreProducto").val(),
            cantidad: $("#cantidad").val(),
            stock: $("#stock").val(),
            precio: $("#precio").val(),
            bodegas: $("#bodegas").val()
        },

        success:function(){
            alert("Actualizado");
            listarProductos();
        }
    });

});


function editarProducto(id,n,c,s,p){

    $("#idProducto").val(id);
    $("#nombreProducto").val(n);
    $("#cantidad").val(c);
    $("#stock").val(s);
    $("#precio").val(p);
}


function eliminarProducto(id){

    $.ajax({
        url: apiProductos + "/" + id,
        type: "DELETE",
        dataType: "json",

        success:function(){
            alert("Eliminado");
            listarProductos();
        }
    });

}

</script>

</body>
</html>