$(document).ready(function () {
    $("#recoveryPass").submit(function (e) {
        e.preventDefault();

        const recover = $(this).serialize();
        const rcvryBtn = document.getElementById("recoveryBtn");
        rcvryBtn.disabled = true;

        $.ajax({
            type: "POST",
            url: "./recovery.php",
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
                        allowOutsideClick: false,
                        willClose: () => {
                            location.reload();
                        },
                        customClass: {
                            popup: 'small-alert',
                            title: 'small-title',
                            content: 'small-content'
                        }
                    })
                } else if (response === "invalidcsrf") {
                    location.href = "config.php?logout=true";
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
