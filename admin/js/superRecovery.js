$(document).ready(function () {
    $("#superRecoveryPass").submit(function (e) {
        e.preventDefault();

        const recover = $(this).serialize();
        const rcvryBtn = document.getElementById("recoveryBtn");
        rcvryBtn.disabled = true;

        $.ajax({
            type: "POST",
            url: "./superRecovery.php",
            data: recover,
            success: function (response) {
                if (response === "saved") {
                    Swal.fire({
                        icon: "success",
                        iconColor: "#28a745",
                        title: "Answers has been saved.",
                        text: "You can use it to recover your password next time to login.",
                        timer: 4000,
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
                } else if (response === "unknown") {
                    Swal.fire({
                        icon: "error",
                        title: "Unknown user.",
                        text: "Please try again.",
                        confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
                    }).then(() => {
                        location.reload();
                    });
                } else if (response === "invalidcsrf") {
                    location.href = "config.php?logout=true";
                } else if(response === "existed") {
                    Swal.fire({
                        icon: "error",
                        title: "Something went wrong",
                        text: "You already have the necessary credentials for recovering your password",
                        confirmButtonText: "OKAY",
                            confirmButtonColor: "#d33",
                    }).then(() => {
                        location.reload();
                    });
                } else {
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
