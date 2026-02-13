$(document).ready(function () {
  $("#SelectCc").select2({
    placeholder: "Seleccione...",
    allowClear: true,
    width: "100%",
  });
  $("#SelectDepa").select2({
    placeholder: "Seleccione...",
    allowClear: true,
    width: "100%",
  });
  $("#Genero").select2({
    placeholder: "Seleccione...",
    allowClear: true,
    width: "100%",
  });
  $("#Departamento").select2({
    placeholder: "Seleccione...",
    allowClear: true,
    width: "100%",
  });
  $("#Municipio").select2({
    placeholder: "Seleccione...",
    allowClear: true,
    width: "100%",
  });

  //Función para Listar los Pacientes
  ObtDataPrincipal();
});

async function ObtDataPrincipal() {
  const formulario = new FormData();
  formulario.append("funcion", "ObtDataPrincipal");

  try {
    const req = await fetch("/PruebaSinergia/Controller/Controller.php", {
      method: "POST",
      body: formulario,
    });

    let res = await req.text();
    $("#response").html(res);

    // Inicializar DataTable cuando la tabla esté disponible
    setTimeout(function () {
      if ($.fn.DataTable.isDataTable("#tblPrincipal")) {
        $("#tblPrincipal").DataTable().destroy();
      }
      $("#tblPrincipal").DataTable({
        language: {
          url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
        },
      });
    }, 100);
  } catch (error) {
    console.error("Error:", error);
    $("#response").html(`Ha ocurrido un error`);
  }
}

// Funcion para Abrir el modal de agregar
let modal1 = "";
function ModalAgg() {
  limpiararCamposAgg();
  modal1 = new bootstrap.Modal(document.getElementById("ModalAgregar"));
  modal1.show();

  // Inicializar Select2 en los elementos del modal después de mostrar
  setTimeout(function () {
    $("#tipDoc").select2({
      placeholder: "Seleccione...",
      allowClear: true,
      width: "100%",
      dropdownParent: $("#ModalAgregar"),
    });

    $("#Genero").select2({
      placeholder: "Seleccione...",
      allowClear: true,
      width: "100%",
      dropdownParent: $("#ModalAgregar"),
    });

    $("#Departamento").select2({
      placeholder: "Seleccione...",
      allowClear: true,
      width: "100%",
      dropdownParent: $("#ModalAgregar"),
    });

    $("#Municipio").select2({
      placeholder: "Seleccione...",
      allowClear: true,
      width: "100%",
      dropdownParent: $("#ModalAgregar"),
    });
  }, 100);
}

// Funcion para Abrir el modal de Editar
let modal2 = "";
function ModalEdit(Id) {
  limpiarCamposEdit();
  EditPaciente(Id);
  modal2 = new bootstrap.Modal(document.getElementById("ModalEditar"));
  modal2.show();

  // Inicializar Select2 en los elementos del modal después de mostrar
  setTimeout(function () {
    $("#tipDocEdit").select2({
      placeholder: "Seleccione...",
      allowClear: true,
      width: "100%",
      dropdownParent: $("#ModalEditar"),
    });

    $("#GeneroEdit").select2({
      placeholder: "Seleccione...",
      allowClear: true,
      width: "100%",
      dropdownParent: $("#ModalEditar"),
    });

    $("#DepartamentoEdit").select2({
      placeholder: "Seleccione...",
      allowClear: true,
      width: "100%",
      dropdownParent: $("#ModalEditar"),
    });

    $("#MunicipioEdit").select2({
      placeholder: "Seleccione...",
      allowClear: true,
      width: "100%",
      dropdownParent: $("#ModalEditar"),
    });
  }, 100);
}

function ValidarDatos() {
  if (
    $("#tipDoc").val() == "" ||
    $("#Doc").val() == "" ||
    $("#Nombre1").val() == "" ||
    $("#Nombre2").val() == "" ||
    $("#Apellido1").val() == "" ||
    $("#Apellido2").val() == "" ||
    $("#Genero").val() == "" ||
    $("#Departamento").val() == "" ||
    $("#Municipio").val() == "" ||
    $("#Correo").val() == ""
  ) {
    Swal.fire({
      position: "center",
      icon: "info",
      title: "Todos los campos deben de ser diligenciados",
      showConfirmButton: false,
      timer: 1800,
    });
  } else {
    AggPaciente();
  }
}

//Fucion para almacenar los pacientes
async function AggPaciente() {
  const formulario = new FormData();
  formulario.append("funcion", "AggPaciente");
  formulario.append("tipDoc", $("#tipDoc").val());
  formulario.append("Doc", $("#Doc").val());
  formulario.append("Nombre1", $("#Nombre1").val());
  formulario.append("Nombre2", $("#Nombre2").val());
  formulario.append("Apellido1", $("#Apellido1").val());
  formulario.append("Apellido2", $("#Apellido2").val());
  formulario.append("Genero", $("#Genero").val());
  formulario.append("Departamento", $("#Departamento").val());
  formulario.append("Municipio", $("#Municipio").val());
  formulario.append("Correo", $("#Correo").val());
  formulario.append("foto", $("#foto")[0].files[0]);

  const req = await fetch("/PruebaSinergia/Controller/Controller.php", {
    method: "POST",
    body: formulario,
  });

  const res = await req.json();
  //console.log(res);
  if (res == 1) {
    ObtDataPrincipal();
    limpiararCamposAgg();
    modal1.hide();
    Swal.fire({
      position: "center",
      icon: "success",
      title: "Paciente creado correctamente",
      showConfirmButton: false,
      timer: 1800,
    });
  } else {
    Swal.fire({
      position: "center",
      icon: "error",
      title:
        "Error al crear el paciente, valida con el administrador del Aplicativo",
      showConfirmButton: false,
      timer: 1800,
    });
  }
}

