// RESTORE PASSWORD
$(".reset").click(function (e) {
    e.preventDefault();
  
    var id = $(this).attr("data-id");
    var user = $(this).attr("data-user");
  
    Swal.fire({
        title: "Are your sure?",
        text: "Reset " + user + "'s Password?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#28a745",
        confirmButtonText: "Confirm",
        cancelButtonColor: "#dc3545"
    }).then((result) => {
        if(result.isConfirmed) {
            $.ajax({
            type: "GET",
            url: "function/resetUserPassword.php",
            data: {
                id: id,
            },
            success: function (response) {
                if (response == "reset") {
                Swal.fire({
                        icon: "success",
                        iconColor: "#28a745",
                        title: "Password has been reset!",
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        customClass: {
                        popup: "small-alert",
                        title: "small-title",
                        content: "small-content",
                        },
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Something went wrong!",
                        text: "Please try again",
                        iconColor: "#dc3545",
                    })
                }
            },
            });
        }
    })
  });
  