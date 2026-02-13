<?php
require_once __DIR__ . '/../includes/conexion.php';

class Model
{

    public $CNX1;

    public function __construct()
    {
        // $this->CNX1 = conexion::mysql();
        $this->CNX1 = conexion::mysql();
    }

    public function SelectDocumento()
    {
        $sql = "SELECT id, numero_documento FROM paciente ";
        $sql = $this->CNX1->prepare($sql);
        $sql->execute();
        $row = $sql->fetchAll(PDO::FETCH_ASSOC);
        return $row;
    }

    public function SelectDepartameto()
    {
        $sql = "SELECT id,nombre FROM departamentos ";
        $sql = $this->CNX1->prepare($sql);
        $sql->execute();
        $row = $sql->fetchAll(PDO::FETCH_ASSOC);
        return $row;
    }

    public function SelectTipDocumento()
    {
        $sql = "SELECT id,nombre FROM `tipos_documento` ";
        $sql = $this->CNX1->prepare($sql);
        $sql->execute();
        $row = $sql->fetchAll(PDO::FETCH_ASSOC);
        return $row;
    }

    public function SelectGenero()
    {
        $sql = "SELECT id,nombre FROM `genero` ";
        $sql = $this->CNX1->prepare($sql);
        $sql->execute();
        $row = $sql->fetchAll(PDO::FETCH_ASSOC);
        return $row;
    }

    public function SelectMunicipio()
    {
        $sql = "SELECT id,nombre FROM `municipios` ";
        $sql = $this->CNX1->prepare($sql);
        $sql->execute();
        $row = $sql->fetchAll(PDO::FETCH_ASSOC);
        return $row;
    }

    public function ObtDataPrincipal()
    {
        $sql = "SELECT tb1.id Id,tb2.nombre TipoDocumento,tb1.numero_documento Dcoumento, 
                    CONCAT(tb1.nombre1, ' ',tb1.nombre2, ' ', tb1.apellido1,' ', tb1.apellido2 ) Nombre, 
                    tb3.nombre Genero, tb1.correo, tb1.foto, tb4.nombre Departamento,tb5.nombre municipio
                FROM paciente tb1 
                LEFT JOIN tipos_documento tb2 on tb2.id=tb1.tipo_documento_id 
                LEFT join genero tb3 on tb3.id=tb1.genero_id 
                LEFT join departamentos tb4 on tb4.id=tb1.departamento_id 
                LEFT join municipios tb5 on tb5.id=tb1.municipio_id 
                WHERE 0=0";
        $sql = $this->CNX1->prepare($sql);
        $sql->execute();
        $row = $sql->fetchAll(PDO::FETCH_ASSOC);
        if ($sql->rowCount() == 0) {
            $response = array("vacio");
        } else {
            $response = $row;
        }
        return $response;
    }

    public function AggPaciente($data)
    {
        $Sql = "INSERT INTO paciente (tipo_documento_id,numero_documento,nombre1,nombre2,apellido1,apellido2,genero_id,departamento_id,municipio_id,correo,foto)
            VALUES (:tipo_documento_id,:numero_documento,:nombre1,:nombre2,:apellido1,:apellido2,:genero_id,:departamento_id,:municipio_id,:correo,:foto)";
        $Sql = $this->CNX1->prepare($Sql);
        $Sql->execute(array(
            ':tipo_documento_id' => $data['tipDoc'],
            ':numero_documento' => $data['Doc'],
            ':nombre1' => $data['Nombre1'],
            ':nombre2' => $data['Nombre2'],
            ':apellido1' => $data['Apellido1'],
            ':apellido2' => $data['Apellido2'],
            ':genero_id' => $data['Genero'],
            ':departamento_id' => $data['Departamento'],
            ':municipio_id' => $data['Municipio'],
            ':correo' => $data['Correo'],
            ':foto' => $data['foto']
        ));
        return $Sql;
    }

    public function EditPaciente($data)
    {
        $sql = "SELECT tb1.id Id,tb1.tipo_documento_id TipDoc,tb1.numero_documento Dcoumento,
                    tb1.nombre1, tb1.nombre2, tb1.apellido1, tb1.apellido2,
                    tb1.genero_id, tb1.correo, tb1.departamento_id, tb1.municipio_id, tb1.foto
                FROM paciente tb1 
                WHERE tb1.id='" . $data['Id'] . "' ";
        $sql = $this->CNX1->prepare($sql);
        $sql->execute();
        $row = $sql->fetchAll(PDO::FETCH_ASSOC);
        return $row;
    }

    public function UpdatePaciente($data)
    {
        $Sql = "UPDATE paciente SET tipo_documento_id=:tipoDocumentoId, numero_documento=:numeroDocumento, nombre1=:nombre1,
            nombre2=:nombre2, apellido1=:apellido1, apellido2=:apellido2, genero_id=:generoId, departamento_id=:departamentoId, municipio_id=:municipioId, correo=:correo, foto=:foto
            WHERE id=:id;";
        $Sql = $this->CNX1->prepare($Sql);
        $Sql->execute(array(
            ':id' => $data['IdEdit'],
            ':tipoDocumentoId' => $data['tipDocEdit'],
            ':numeroDocumento' => $data['DocEdit'],
            ':nombre1' => $data['Nombre1Edit'],
            ':nombre2' => $data['Nombre2Edit'],
            ':apellido1' => $data['Apellido1Edit'],
            ':apellido2' => $data['Apellido2Edit'],
            ':generoId' => $data['GeneroEdit'],
            ':departamentoId' => $data['DepartamentoEdit'],
            ':municipioId' => $data['MunicipioEdit'],
            ':correo' => $data['CorreoEdit'],
            ':foto' => $data['fotoEdit']
        ));
        return $Sql;
    }
    public function DeletePaciente($data)
    {
        $Sql = "DELETE FROM paciente WHERE id=:id; ";
        $Sql = $this->CNX1->prepare($Sql);
        $Sql->execute(array(
            ':id' => $data['id']
        ));
        return $Sql;
    }
}