function limpiararCamposAgg() {
  $("#tipDoc").val("").trigger("change");
  $("#Doc").val("");
  $("#Nombre1").val("");
  $("#Nombre2").val("");
  $("#Apellido1").val("");
  $("#Apellido2").val("");
  $("#Genero").val("").trigger("change");
  $("#Departamento").val("").trigger("change");
  $("#Municipio").val("").trigger("change");
  $("#Correo").val("");
  $("#foto").val("");
}

//Fucion para almacenar los pacientes
async function EditPaciente(Id) {
  const formulario = new FormData();
  formulario.append("funcion", "EditPaciente");
  formulario.append("Id", Id);

  const req = await fetch("/PruebaSinergia/Controller/Controller.php", {
    method: "POST",
    body: formulario,
  });

  const res = await req.json();
  //console.log(res[0]);
  $("#IdEdit").val(res[0].Id);
  $("#tipDocEdit").val(res[0].TipDoc).trigger("change");
  $("#DocEdit").val(res[0].Dcoumento);
  $("#Nombre1Edit").val(res[0].nombre1);
  $("#Nombre2Edit").val(res[0].nombre2);
  $("#Apellido1Edit").val(res[0].apellido1);
  $("#Apellido2Edit").val(res[0].apellido2);
  $("#GeneroEdit").val(res[0].genero_id).trigger("change");
  $("#DepartamentoEdit").val(res[0].departamento_id).trigger("change");
  $("#MunicipioEdit").val(res[0].municipio_id).trigger("change");
  $("#CorreoEdit").val(res[0].correo);
}

// Funcion para actualizar los pacientes
async function UpdatePaciente() {
  const formulario = new FormData();
  formulario.append("funcion", "UpdatePaciente");
  formulario.append("IdEdit", $("#IdEdit").val());
  formulario.append("tipDocEdit", $("#tipDocEdit").val());
  formulario.append("DocEdit", $("#DocEdit").val());
  formulario.append("Nombre1Edit", $("#Nombre1Edit").val());
  formulario.append("Nombre2Edit", $("#Nombre2Edit").val());
  formulario.append("Apellido1Edit", $("#Apellido1Edit").val());
  formulario.append("Apellido2Edit", $("#Apellido2Edit").val());
  formulario.append("GeneroEdit", $("#GeneroEdit").val());
  formulario.append("DepartamentoEdit", $("#DepartamentoEdit").val());
  formulario.append("MunicipioEdit", $("#MunicipioEdit").val());
  formulario.append("CorreoEdit", $("#CorreoEdit").val());
  formulario.append("fotoEdit", $("#fotoEdit")[0].files[0]);

  const req = await fetch("/PruebaSinergia/Controller/Controller.php", {
    method: "POST",
    body: formulario,
  });

  const res = await req.json();
  //console.log(res);
  if (res == 1) {
    ObtDataPrincipal();
    limpiarCamposEdit;
    modal2.hide();
    Swal.fire({
      position: "center",
      icon: "success",
      title: "Paciente actualizado correctamente",
      showConfirmButton: false,
      timer: 1800,
    });
  } else {
    Swal.fire({
      position: "center",
      icon: "error",
      title:
        "Error al actualizado el paciente, valida con el administrador del Aplicativo",
      showConfirmButton: false,
      timer: 1800,
    });
  }
}

function limpiarCamposEdit() {
  $("#IdEdit").val("");
  $("#tipDocEdit").val("").trigger("change");
  $("#DocEdit").val("");
  $("#Nombre1Edit").val("");
  $("#Nombre2Edit").val("");
  $("#Apellido1Edit").val("");
  $("#Apellido2Edit").val("");
  $("#GeneroEdit").val("").trigger("change");
  $("#DepartamentoEdit").val("").trigger("change");
  $("#MunicipioEdit").val("").trigger("change");
  $("#CorreoEdit").val("");
  $("#fotoEdit").val("");
}

// Confirmación antes de eliminar
function ConfirmDelete(Id) {
  Swal.fire({
    title: "¿Está seguro?",
    text: "Esta acción eliminará permanentemente el paciente.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Sí, eliminar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      DeletePaciente(Id);
    }
  });
}

// Ejecuta la petición para eliminar el paciente
async function DeletePaciente(Id) {
  const formulario = new FormData();
  formulario.append("funcion", "DeletePaciente");
  formulario.append("id", Id);

  try {
    const req = await fetch("/PruebaSinergia/Controller/Controller.php", {
      method: "POST",
      body: formulario,
    });
    const res = await req.json();
    if (res == 1) {
      ObtDataPrincipal();
      Swal.fire({
        position: "center",
        icon: "success",
        title: "Paciente eliminado correctamente",
        showConfirmButton: false,
        timer: 1500,
      });
    } else {
      Swal.fire({
        position: "center",
        icon: "error",
        title: "Error al eliminar el paciente",
        showConfirmButton: false,
        timer: 1800,
      });
    }
  } catch (error) {
    console.error("DeletePaciente error:", error);
    Swal.fire({
      position: "center",
      icon: "error",
      title: "Error de comunicación con el servidor",
      showConfirmButton: false,
      timer: 1800,
    });
  }
}

// Mostrar foto en SweetAlert
function verFoto(mime, base64) {
  if (!base64) {
    Swal.fire({
      icon: "info",
      title: "No hay foto disponible",
    });
    return;
  }
  const mimeType = mime ? mime : "image/jpeg";
  const dataUri = `data:${mimeType};base64,${base64}`;
  Swal.fire({
    title: "Foto del paciente",
    imageUrl: dataUri,
    imageAlt: "Foto paciente",
    showCloseButton: true,
    showConfirmButton: false,
    width: "auto",
  });
}
