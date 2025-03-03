$("#updateSuperAccount").submit(function (e) {
    e.preventDefault();
    var userData = $(this).serialize();

    var button = document.getElementById("save");
    button.disabled = true;

    $.ajax({
        type: "POST",
        url: "./superUpdate.php",
        data: userData,
        success: function (res) {
            switch (res) {
                case "success":
                    Swal.fire({
                        icon: "success",
                        iconColor: "#28a745",
                        title: "Updated successfully",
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
                case "invalid":
                    Swal.fire({
                        icon: "error",
                        title: "Unable to update password",
                        text: "Please try again",
                        confirmButtonText: "Try again",
                        confirmButtonColor: "#d33",
                    }).then(() => {
                        location.reload();
                    });
                    break;
                case "unmatched":
                    Swal.fire({
                        icon: "error",
                        title: "Password unmatched!",
                        text: "Please confirm your password",
                        confirmButtonText: "Try again",
                        confirmButtonColor: "#d33",
                    }).then(() => {
                        location.reload();
                    });
                    break;
                case "invalidcsrf":
                    Swal.fire({
                        icon: "error",
                        title: "Invalid CSRF token",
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
