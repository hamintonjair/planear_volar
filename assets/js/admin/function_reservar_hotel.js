// listar y crear reservas turísticas
document.addEventListener("DOMContentLoaded", function () {
  let base_url = "/";

  $(".estado").on("change", function () {
    let id = $(this).data("id");
    let estado = $(this).val();

    $.ajax({
      url: base_url + "reservas/actualizarEstado",
      type: "POST",
      data: { id: id, estado: estado },
      success: function (response) {
        swal({
          title: "Actualizado",
          text: response.message,
          icon: "success",
          button: "OK",
        });
      },
      error: function () {
        swal({
          title: "Error",
          text: "Error al actualizar el estado.",
          icon: "error",
          button: "OK",
        });
      },
    });
  });

  // crear reservas turisticas (presencial / llamada / wompi)
  $("#crearReservaForm").on("submit", function (e) {
    e.preventDefault();

    const clienteId = $("#cliente_id").val();
    const paqueteId = $("#paquete_id").val();
    const tipoPago = $("#tipo_pago").val();
    if (!clienteId || clienteId === "0") {
      swal("Falta el cliente", "Selecciona un cliente para la reserva.", "warning");
      return;
    }
    if (!paqueteId || paqueteId === "0") {
      swal("Falta el paquete", "Selecciona un paquete turístico.", "warning");
      return;
    }
    if (!tipoPago) {
      swal("Falta el tipo de pago", "Selecciona Contado o Abono.", "warning");
      return;
    }

    const $btn = $("#btnRegistrarReserva");
    const origHtml = $btn.html();
    $btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin me-1"></i> Procesando...');

    const formData = $(this).serializeArray();
    if ($("#enviar_factura").length && !$("#enviar_factura").is(":checked")) {
      formData.push({ name: "enviar_factura", value: "0" });
    }

    $.ajax({
      url: base_url + "reservas/store",
      type: "POST",
      data: $.param(formData),
      success: function (response) {
        if (response.success) {
          let texto = response.message || "Reserva creada correctamente.";
          if (response.link_pago) {
            texto += "\n\nEnlace de pago Wompi:\n" + response.link_pago;
          }
          swal({
            title: "¡Reserva registrada!",
            text: texto,
            icon: "success",
            button: "Ir a Facturar Reservas",
          }).then(function () {
            window.location.href = base_url + "reservas/hotel";
          });
        } else {
          swal({
            title: "Atención",
            text: response.message || "Error al crear la reserva.",
            icon: "warning",
            button: "OK",
          });
        }
      },
      error: function () {
        swal({
          title: "Error",
          text: "Error al procesar la solicitud.",
          icon: "error",
          button: "OK",
        });
      },
      complete: function () {
        $btn.prop("disabled", false).html(origHtml);
      },
    });
  });

  // mostrar descripción y costo del paquete al seleccionarlo
  $("#paquete_id").on("change", function () {
    var paqueteId = $(this).val();
    if (paqueteId && paqueteId !== "0") {
      $.ajax({
        url: base_url + "reservas/paquete_descripcion/" + paqueteId,
        type: "GET",
        dataType: "json",
        success: function (response) {
          if (response.success) {
            $("#descripcion").val(response.descripcion);
            const costoNum = parseFloat(response.costo) || 0;
            $("#valor").val(costoNum);
            $("#costo").val("$" + Math.round(costoNum).toLocaleString("es-CO") + " COP");
          } else {
            $("#descripcion").val("");
            $("#costo").val("");
            $("#valor").val("0");
          }
          if (typeof actualizarResumenReserva === "function") {
            actualizarResumenReserva();
          }
        },
        error: function () {
          $("#descripcion").val("");
          $("#costo").val("");
          $("#valor").val("0");
        },
      });
    } else {
      $("#descripcion").val("");
      $("#costo").val("");
      $("#valor").val("0");
      if (typeof actualizarResumenReserva === "function") {
        actualizarResumenReserva();
      }
    }
  });
});
