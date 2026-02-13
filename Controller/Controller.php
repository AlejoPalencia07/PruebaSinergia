<?php
require_once __DIR__ . '/../Model/Model.php';

class controller
{
    public $MODEL;

    public function __construct()
    {
        $this->MODEL = new Model();
    }

    public function SelectDocumento()
    {
        $data = $this->MODEL->SelectDocumento();
        foreach ($data as $row) :
            echo '<option  value="' . $row['id'] . '">' . $row['numero_documento'] . '</option>';
        endforeach;
    }

    public function SelectDepartameto()
    {
        $data = $this->MODEL->SelectDepartameto();
        foreach ($data as $row) :
            echo '<option  value="' . $row['id'] . '">' . $row['nombre'] . '</option>';
        endforeach;
    }

    public function SelectTipDocumento()
    {
        $data = $this->MODEL->SelectTipDocumento();
        foreach ($data as $row) :
            echo '<option  value="' . $row['id'] . '">' . $row['nombre'] . '</option>';
        endforeach;
    }

    public function SelectGenero()
    {
        $data = $this->MODEL->SelectGenero();
        foreach ($data as $row) :
            echo '<option  value="' . $row['id'] . '">' . $row['nombre'] . '</option>';
        endforeach;
    }

    public function SelectMunicipio()
    {
        $data = $this->MODEL->SelectMunicipio();
        foreach ($data as $row) :
            echo '<option  value="' . $row['id'] . '">' . $row['nombre'] . '</option>';
        endforeach;
    }

    public function ObtDataPrincipal()
    {
        $data = $this->MODEL->ObtDataPrincipal();
        if ($data[0] == 'vacio') {
            echo 'No hay datos registrados';
        } else {
            $datos = $data;
            include __DIR__ . '/../Layout/Tables/TblPrincipal.php';
        }
    }

    public function AggPaciente()
    {
        // Si se subió una foto, convertir a base64 y añadir a los datos
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == UPLOAD_ERR_OK) {
            $tmp = $_FILES['foto']['tmp_name'];
            $contents = file_get_contents($tmp);
            $_POST['foto'] = base64_encode($contents);
        } else {
            $_POST['foto'] = null;
        }

        $data = $this->MODEL->AggPaciente($_POST);
        if ($data == true) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }
    public function EditPaciente()
    {
        $data = $this->MODEL->EditPaciente($_POST);
        echo json_encode($data);
    }

    public function UpdatePaciente()
    {
        // Convertir a base64, si se ha subido una foto
        if (isset($_FILES['fotoEdit']) && $_FILES['fotoEdit']['error'] == UPLOAD_ERR_OK) {
            $tmp = $_FILES['fotoEdit']['tmp_name'];
            $contents = file_get_contents($tmp);
            $_POST['fotoEdit'] = base64_encode($contents);
        } else {
            // Si no se subió una nueva foto, enviar
            $_POST['fotoEdit'] = null;
        }

        $data = $this->MODEL->UpdatePaciente($_POST);
        if ($data == true) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }
    public function DeletePaciente()
    {
        $data = $this->MODEL->DeletePaciente($_POST);
        if ($data == true) {
            echo json_encode(1);
        } else {
            echo json_encode(0);
        }
    }
}

if (isset($_POST['funcion'])) {
    call_user_func(array(new controller, $_POST['funcion']));
}
