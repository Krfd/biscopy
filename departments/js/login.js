$(document).ready(function () {
  $("#login").submit(function (e) {
    e.preventDefault();
    var loginData = $(this).serialize();

    var loginButton = document.getElementById("loginButton");
    loginButton.disabled = true;

    $.ajax({
      type: "POST",
      url: "./functions/login_dept.php",
      data: loginData,
      success: function (res) {
        switch (res) {
          case "authenticate":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Logged in successfully",
              text: "Please wait...",
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false,
              willClose: () => {
                window.location = "./proposals.php";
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
              title: "Invalid user",
              text: "Please verify the details and try again.",
              confirmButtonText: "OKAY",
              confirmButtonColor: "#d33",
            }).then(() => {
              location.reload();
            });
            break;
          case "banned":
            Swal.fire({
              icon: "error",
              title: "Something went wrong",
              text: "For further information, please contact the administrator.",
              confirmButtonText: "OKAY",
              confirmButtonColor: "#d33",
            }).then(() => {
              location.reload();
            });
            break;
          case "unknown":
            Swal.fire({
              icon: "error",
              title: "No account has been found",
              text: "Please proceed to the administrator to create your account.",
              confirmButtonText: "OKAY",
              confirmButtonColor: "#d33",
            }).then(() => {
              location.reload();
            });
            break;
          case "incorrect":
            Swal.fire({
              icon: "error",
              title: "Incorrect Password",
              text: "Please try again.",
              confirmButtonText: "OKAY",
              confirmButtonColor: "#d33",
            }).then(() => {
              location.reload();
            });
            break;
          case "csrf":
            location.href = "./functions/config.php?logout=true";
            break;
          default:
            Swal.fire({
              icon: "error",
              title: res,
              confirmButtonText: "OKAY",
              confirmButtonColor: "#d33",
            }).then(() => {
              location.reload();
            });
        }
      },
    });
  });
});
