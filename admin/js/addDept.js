$(document).ready(function () {
    $("#addDeptForm").submit(function (e) {
      e.preventDefault();
      var newDept = $(this).serialize();

      const newDeptBtn = document.getElementById("addDeptBtn");
      newDeptBtn.disabled = true
  
      $.ajax({
        type: "POST",
        url: "./function/addDept.php",
        data: newDept,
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
            case "csrf":
                location.href = './super_config.php?logout=true';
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

  