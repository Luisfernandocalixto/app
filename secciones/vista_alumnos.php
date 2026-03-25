<?php include('../templates/cabecera.php'); ?>
<?php include('../secciones/alumnos.php'); ?>

<div class="container">


    <div class="row">
        <div class="col-5">
            <form action="" method="post">
                <div class="card">
                    <div class="card-header">
                        Alumnos
                    </div>
                    <div class="card-body">

                        <div class="mb-3 d-none">
                            <label for="id" class="form-label">ID</label>
                            <input type="text" class="form-control" name="id" id="id" aria-describedby="helpId"
                                placeholder="ID" value="<?php echo "$id"; ?>" />
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" id="nombre" aria-describedby="helpId"
                                value="<?php echo $nombre; ?>" placeholder="Nombre" />
                        </div>
                        <div class="mb-3">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" name="apellidos" id="apellidos"
                                aria-describedby="helpId" value="<?php echo $apellidos; ?>" placeholder="Apellidos" />
                        </div>
                        <div class="mb-3 d-flex flex-column">
                            <label for="cursos" class="form-label">Cursos del alumno:</label>
                            <select multiple name="cursos[]" id="listaCursos">

                                <?php foreach ($cursos as $curso) { ?>
                                    <option <?php
                                    if (!empty($arregloCurso)):
                                        if (in_array($curso['id'], $arregloCurso)):
                                            echo 'selected';
                                        endif;
                                    endif;
                                    ?> value=" <?php echo $curso['id']; ?>">
                                        <?php echo $curso['id']; ?> -
                                        <?php echo $curso['nombre_curso']; ?>
                                    </option>
                                <?php } ?>

                            </select>
                        </div>
                        <div class="mb-3">
                            <div class="btn-group">
                                <button type="submit" name="accion" value="agregar"
                                    class="btn btn-success">Agregar</button>
                                <button type="submit" name="accion" value="editar"
                                    class="btn btn-warning">Editar</button>
                                <button type="submit" name="accion" value="borrar"
                                    class="btn btn-danger">Borrar</button>

                            </div>
                        </div>

                    </div>

                    <div class="card-footer text-muted">
                        footer
                    </div>
                </div>
            </form>
        </div>

        <div class="col-7">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alumnos as $alumno): ?>
                            <tr>
                                <td><?php echo $alumno['id']; ?></td>
                                <td><?php echo $alumno['nombre']; ?>
                                    <?php echo $alumno['apellidos']; ?>
                                    <br />
                                    <?php foreach ($alumno['cursos'] as $curso) { ?>

                                        - <a
                                            href="certificado.php?idcurso=<?php echo $curso['id']; ?>&idalumno=<?php echo $alumno["id"]; ?>">
                                            <i class="bi bi-filetype-pdf text-danger"></i>
                                            <?php echo $curso['nombre_curso']; ?> </a> <br />
                                    <?php } ?>
                                </td>
                                <td>
                                    <form action="" method="post">
                                        <input type="hidden" name="id" value="<?php echo $alumno['id']; ?>">
                                        <input type="submit" value="seleccionar" name="accion" class="btn btn-info">
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>


<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
<script>
    new TomSelect('#listaCursos')
</script>

<?php include('../templates/pie.php'); ?>