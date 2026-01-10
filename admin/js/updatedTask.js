$('form[id^="updateTask__"]').on("submit", function (e) {
  e.preventDefault();

  const $form = $(this);
  const formId = $form.attr("id");
  const modalId = $form.closest(".modal").attr("id");
  const $submitButton = $form.find('[type="submit"]');

  console.log(`Form "${formId}" submission initiated.`);

  $submitButton.prop("disabled", true);
  const formData = $form.serialize();

  $.ajax({
    method: "POST",
    url: "function/updateTask.php",
    data: formData,
    success: function (response) {
      const result = response.trim().toLowerCase();
      console.log(`Response from server: "${result}"`);

      switch (result) {
        case "updated":
          Swal.fire({
            icon: "success",
            iconColor: "#28a745",
            title: "Task Updated!",
            timer: 1800,
            showConfirmButton: false,
            allowOutsideClick: false,
            timerProgressBar: true,
            customClass: {
              popup: "small-alert",
              title: "small-title",
              content: "small-content",
            },
            willClose: () => {
              if (modalId) {
                const modalElement = document.getElementById(modalId);
                if (modalElement) {
                  modalElement.setAttribute("inert", "true");
                  const modalInstance =
                    bootstrap.Modal.getInstance(modalElement);
                  modalInstance?.hide();
                }
              }
            },
            didClose: () => {
              location.reload();
            },
          });
          break;
        default:
          Swal.fire({
            icon: "error",
            title: result || "Unknown Error",
            text: "Please try again or contact support.",
            confirmButtonText: "Retry",
            confirmButtonColor: "#d33",
            allowOutsideClick: false,
          }).then(() => {
            if (modalId) {
              const modalElement = document.getElementById(modalId);
              if (modalElement) {
                modalElement.setAttribute("inert", "true");
                const modalInstance = bootstrap.Modal.getInstance(modalElement);
                modalInstance?.hide();
              }
            }
          });
      }
    },
    error: function (xhr, status, errorThrown) {
      console.error("Request failed:", status, errorThrown);
      Swal.fire({
        icon: "error",
        title: "Server Error",
        text: errorThrown,
        confirmButtonColor: "#d33",
      });
    },
    complete: function () {
      $submitButton.prop("disabled", false);
    },
  });
});
