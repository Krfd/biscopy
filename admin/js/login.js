$(document).ready(function () {
  $("#adminlogin").submit(function (e) {
    e.preventDefault();
    var loginData = $(this).serialize();

    $.ajax({
      type: "POST",
      url: "./admin_login.php",
      data: loginData,
      success: function (res) {
        switch (res) {
          case "success":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Welcome admin!",
              text: "Logged in!",
              confirmButtonColor: "#67CC65",
              confirmButtonText: "Continue",
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false,
              willClose: () => {
                window.location.href = "userProposals.php";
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
              title: res,
              text: "Please check your username or password",
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
            }).then(() => {
              location.reload();
            });
            break;
          case "no account":
            Swal.fire({
              icon: "error",
              title: "Invalid username or password.",
              text: "Please try again.",
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
            }).then(() => {
              location.reload();
            });
            break;
          case "invalidcsrf":
            Swal.fire({
              icon: "error",
              title: res,
              text: "Invalid CSRF Token",
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
            }).then(() => {
              location.reload();
            });
            break;
          default:
            Swal.fire({
              icon: "error",
              title: res,
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
            }).then(() => {
              location.reload();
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
