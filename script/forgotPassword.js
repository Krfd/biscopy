$(document).ready(function () {
    $("#forgotPassword").submit(function (e) {
        e.preventDefault();

        const forgotData = $(this).serialize();
        const forgotBtn = document.getElementById("forgotBtn");
        forgotBtn.disabled = true;

        var forgotModal = new bootstrap.Modal(
            document.getElementById("forgot")
        );
        forgotModal.hide();

        $.ajax({
            type: "POST",
            url: "./forgot.php",
            data: forgotData,
            success: function (res) {
                switch (res) {
                    case "user":
                        Swal.fire({
                            icon: "success",
                            iconColor: "#28a745",
                            title: "Verified user",
                            text: "Logging in...",
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            willClose: () => {
                                window.location = "./home.php"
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
                            title: "Verified user",
                            text: "Logging in...",
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            willClose: () => {
                                window.location = "./admin/userProposals.php";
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
                            text: "Please enter your valid credentials.",
                            confirmButtonText: "OKAY",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            location.reload();
                        });
                        break;
                    case "disabled":
                        Swal.fire({
                            icon: "error",
                            title: "Account has been disabled.",
                            text: "Please contact the administrator for more details.",
                            confirmButtonText: "OKAY",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            location.reload();
                        });
                        break;
                    case "unknown":
                        Swal.fire({
                            icon: "error",
                            title: "Invalid input.",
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
                            text: "The system does not recognized the account you're trying to access.",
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
