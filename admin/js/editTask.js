$(document).on("submit", 'form[id^="updateTask_"]', function (e) {
  e.preventDefault();

  const $form = $(this);
  const editedTask = $form.serialize();

  $.ajax({
    type: "POST",
    url: "function/editTask.php",
    data: editedTask,
    success: function (response) {
      const res = response.trim().toLowerCase();
      if (res === "updated") {
        Swal.fire({
          icon: "success",
          title: "Updated successfully",
          iconColor: "#28a745",
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          allowOutsideClick: false,
          willClose: () => {
            const modalId = $form.closest(".modal").attr("id");
            if (modalId) {
              const modalElement = document.getElementById(modalId);
              if (modalElement) {
                modalElement.setAttribute("inert", "true");
                const modal = bootstrap.Modal.getInstance(modalElement);
                modal.hide();
              }
            }
          },
        }).then(() => location.reload());
      } else {
        Swal.fire({
          icon: "error",
          title: res || "Something went wrong.",
          confirmButtonText: "Try again",
          confirmButtonColor: "#d33",
          allowOutsideClick: false,
        });
      }
    },
    error: function (xhr, status, error) {
      Swal.fire({
        icon: "error",
        title: "AJAX Request Failed",
        text: error,
        confirmButtonColor: "#d33",
      });
    },
  });
});
