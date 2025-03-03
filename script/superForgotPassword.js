$(document).ready(function () {
    $("#superForgotPassword").submit(function (e) {
        e.preventDefault();

        const forgotData = $(this).serialize();
        const forgotBtn = document.getElementById("forgotBtn");
        forgotBtn.disabled = true;

        $.ajax({
            type: "POST",
            url: "./superForgot.php",
            data: forgotData,
            success: function (res) {
                switch (res) {
                    case "yes":
                        Swal.fire({
                            icon: "success",
                            iconColor: "#28a745",
                            title: "Verified user",
                            text: "Logging in...",
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            willClose: () => {
                                window.location = "./admin/super_proposals.php";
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
                            title: "Unrecognized user.",
                            text: "Please enter a valid credentials.",
                            confirmButtonText: "OKAY",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            location.reload();
                        });
                        break;
                    case "unknown":
                        Swal.fire({
                            icon: "error",
                            title: "Invalid.",
                            text: "Please enter a valid credential.",
                            confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            location.reload();
                        });
                        break;
                    case "unrecognized":
                        Swal.fire({
                            icon: "error",
                            title: "Failed attempt.",
                            text: "Please enter a valid credential.",
                            confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            location.reload();
                        });
                        break;
                    case "csrf":
                        location.href = "config.php?logout=true";
                        break;
                    default:
                        Swal.fire({
                            icon: "error",
                            title: res,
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
