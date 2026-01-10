$(document).ready(function () {
  $("#addSuperAdminForm").submit(function (e) {
    e.preventDefault();
    var newAdmin = $(this).serialize();

    $.ajax({
      type: "POST",
      url: "./function/addAdmin.php",
      data: newAdmin,
      success: function (res) {
        switch (res) {
          case "created":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Success!",
              text: "Account has been created",
              confirmButtonColor: "#67CC65",
              confirmButtonText: "Continue",
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false,
              allowOutsideClick: false,
              willClose: () => {
                location.reload();
              },
              customClass: {
                popup: "small-alert",
                title: "small-title",
                content: "small-content",
              },
            });
            break;
          case "exists":
            Swal.fire({
              icon: "error",
              title: "Username already exists",
              text: "Please try other username",
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            });
            break;
          default:
            Swal.fire({
              icon: "error",
              title: res,
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            });
        }
      },
    });
  });
});
