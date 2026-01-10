$(".modal").on("submit", "form[id^='updateAreas_']", function (e) {
  e.preventDefault();
  var updateArea = $(this).serialize();

  $.ajax({
    type: "POST",
    url: "./function/updateAreas.php",
    data: updateArea,
    success: function (res) {
      switch (res) {
        case "success":
          Swal.fire({
            icon: "success",
            iconColor: "#28a745",
            title: "Updated successfully",
            text: "Areas has been updated.",
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false,
            willClose: () => {
              location.reload();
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
        case "failed":
          Swal.fire({
            icon: "error",
            title: "Failed to rename user",
            text: "Please try again.",
            confirmButtonText: "Try again",
            confirmButtonColor: "#d33",
          });
          break;
        default:
          Swal.fire({
            icon: "error",
            title: res,
            confirmButtonText: "Try again",
            confirmButtonColor: "#d33",
          });
      }
    },
  });
});
