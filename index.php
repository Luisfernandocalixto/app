<?php
include("../app/templates/cabecera_alternativa.php");
session_start();

if ($_POST) {
    $mensaje = 'Usuario o contraseñas incorrectos';
    if ($_POST['usuario'] == 'develoteca' && $_POST['password'] == 'admin') {
        $_SESSION['usuario'] = $_POST['usuario'];
        header('Location: secciones/index.php');
    }
}

?>

<br>
<div class="container">
    <div class="row d-flex justify-content-center">
        <div class="col-md-5">

            <div class="card">
                <div class="card-header">
                    Inicio de sesión
                </div>
                <div class="card-body">
                    <?php if (isset($mensaje)) { ?>

                        <div class="alert alert-danger" role="alert">
                            <strong>
                                <?php echo $mensaje; ?>
                            </strong>
                        </div>

                        
                        <?php } ?>
                    <form action="" class="" method="post">


                        <div class="mb-3">
                            <label for="usuario" class="form-label">Usuario</label>
                            <input type="text" class="form-control" name="usuario" id="usuario"
                                aria-describedby="helpId" placeholder="Usuario" />
                            <small id="helpId" class="form-text text-muted">Help text</small>
                        </div>

                        <div class="mb-3">
                            <label for="contraseña" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" name="password" id="password"
                                aria-describedby="helpId" placeholder="Contraseña" />
                            <small id="helpId" class="form-text text-muted">Help text</small>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Iniciar sesión</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>