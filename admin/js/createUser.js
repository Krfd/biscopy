$(document).ready(function () {
    $("#createUser").submit(function (e) {
      e.preventDefault();
      var newUser = $(this).serialize();
  
      $.ajax({
        type: "POST",
        url: "./adduser.php",
        data: newUser,
        success: function (res) {
          switch (res) {
            case "created":
              Swal.fire({
                icon: "success",
                iconColor: "#28a745",
                title: "Success!",
                text: "User has been created!",
                confirmButtonColor: "#67CC65",
                confirmButtonText: "Continue",
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: false,
                allowOutsideClick: false,
                willClose: () => {
                window.location.href = "users.php";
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
              })
              break;
            case "region existed":
              Swal.fire({
                icon: "error",
                title: "Region already exists",
                text: "Please try other region",
                confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
              })
            break;
            case "invalidcsrf":
              Swal.fire({
                icon: "error",
                title: res,
                text: "Invalid CSRF Token",
                confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
              })
              break;
            case "exists":
              Swal.fire({
                icon: "error",
                title: "Username already exists",
                text: "Please try other username",
                confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
              })
            break;
            case "existed":
              Swal.fire({
                icon: "error",
                title: "User already exists",
                text: "Please try again",
                confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
              })
            break;
            default:
              Swal.fire({
                icon: "error",
                title: res,
                confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
              })
          }
        },
      });
    });
  });

  