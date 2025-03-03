$(document).ready(function () {
    $("#viewerFirstLoginPass").submit(function (e) {
        e.preventDefault();

        const change = $(this).serialize();
        const savePassBtn = document.getElementById("savePassBtn");
        savePassBtn.disabled = true;

        var myModal = new bootstrap.Modal(document.getElementById("modal"));

        $.ajax({
            type: "POST",
            url: "./functions/firstLoginPass.php",
            data: change,
            success: function (response) {
                switch (response) {
                    case "changed":
                        Swal.fire({
                            icon: "success",
                            iconColor: "#28a745",
                            title: "Success.",
                            text: "Your password has been updated!",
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
                            title: "Password does not match.",
                            text: "Please match your password",
                            confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
                        }).then(() => {
                            location.reload();
                        });
                        break;
                    case "csrf":
                        location.href = "./functions/config.php?logout=true";
                    default:
                        Swal.fire({
                            icon: "error",
                            title: "Something went wrong.",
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
