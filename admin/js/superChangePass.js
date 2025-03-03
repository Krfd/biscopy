$(document).ready(function () {
    $("#changePass").submit(function (e) {
        e.preventDefault();

        const change = $(this).serialize();
        const savePassBtn = document.getElementById("savePassBtn");
        savePassBtn.disabled = true;

        var myModal = new bootstrap.Modal(document.getElementById("modal"));

        $.ajax({
            type: "POST",
            url: "./superChangePass.php",
            data: change,
            success: function (response) {
                switch (response) {
                    case "changed":
                        Swal.fire({
                            icon: "success",
                            iconColor: "#28a745",
                            title: "Password has been updated successfully.",
                            timer: 2000,
                            timerProgressBar: true,
                            showConfirmButton: false,
                            willClose: () => {
                                myModal.hide();
                                location.reload();
                            },
                            customClass: {
                                popup: 'small-alert',
                                title: 'small-title',
                                content: 'small-content'
                            }
                        })
                        break;
                    case "unmatched":
                        Swal.fire({
                            icon: "error",
                            title: "Invalid username or password.",
                            text: "Please enter a valid username or password",
                            confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            history.back();
                        });
                        break;
                    case "invalidcsrf":
                        location.hef = "super_config.php?logout=true";
                        break;
                    default:
                        Swal.fire({
                            icon: "error",
                            title: "Something went wrong.",
                            text: "Please try again.",
                            confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            history.back();
                        });
                }
            },
        });
    });
});
