<table class="table table-bordered table-sm table-hover mb-0" id="tblPrincipal">
    <thead>
        <tr>
            <th>Tip. Documento</th>
            <th>Documento</th>
            <th>Nombre</th>
            <th>Genero</th>
            <th>foto</th>
            <th>Correo</th>
            <th>Departamento</th>
            <th>Municipio</th>
            <th>Acciones</th>

        </tr>
    </thead>
    <tbody>
        <?php foreach ($datos as $row): ?>
            <tr>
                <td><?= $row['TipoDocumento']; ?></td>
                <td><?= $row['Dcoumento']; ?></td>
                <td><?= $row['Nombre']; ?></td>
                <td><?= $row['Genero']; ?></td>
                <td class="text-center">
                    <?php if (!empty($row['foto'])): ?>
                        <img src="data:image/*;base64,<?= $row['foto']; ?>" alt="Foto" width="30" height="30">
                    <?php else: ?>
                        Sin Foto
                    <?php endif; ?>
                </td>
                <td><?= $row['correo']; ?></td>
                <td><?= $row['Departamento']; ?></td>
                <td><?= $row['municipio']; ?></td>
                <td>
                    <button class="btn btn-sm btn-primary" title="Editar" onclick="ModalEdit(<?= $row['Id']; ?>)"><i class="fa-solid fa-pen-to-square"></i></button>
                    <button class="btn btn-sm btn-danger" title="Eliminar" onclick="ConfirmDelete(<?= $row['Id']; ?>)"><i class="fa-solid fa-trash"></i></button>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>