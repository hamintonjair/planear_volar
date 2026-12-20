document.addEventListener("DOMContentLoaded", function () {
    const frm = document.getElementById("frmAcercaDe");
    if (!frm) return;

    const btnHabilitar = document.getElementById("btnHabilitar");
    const btnGuardar = document.getElementById("btnGuardar");
    const inputImagen = document.getElementById("imagen");
    const imgPreview = document.getElementById("imgPreview");

    if (btnHabilitar) {
        btnHabilitar.addEventListener("click", function () {
            let formElements = document.querySelectorAll("#frmAcercaDe input, #frmAcercaDe textarea");
            formElements.forEach(function (element) {
                element.disabled = false;
            });
            if (btnGuardar) btnGuardar.disabled = false;
        });
    }

    $("#frmAcercaDe").on("submit", function (event) {
        event.preventDefault();
        let base_url = "/";
        let formData = new FormData(this);

        $.ajax({
            url: base_url + "acerca/actualizar",
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (response) {
                if (response.ok) {
                    if (response.imagen_url && imgPreview) {
                        imgPreview.src = response.imagen_url;
                        imgPreview.style.display = 'block';
                    }
                    if (inputImagen) inputImagen.value = '';
                    swal({
                        title: "Acerca de Nosotros",
                        text: response.message || response.post || "Actualizado correctamente.",
                        icon: "success",
                        button: "OK",
                    });
                    let formElements = document.querySelectorAll("#frmAcercaDe input, #frmAcercaDe textarea");
                    formElements.forEach(function (element) {
                        element.disabled = true;
                    });
                    if (btnGuardar) btnGuardar.disabled = true;
                } else {
                    swal({
                        title: "Error",
                        text: response.message || response.post || "No se pudo actualizar.",
                        icon: "error",
                        button: "OK",
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error('Error al actualizar información:', error);
                swal("Error", "No se pudo actualizar la información.", "error");
            }
        });
    });

    if (inputImagen && imgPreview) {
        inputImagen.addEventListener("change", function () {
            const file = this.files && this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imgPreview.src = e.target.result;
                    imgPreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    cargarAcercaDe();
});

function cargarAcercaDe() {
    let base_url = "/";
    $.ajax({
        url: base_url + "acerca/obtener",
        type: "GET",
        dataType: "json",
        success: function (response) {
            if (response.ok) {
                $('#idacerca').val(response.data.id);
                $('#nombre').val(response.data.nombre);
                $('#descripcion').val(response.data.descripcion);
                if (response.data.imagen_url) {
                    $('#imgPreview').attr('src', response.data.imagen_url).show();
                }
            }
        },
        error: function (xhr, status, error) {
            console.error('Error al cargar información:', error);
        }
    });
}
