// listar
document.addEventListener("DOMContentLoaded", function () {
    if (!$('#TablePaquetes').length) return;
    let base_url = "/";

    $('#TablePaquetes').DataTable({
        dom: 'lBfrtip',
        "columnDefs": [
            { 'className': "text-center", "targets": [8, 9] },
            { 'className': "text-left", "targets": [0, 1, 2, 3, 4, 5, 6, 7] }
        ],
        "ajax": {
            "url": base_url + "paquetes/listar",
            "dataSrc": ""
        },
        "columns": [
            { "data": "id" },
            { "data": "nombre_paquete" },
            { "data": "nombre_ciudad" },
            { "data": "tiempo_estadia" },
            { "data": "cant_personas" },
            { "data": "descripcion" },
            { "data": "costo" },
            { "data": "foto" },
            { "data": "estado" },
            { "data": "accion" }
        ],
        "responsive": true,
        "bDestroy": true,
        "iDisplayLength": 10,
        "order": [[0, "desc"]]
    });

    // Vista previa foto principal
    $('#foto').on('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            $('#imgPreview').attr('src', e.target.result).show();
        };
        reader.readAsDataURL(file);
    });

    // Vista previa múltiples fotos adicionales
    $('#fotos').on('change', function () {
        const cont = $('#galeriaNuevasPreview');
        cont.empty();
        const files = this.files || [];
        if (files.length > 0) {
            cont.append('<div class="w-100 small text-success fw-semibold">Nuevas fotos por subir (' + files.length + '):</div>');
        }
        Array.from(files).forEach(function (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                cont.append(
                    '<div class="position-relative border rounded p-1 bg-light" style="width:92px;height:72px;">' +
                    '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;border-radius:4px;">' +
                    '</div>'
                );
            };
            reader.readAsDataURL(file);
        });
    });
});

function renderGaleriaExistente(galeria) {
    const cont = $('#galeriaExistente');
    cont.empty();
    if (!galeria || !galeria.length) return;
    cont.append('<div class="w-100 small text-muted fw-semibold">Fotos guardadas en la galería (' + galeria.length + '):</div>');
    galeria.forEach(function (item) {
        cont.append(
            '<div class="position-relative border rounded p-1 bg-white" id="foto-gal-' + item.id + '" style="width:96px;height:76px;">' +
            '<img src="' + item.url + '" style="width:100%;height:100%;object-fit:cover;border-radius:4px;">' +
            '<button type="button" onclick="eliminarFotoGaleria(' + item.id + ')" title="Eliminar foto" ' +
            'style="position:absolute;top:-7px;right:-7px;width:22px;height:22px;border-radius:50%;border:none;background:#dc3545;color:#fff;font-size:12px;line-height:1;cursor:pointer;">&times;</button>' +
            '</div>'
        );
    });
}

function eliminarFotoGaleria(fotoId) {
    swal({
        title: "¿Eliminar esta foto?",
        text: "Se quitará de la galería del paquete.",
        icon: "warning",
        buttons: ["Cancelar", "Sí, eliminar"],
        dangerMode: true,
    }).then((ok) => {
        if (!ok) return;
        $.ajax({
            url: '/paquetes/eliminarFoto/' + fotoId,
            type: 'POST',
            dataType: 'json',
            success: function (res) {
                if (res.ok) {
                    $('#foto-gal-' + fotoId).remove();
                    $('#TablePaquetes').DataTable().ajax.reload(null, false);
                } else {
                    swal("Error", res.message, "error");
                }
            }
        });
    });
}

// accionar el modal
function openModalPaquetes() {
    document.getElementById('frmPaquetes').reset();
    $('#idPaquetes').val('');
    $('#imgPreview').attr('src', '').hide();
    $('#galeriaExistente').empty();
    $('#galeriaNuevasPreview').empty();
    document.getElementById('titleModal').innerText = 'Nuevo paquete';
    document.getElementById('btnText').innerText = 'Registrar';
    $('#ModalPaquetes').modal('show');
}

// editar
function editarPaquete(id) {
    let base_url = "/";

    $.ajax({
        url: base_url + 'paquetes/obtener/' + id,
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            if (response.ok) {
                let data = response.data;
                document.getElementById('frmPaquetes').reset();
                $('#galeriaNuevasPreview').empty();
                $('#idPaquetes').val(data.id);
                $('#nombre_paquete').val(data.nombre_paquete);
                $('#ciudad_id').val(data.ciudad_id).change();
                $('#tiempo_estadia').val(data.tiempo_estadia);
                $('#cant_personas').val(data.cant_personas);
                $('#descripcion').val(data.descripcion);
                $('#costo').val(data.costo);
                if (data.foto_url) {
                    $('#imgPreview').attr('src', data.foto_url).show();
                } else {
                    $('#imgPreview').hide();
                }
                renderGaleriaExistente(data.galeria || []);
                $('#titleModal').text('Editar paquete');
                $('#btnText').text('Actualizar');
                $('#ModalPaquetes').modal('show');
            }
        }
    });
}

// actualizar y registrar
document.addEventListener("DOMContentLoaded", function () {
    if (!$('#frmPaquetes').length) return;

    $('#frmPaquetes').submit(function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        let id = $('#idPaquetes').val();
        let base_url = "/";

        let url = base_url + 'paquetes/' + (id ? 'actualizar' : 'registrar');
        if (!validarFormulario(id)) {
            return false;
        }
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (response) {
                if (response.ok) {
                    $('#TablePaquetes').DataTable().ajax.reload();
                    $('#ModalPaquetes').modal('hide');
                    swal("Paquetes turísticos", response.message, "success");
                    document.querySelector('#frmPaquetes').reset();
                    $('#galeriaExistente').empty();
                    $('#galeriaNuevasPreview').empty();
                } else {
                    swal("Error", response.message, "error");
                }
            },
            error: function () {
                swal("Error", "Ocurrió un error al guardar el paquete.", "error");
            }
        });
    });

    function validarFormulario(id) {
        let nombre = $('#nombre_paquete').val().trim();
        let ciudad = $('#ciudad_id').val();
        let tiempo_estadia = $('#tiempo_estadia').val().trim();
        let cant_personas = $('#cant_personas').val().trim();
        let descripcion = $('#descripcion').val().trim();
        let costo = $('#costo').val().trim();
        let foto = $('#foto').val();

        if (nombre === "" || !ciudad || ciudad === "0" || tiempo_estadia === "" || cant_personas === "" || descripcion === "" || costo === "") {
            swal({
                title: "Campos incompletos",
                text: "Debe llenar todos los campos obligatorios.",
                icon: "info",
                button: "OK",
            });
            return false;
        }
        if (!id && foto === "") {
            swal({
                title: "Foto requerida",
                text: "Debe seleccionar una foto principal de portada para el nuevo paquete.",
                icon: "info",
                button: "OK",
            });
            return false;
        }
        return true;
    }
});

// eliminar
function eliminarPaquete(id) {
    swal({
        title: "¿Estás seguro?",
        text: "Una vez eliminado, no podrás recuperar este paquete",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            let base_url = "/";
            $.ajax({
                url: base_url + 'paquetes/eliminar/' + id,
                type: 'POST',
                dataType: 'json',
                success: function (response) {
                    if (response.ok) {
                        $('#TablePaquetes').DataTable().ajax.reload();
                        swal({
                            title: "Eliminado",
                            text: response.message,
                            icon: "success",
                            button: "OK",
                        });
                    } else {
                        swal("Error", response.message, "error");
                    }
                },
                error: function () {
                    swal("Error", "Error al eliminar paquete.", "error");
                }
            });
        }
    });
}
