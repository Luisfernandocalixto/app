<?php include('../templates/cabecera.php'); ?>
<?php include('../secciones/cursos.php'); ?>
<div class="container ">

    <div class="row">
        <div class="col-12 d-flex">


            <div class="col-md-5">
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">Cursos</h4>
                        <p class="card-text">Menu</p>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3 d-none">
                                <label for="" class="form-label">ID</label>
                                <input type="number" value="<?php echo $id; ?>" class="form-control" name="id" id="id"
                                    aria-describedby="helpId" placeholder="id" />
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Nombre</label>
                                <input type="text" value="<?php echo $nombre_curso; ?>" class="form-control" name="nombre_curso" id="nombre_curso"
                                    aria-describedby="helpId" placeholder="Ejem: Español " />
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


                        </form>

                    </div>
                </div>

            </div>

            <div class="col-md-7">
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
                            <?php foreach ($listaCursos as $curso) { ?>
                                <tr class="">
                                    <td scope="row"><?php echo $curso['id']; ?> </td>
                                    <td scope="row"><?php echo $curso['nombre_curso']; ?> </td>
                                    <td>

                                        <form method="post">
                                            <input type="hidden" name="id" id="id" value="<?php echo $curso['id']; ?>">
                                            <input type="submit" value="Seleccionar" name="accion" class="btn btn-info">

                                        </form>

                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>
<?php include('../templates/pie.php'); ?>