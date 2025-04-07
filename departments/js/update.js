$("#updateAccount").submit(function (e) {
  e.preventDefault();
  var userData = $(this).serialize();

  $.ajax({
    type: "POST",
    url: "./functions/updateAccount.php",
    data: userData,
    success: function (res) {
      switch (res) {
        case "success":
          Swal.fire({
            icon: "success",
            iconColor: "#28a745",
            title: "Updated successfully",
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false,
            allowOutsideClick: false,
            willClose: () => {
                location.reload();
            },
            customClass: {
                popup: 'small-alert',
                title: 'small-title',
                content: 'small-content'
              }
          })
          break;
        case "invalid":
          Swal.fire({
            icon: "error",
            title: "Unable to update password",
            text: "Please try again",
            confirmButtonText: "Try again",
            confirmButtonColor: "#d33",
            allowOutsideClick: false,
          })
          break;
        case "unmatched":
          Swal.fire({
            icon: "error",
            title: "Password unmatched",
            text: "Please confirm your password",
            confirmButtonText: "Try again",
            confirmButtonColor: "#d33",
            allowOutsideClick: false,
          })
          break;
        case "csrf":
          location.href = "functions/config.php?logout=true";
          break;
        default:
          Swal.fire({
            icon: "error",
            title: "Something went wrong",
            text: "Please verify your information",
            confirmButtonText: "Try again",
            confirmButtonColor: "#d33",
            allowOutsideClick: false,
          })
      }
    },
  });
});
