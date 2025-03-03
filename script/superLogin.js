$(document).ready(function () {
    $("#superLogin").submit(function (e) {
        e.preventDefault();
        var superLoginData = $(this).serialize();

        var superLoginButton = document.getElementById("superLoginButton");
        superLoginButton.disabled = true;

        $.ajax({
            type: "POST",
            url: "./super_process.php",
            data: superLoginData,
            success: function (res) {
                switch (res) {
                    case "user":
                        Swal.fire({
                            icon: "success",
                            iconColor: "#28a745",
                            title: "Logged in successfully",
                            text: "Please wait...",
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            willClose: () => {
                                window.location = "./admin/super_proposals.php"
                            },
                            customClass: {
                                popup: 'small-alert',
                                title: 'small-title',
                                content: 'small-content'
                            }
                        });
                        break;
                    case "invalid":
                        Swal.fire({
                            icon: "error",
                            title: "Invalid user",
                            text: "Please enter a valid credential",
                            confirmButtonText: "OKAY",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            location.reload();
                        });
                        break;
                    case "unknown":
                        Swal.fire({
                            icon: "error",
                            title: "No account has been found",
                            text: "Please verify the details and try again.",
                            confirmButtonText: "OKAY",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            location.reload();
                        });
                        break;
                    case "invalidcsrf":
                        location.href = "./config.php?logout=true";
                        break;
                    default:
                        Swal.fire({
                            icon: "error",
                            title: res,
                            confirmButtonText: "OKAY",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            location.reload();
                        });
                }
            },
        });
    });
});

function showPass() {
    let pass = document.getElementById("password");
    if (pass.type === "password") {
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
