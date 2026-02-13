<?php
require_once  'Controller/Controller.php';
$controller = new  controller();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CurdPacientes</title>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- ShowAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">


    <!-- Datatables -->
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <!-- JS -->
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
</head>

<style>
    .body {
        width: auto;
        height: auto;
        overflow-x: hidden;
        background-image: url('assets/img/background.jpeg');
    }

    /* Línea verde */
    .linea-verde {
        width: 100%;
        height: 4px;
        background-color: #28a745;
        border-radius: 3px;
        margin-top: 10px;
    }

    /* Animación de hover */
    .card-hover {
        transition: all 0.3s ease;
    }

    .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .select2-container .select2-selection--single {
        height: calc(2.5rem + 2px) !important;
        /* altura estándar de .form-select */
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 2.5rem !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 2.5rem !important;
    }

    .shadow-box {
        background: #fff;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }

    .input-file {
        padding: 8px;
        border-radius: 10px;
        cursor: pointer;
    }

    .input-file:hover {
        border-color: #198754;
        /* Verde bootstrap */
    }

    .input-file:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, .25);
    }
</style>

<body class="body">
    <div class="containers-fluid">

        <!-- Seccion inicial -->
        <section class="row">
            <section class="col-md-2"></section>

            <section class="col-md-8">
                <!-- Card con hover -->
                <div class="card shadow mt-4 card-hover">
                    <div class="card-body text-center">

                        <h2>Administración de Pacientes</h2>
                        <p>Gestiona los pacientes registrados</p>

                        <div class="linea-verde"></div>

                    </div>
                </div>
            </section>

            <section class="col-md-2"></section>
        </section>

        <!-- Seccion de filtros -->
        <section class="row mt-3">
            <section class="col-md-1"></section>

            <div class="col-12 col-md-3">
                <label class="form-label" for="SelectCc">Documento de Identidad</label>
                <select class="form-select" id="SelectCc" name="SelectCc">
                    <option value=""></option>
                    <?php $controller->SelectDocumento() ?>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label" for="SelectDepa">Departamentos</label>
                <select class="form-select" id="SelectDepa" name="SelectDepa">
                    <option value=""></option>
                    <?php $controller->SelectDepartameto() ?>
                </select>
            </div>

            <!-- Botón buscar alineado abajo como los selects -->
            <div class="col-12 col-md-1 d-flex align-items-end">
                <button class="btn btn-primary">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>

            <!-- Botón agregar alineado abajo -->
            <div class="col-12 col-md-2 d-flex align-items-end justify-content-end">
                <button class="btn btn-success" onclick="ModalAgg()">
                    <i class="fa-solid fa-plus"></i> Agregar
                </button>
            </div>

            <section class="col-md-1"></section>
        </section>
        <hr>

        <section class="row">
            <section class="col-md-1"></section>
            <section class="col-md-10 shadow-box">
                <div id="response"></div>
            </section>
            <section class="col-md-1"></section>
        </section>

    </div>


    <!-- INICIO Modal Agregar Paciente -->
    <div class="modal fade" id="ModalAgregar" tabindex="-1" aria-labelledby="ModalAgregarModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalAgregarModalLabel">Agregar Pacientes <i class="fa-solid fa-person"></i></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Row 1 -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group"><label class="form-label" for="tipDoc">Tipo de Documento</label>
                                <select class="form-select" id="tipDoc" name="tipDoc">
                                    <option value=""></option>
                                    <?php $controller->SelectTipDocumento() ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="CC">Documento</label>
                                <input type="text" class="form-control" id="Doc" placeholder="Digite su Documento">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="Nombre1">Primer Nombre</label>
                                <input type="text" class="form-control" id="Nombre1" placeholder="Digite su primer Nombre">
                            </div>
                        </div>

                    </div>

                    <!-- Row 2 -->
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="Nombre2">Segundo Nombre</label>
                                <input type="text" class="form-control" id="Nombre2" placeholder="Digite su segundo Nombre">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="Apellido1">Primer Apellido</label>
                                <input type="text" class="form-control" id="Apellido1" placeholder="Digite su primer Apellido">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="Apellido2">Segundo Apellido</label>
                                <input type="text" class="form-control" id="Apellido2" placeholder="Digite su segundo Apellido">
                            </div>
                        </div>
                    </div>

                    <!-- Row 3 -->
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="form-group"><label class="form-label" for="Genero">Genero</label>
                                <select class="form-select" id="Genero" name="Genero">
                                    <option value=""></option>
                                    <?php $controller->SelectGenero() ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group"><label class="form-label" for="Departamento">Departamento</label>
                                <select class="form-select" id="Departamento" name="Departamento">
                                    <option value=""></option>
                                    <?php $controller->SelectDepartameto() ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group"><label class="form-label" for="Municipio">Municipio</label>
                                <select class="form-select" id="Municipio" name="Municipio">
                                    <option value=""></option>
                                    <?php $controller->SelectMunicipio() ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 4 -->
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="coCorreorreo">Correo</label>
                                <input type="text" class="form-control" id="Correo" placeholder="Digite su Correo">
                            </div>
                        </div>

                        <div class="col-md-8">
                            <label for="foto" class="form-label">Foto</label>
                            <input class="form-control input-file" type="file" id="foto">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="ValidarDatos()">Agregar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- FIN Modal Agregar Paciente -->

    <!-- INICIO Modal Editar Paciente -->
    <div class="modal fade" id="ModalEditar" tabindex="-1" aria-labelledby="ModalEditarModalLabel" aria-hidden="true">
        <div class="modal-dialog  modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalEditarModalLabel">Agregar Pacientes <i class="fa-solid fa-person"></i></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="IdEdit">
                    <!-- Row 1 -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group"><label class="form-label" for="tipDocEdit">Tipo de Documento</label>
                                <select class="form-select" id="tipDocEdit" name="tipDocEdit">
                                    <option value=""></option>
                                    <?php $controller->SelectTipDocumento() ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="CC">Documento</label>
                                <input type="text" class="form-control" id="DocEdit" placeholder="Digite su Documento">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="Nombre1">Primer Nombre</label>
                                <input type="text" class="form-control" id="Nombre1Edit" placeholder="Digite su primer Nombre">
                            </div>
                        </div>

                    </div>

                    <!-- Row 2 -->
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="Nombre2">Segundo Nombre</label>
                                <input type="text" class="form-control" id="Nombre2Edit" placeholder="Digite su segundo Nombre">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="Apellido1">Primer Apellido</label>
                                <input type="text" class="form-control" id="Apellido1Edit" placeholder="Digite su primer Apellido">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="Apellido2">Segundo Apellido</label>
                                <input type="text" class="form-control" id="Apellido2Edit" placeholder="Digite su segundo Apellido">
                            </div>
                        </div>
                    </div>

                    <!-- Row 3 -->
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="form-group"><label class="form-label" for="GeneroEdit">Genero</label>
                                <select class="form-select" id="GeneroEdit" name="GeneroEdit">
                                    <option value=""></option>
                                    <?php $controller->SelectGenero() ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group"><label class="form-label" for="Departamento">Departamento</label>
                                <select class="form-select" id="DepartamentoEdit" name="DepartamentoEdit">
                                    <option value=""></option>
                                    <?php $controller->SelectDepartameto() ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group"><label class="form-label" for="Municipio">Municipio</label>
                                <select class="form-select" id="MunicipioEdit" name="MunicipioEdit">
                                    <option value=""></option>
                                    <?php $controller->SelectMunicipio() ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 4 -->
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="coCorreorreo">Correo</label>
                                <input type="text" class="form-control" id="CorreoEdit" placeholder="Digite su Correo">
                            </div>
                        </div>

                        <div class="col-md-8">
                            <label for="fotoEdit" class="form-label">Foto</label>
                            <input class="form-control input-file" type="file" id="fotoEdit">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-success" onclick="UpdatePaciente()">Actualizar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- FIN Modal Editar Paciente -->

</body>
<script src="./Js/index.js"></script>

</html>