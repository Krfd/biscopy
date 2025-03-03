$(document).ready(function () {
  $("#updateAdminPassword").submit(function (e) {
    e.preventDefault();

    const update = $(this).serialize();
    const savePassBtn = document.getElementById("saveNewPassBtn");
    savePassBtn.disabled = true;

    $.ajax({
      type: "POST",
      url: "./function/updateAdminPassword.php",
      data: update,
      success: function (response) {
        switch (response) {
          case "changed":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Password updated successfully",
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
            });
            break;
          case "unmatched":
            Swal.fire({
              icon: "error",
              title: "Invalid username or password.",
              text: "Please enter a valid username or password",
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
            }).then(() => {
              location.reload();
            });
            break;
          default:
            Swal.fire({
              icon: "error",
              title: response,
              text: "Please try again.",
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

const showChkbox = document.getElementById("showAdminPassword");

showChkbox.addEventListener("click", show);

function show() {
  var pass = document.getElementsByClassName("admin-update");
  for (i = 0; i < pass.length; i++) {
    if (pass[i].type === "password") {
      pass[i].type = "text";
    } else {
      pass[i].type = "password";
    }
  }
}
