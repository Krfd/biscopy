$(document).ready(function () {
  $("#login").submit(function (e) {
    e.preventDefault();
    var loginData = $(this).serialize();

    $.ajax({
      type: "POST",
      url: "./login_process.php",
      data: loginData,
      success: function (res) {
        switch (res) {
          case "user":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Logging in",
              text: "Please wait...",
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false,
              allowOutsideClick: false,
              willClose: () => {
                window.location = "./home.php";
              },
              customClass: {
                popup: "small-alert",
                title: "small-title",
                content: "small-content",
              },
            });
            break;
          case "admin":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Logging in",
              text: "Please wait...",
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false,
              allowOutsideClick: false,
              willClose: () => {
                window.location = "./admin/userProposals.php";
              },
              customClass: {
                popup: "small-alert",
                title: "small-title",
                content: "small-content",
              },
            });
            break;
          case "invalid":
            Swal.fire({
              icon: "error",
              title: "Invalid user.",
              text: "Please verify the details and try again.",
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            });
            break;
          case "removed":
            Swal.fire({
              icon: "error",
              title: "Account has been removed.",
              text: "For more assistance, please contact the system's administrator.",
              confirmButtonText: "OKAY",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            });
            break;
          case "banned":
            Swal.fire({
              icon: "error",
              title: "Account has been disabled.",
              text: "For more assistance, please contact the system's administrator.",
              confirmButtonText: "OKAY",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            });
            break;
          case "unknown":
            Swal.fire({
              icon: "error",
              title: "No account has been found",
              text: "Please verify the details and try again.",
              confirmButtonText: "OKAY",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            });
            break;
          case "invalidcsrf":
            location.href = "./config.php?logout=true";
            break;
          default:
            Swal.fire({
              icon: "error",
              title: res,
              confirmButtonText: "OKAY",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            });
        }
      },
    });
  });
});

function showPass() {
  let pass = document.getElementById("password");
  if (pass.type === "password") {
    pass.type = "text";
  } else {
    pass.type = "password";
  }
}
