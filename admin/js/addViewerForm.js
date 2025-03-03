$(document).ready(function () {
    $("#addViewerForm").submit(function (e) {
      e.preventDefault();
      var newViewer = $(this).serialize();

      const newViewerBtn = document.getElementById("addViewerBtn");
      newViewerBtn.disabled = true
  
      $.ajax({
        type: "POST",
        url: "./function/addViewer.php",
        data: newViewer,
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
                    location.reload();
                  },
                  customClass: {
                      popup: 'small-alert',
                      title: 'small-title',
                      content: 'small-content'
                  }
              })
              break;
            case "invalidcsrf":
              Swal.fire({
                icon: "error",
                title: res,
                text: "Invalid CSRF Token",
                confirmButtonText: "OKAY",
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

  