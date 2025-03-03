$(".modal").on('submit', "form[id^='setUser_']", function(e) {
  e.preventDefault();
  var updateAdmin = $(this).serialize();

  $.ajax({
      type: "POST",
      url: "./function/updateAccess.php",
      data: updateAdmin,
      success: function(res) {
          switch (res) {
              case "user":
                  Swal.fire({
                      icon: "success",
                      iconColor: "#28a745",
                      title: "Updated successfully!",
                      text: "Admin has been set as User.",
                      timer: 2000,
                      timerProgressBar: true,
                      showConfirmButton: false,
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
              case "admin":
                  Swal.fire({
                      icon: "success",
                      iconColor: "#28a745",
                      title: "Updated successfully!",
                      text: "User has been set as Administrator.",
                      timer: 2000,
                      timerProgressBar: true,
                      showConfirmButton: false,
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
              case "success":
                  Swal.fire({
                      icon: "success",
                      title: "Success!",
                      text: "User has been updated.",
                      timer: 2000,
                      timerProgressBar: true,
                      showConfirmButton: false,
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
              case "existed":
                  Swal.fire({
                      icon: "error",
                      title: "Username is already taken",
                      text: "Please try another username.",
                      confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
                  }).then(() => {
                      location.reload();
                  });
                  break;
              case "previous":
                  Swal.fire({
                      icon: "error",
                      title: "Username should be changed",
                      text: "Please try another username.",
                      confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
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
                  }).then(() => {
                      location.reload();
                  });
                  break;
              case "invalidcsrf":
                  location.href = "./super_config.php?logout=true";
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