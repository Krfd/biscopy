$(document).ready(function () {
    $("#addAdmin").submit(function (e) {
      e.preventDefault();
      var newAdmin = $(this).serialize();

      const newUserBtn = document.getElementById("newUserBtn");
      newUserBtn.disabled = true
  
      $.ajax({
        type: "POST",
        url: "./addAdmin.php",
        data: newAdmin,
        success: function (res) {
          switch (res) {
            case "created":
              Swal.fire({
                icon: "success",
                iconColor: "#28a745",
                title: "Success!",
                text: "Account has been created!",
                confirmButtonColor: "#67CC65",
                confirmButtonText: "Continue",
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: false,
                willClose: () => {
                    window.location.href = "super_users.php";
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
                title: res,
                text: "Please check your username or password",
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
            case "exists":
              Swal.fire({
                icon: "error",
                title: "Username already exists",
                text: "Please try other username",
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

  