document.addEventListener("DOMContentLoaded", function () {
    const frm = document.getElementById("frmConfiguracion");
    if (!frm) return;

    const btnHabilitar = document.getElementById("btnHabilitar");
    const btnGuardar = document.getElementById("btnGuardar");
    const inputLogo = document.getElementById("logo");
    const previewLogo = document.getElementById("previewLogo");

    if (btnHabilitar) {
        btnHabilitar.addEventListener("click", function () {
            let formElements = document.querySelectorAll("#frmConfiguracion input, #frmConfiguracion select");
            formElements.forEach(function (element) {
                element.disabled = false;
            });
            if (btnGuardar) btnGuardar.disabled = false;
        });
    }

    if (inputLogo && previewLogo) {
        inputLogo.addEventListener("change", function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                previewLogo.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    $("#frmConfiguracion").on("submit", function (event) {
        event.preventDefault();
        let base_url = "/";
        var formData = new FormData(this);

        $.ajax({
            type: "post",
            url: base_url + "configuracion/actualizar",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (response) {
                if (response.ok) {
                    if (response.logo_url && previewLogo) {
                        previewLogo.src = response.logo_url;
                    }
                    if (inputLogo) inputLogo.value = "";
                    cargarConfiguracion();
                    swal({
                        title: "Configuración",
                        text: response.message,
                        icon: "success",
                        button: "OK",
                    });
                    let formElements = document.querySelectorAll("#frmConfiguracion input, #frmConfiguracion select");
                    formElements.forEach(function (element) {
                        element.disabled = true;
                    });
                    if (btnGuardar) btnGuardar.disabled = true;
                } else {
                    swal({
                        title: "Error",
                        text: response.message,
                        icon: "error",
                        button: "OK",
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error('Error al actualizar configuración:', error);
                swal("Error", "No se pudo actualizar la configuración.", "error");
            }
        });
    });

    cargarConfiguracion();
});

function cargarConfiguracion() {
    let base_url = "/";
    $.ajax({
        url: base_url + "configuracion/obtener",
        type: "GET",
        dataType: "json",
        success: function (response) {
            if (response.ok) {
                $('#idempresa').val(response.data.id);
                $('#nombre_empresa').val(response.data.nombre_empresa);
                $('#nit').val(response.data.nit);
                $('#correo').val(response.data.correo);
                $('#telefono').val(response.data.telefono);
                $('#ciudad').val(response.data.ciudad);
                $('#direccion').val(response.data.direccion);
                $('#facebook').val(response.data.facebook);
                $('#instagram').val(response.data.instagram);
                $('#twitter').val(response.data.twitter);
                $('#linkedin').val(response.data.linkedin);
                $('#youtube').val(response.data.youtube);
                if (response.data.logo_url && $('#previewLogo').length) {
                    $('#previewLogo').attr('src', response.data.logo_url);
                }
            }
        },
        error: function (xhr, status, error) {
            console.error('Error al cargar configuración:', error);
        }
    });
}
