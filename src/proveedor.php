<?php
session_start();
include "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "proveedor";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
    header('Location: permisos.php');
}

if (!empty($_POST)) {
    $alert = "";
    if (empty($_POST['NIT']) || empty($_POST['proveedor']) || empty($_POST['periodo_facturacion']) || empty($_POST['telefono']) || empty($_POST['direccion']) || empty($_POST['email']) || empty($_POST['RP_legal']) || empty($_POST['tipo'])|| empty($_POST['detalle']) || empty($_POST['valor']) || empty($_POST['contrato']) || empty($_POST['fecha']) || empty($_POST['total'])) {
        $alert = '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                        Todo los campos son obligatorio
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>';
    } else {
        $id = $_POST['id'];
        $NIT = $_POST['NIT'];
        $proveedor = $_POST['proveedor'];
        $periodo_facturacion = $_POST['periodo_facturacion'];
        $telefono = $_POST['telefono'];
        $direccion = $_POST['direccion'];
        $email = $_POST['email'];
        $RP_legal = $_POST['RP_legal'];
        $tipo = $_POST['tipo'];
        $detalle = $_POST['detalle'];
        $valor = $_POST['valor'];
        $contrato = $_POST['contrato'];
        $fecha = $_POST['fecha'];
        $total = $_POST['total'];
        $result = 0;
        if (empty($id)) {
            $query = mysqli_query($conexion, "SELECT * FROM proveedor WHERE proveedor = '$proveedor'");
            $result = mysqli_fetch_array($query);
            if ($result > 0) {
                $alert = '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                        El Proveedor ya existe
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>';
            } else {
                $query_insert = mysqli_query($conexion, "INSERT INTO proveedor(NIT, proveedor, periodo_facturacion, telefono, direccion, email, RP_legal, tipo, detalle, valor, contrato, fecha, total) values ('$NIT','$proveedor','$periodo_facturacion','$telefono','$direccion','$email','$RP_legal','$tipo','$detalle','$valor', '$contrato', '$fecha', '$total')");
                if ($query_insert) {
                    $alert = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Proveedor registrado
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>';
                } else {
                    $alert = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Error al registrar
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>';
                }
            }
        } else {
            $sql_update = mysqli_query($conexion, "UPDATE proveedor SET NIT = '$NIT', proveedor = '$proveedor', periodo_facturacion = '$periodo_facturacion', telefono = '$telefono', direccion = '$direccion', email = '$email', RP_legal = '$RP_legal', tipo = '$tipo', detalle = '$detalle', valor = '$valor', contrato = '$contrato', fecha = '$fecha', total = '$total' WHERE id = $id");
            if ($sql_update) {
                $alert = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Proveedor Modificado
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>';
            } else {
                $alert = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Error al modificar
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>';
            }
        }
    }
    mysqli_close($conexion);
}
include_once "includes/header.php";
?>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <?php echo (isset($alert)) ? $alert : ''; ?>
                <form action="" method="post" autocomplete="off" id="formulario">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="NIT" class="text-dark font-weight-bold">NIT</label>
                                <input type="number" placeholder="Ingrese NIT" name="NIT" id="NIT" class="form-control">
                                <input type="hidden" name="id" id="id">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="proveedor" class="text-dark font-weight-bold">Proveedor</label>
                                <input type="text" placeholder="Ingrese proveedor" name="proveedor" id="proveedor" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="periodo_facturacion" class="text-dark font-weight-bold">Periodo_facturacion</label>
                                <input type="text" placeholder="Ingrese periodo_facturacion" name="periodo_facturacion" id="periodo_facturacion" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="telefono" class="text-dark font-weight-bold">Telefono</label>
                                <input type="number" placeholder="Ingrese telefono" name="telefono" id="telefono" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="direccion" class="text-dark font-weight-bold">Dirección</label>
                                <input type="text" placeholder="Ingrese Dirección" name="direccion" id="direccion" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="email" class="text-dark font-weight-bold">Email</label>
                                <input type="email" placeholder="Ingrese email" name="email" id="email" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="RP_legal" class="text-dark font-weight-bold">RP_legal</label>
                                <input type="text" placeholder="Ingrese RP_legal" name="RP_legal" id="RP_legal" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tipo" class="text-dark font-weight-bold">Tipo</label>
                                <input type="text" placeholder="Ingrese tipo" name="tipo" id="tipo" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="detalle" class="text-dark font-weight-bold">Detalle</label>
                                <input type="text" placeholder="Ingrese detalle" name="detalle" id="detalle" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="valor" class="text-dark font-weight-bold">Valor</label>
                                <input type="text" placeholder="Ingrese valor" name="valor" id="valor" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="contrato" class="text-dark font-weight-bold">Contrato</label>
                                <input type="text" placeholder="Ingrese contrato" name="contrato" id="contrato" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="fecha" class="text-dark font-weight-bold">Fecha</label>
                                <input type="date" placeholder="Ingrese fecha" name="fecha" id="fecha" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="total" class="text-dark font-weight-bold">Total</label>
                                <input type="text" placeholder="Ingrese total" name="total" id="total" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4 mt-4">
                            <input type="submit" value="Registrar" class="btn btn-primary" id="btnAccion">
                            <input type="button" value="Nuevo" class="btn btn-success" id="btnNuevo" onclick="limpiar()">
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="tbl">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>NIT</th>
                                <th>Proveedor</th>
                                <th>Periodo_facturacion</th>
                                <th>Telefono</th>
                                <th>Dirección</th>
                                <th>Email</th>
                                <th>RP_legal</th>
                                <th>Tipo</th>
                                <th>Detalle</th>
                                <th>Valor</th>
                                <th>Contrato</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include "../conexion.php";
                            $query = mysqli_query($conexion, "SELECT * FROM proveedor");
                            $result = mysqli_num_rows($query);
                            if ($result > 0) {
                                while ($data = mysqli_fetch_assoc($query)) { ?>
                                    <tr>
                                        <td><?php echo $data['id']; ?></td>
                                        <td><?php echo $data['NIT']; ?></td>
                                        <td><?php echo $data['proveedor']; ?></td>
                                        <td><?php echo $data['periodo_facturacion']; ?></td>
                                        <td><?php echo $data['telefono']; ?></td>
                                        <td><?php echo $data['direccion']; ?></td>
                                        <td><?php echo $data['email']; ?></td>
                                        <td><?php echo $data['RP_legal']; ?></td>
                                        <td><?php echo $data['tipo']; ?></td>
                                        <td><?php echo $data['detalle']; ?></td>
                                        <td><?php echo $data['valor']; ?></td>
                                        <td><?php echo $data['contrato']; ?></td>
                                        <td><?php echo $data['fecha']; ?></td>
                                        <td><?php echo $data['total']; ?></td>
                                        <td style="width: 200px;">
                                            <a href="#" onclick="editarProveedor(<?php echo $data['id']; ?>)" class="btn btn-primary"><i class='fas fa-edit'></i></a>
                                            <form action="eliminar_proveedor.php?id=<?php echo $data['id']; ?>" method="post" class="confirmar d-inline">
                                                <button class="btn btn-danger" type="submit"><i class='fas fa-trash-alt'></i> </button>
                                            </form>
                                        </td>
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include_once "includes/footer.php"; ?>