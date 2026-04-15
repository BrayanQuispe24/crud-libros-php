<?php
include("../template/cabecera.php");
?>
<div class="col-md-5">
    <!--enctype="multipart/form-data sirve para poder enviar correctamente los archivos  -->
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="txtID">ID</label>
            <input type="text" class="form-control" id="txtID" aria-describedby="emailHelp" name="txtID" placeholder="">
            <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
        </div>
        <div class="form-group">
            <label for="txtNombre">Nombre:</label>
            <input type="text" class="form-control" id="txtNombre" aria-describedby="emailHelp" name="txtNombre"
                placeholder="Nombre del libro">
            <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
        </div>
        <div class="form-group">
            <label for="txtID">Imagen: </label>
            <input type="file" class="form-control" id="txtID" aria-describedby="emailHelp" name="txtID" placeholder="">
            <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
        </div>
        <div class="btn-group" role="group" aria-label="Basic example">
            <button type="button" class="btn btn-success">Agregar</button>
            <button type="button" class="btn btn-warning">Modificar</button>
            <button type="button" class="btn btn-primary">Cancelar</button>
        </div>


    </form>


</div>
<div class="col-md-7">
    Tabla de libros(mostrar los datos de los libros)
</div>
<?php
include("../template/pie.php");
?>