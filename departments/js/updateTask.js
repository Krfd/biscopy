$(document).on("submit", 'form[id^="updateTask_"]', function (e) {
  e.preventDefault();

  const updateProgress = $(this).serialize();

  const modalId = $(this).closest(".modal").attr("id");

  $.ajax({
    type: "POST",
    url: "functions/updateTask.php",
    data: updateProgress,
    success: function (response) {
      switch (response) {
        case "updated":
          Swal.fire({
            icon: "success",
            iconColor: "#28a745",
            title: "Updated successfully",
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false,
            allowOutsideClick: false,
            willClose: () => {
              console.log("Closing modal after success");
              if (modalId) {
                let modalElement = document.getElementById(modalId);
                if (modalElement) {
                  modalElement.setAttribute("inert", "true");
                  var modal = bootstrap.Modal.getInstance(modalElement);
                  modal.hide();
                  console.log("Modal should be hidden now");
                }
              }
            },
            customClass: {
              popup: "small-alert",
              title: "small-title",
              content: "small-content",
            },
          }).then(() => {
            location.reload();
          });
          break;
        default:
          Swal.fire({
            icon: "error",
            // title: "Something went wrong.",
            title: response,
            text: "Please try again.",
            confirmButtonText: "Try again",
            confirmButtonColor: "#d33",
            allowOutsideClick: false,
          }).then(() => {
            console.log("Closing modal after error in default case");
            if (modalId) {
              let modalElement = document.getElementById(modalId);
              if (modalElement) {
                modalElement.setAttribute("inert", "true");
                var modal = bootstrap.Modal.getInstance(modalElement);
                modal.hide();
              }
            }
          });
      }
    },
  });
});
