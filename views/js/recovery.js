$(document).ready(function () {
  $("#recoveryPass").submit(function (e) {
    e.preventDefault();

    const recover = $(this).serialize();
    const recoveryBtn = document.getElementById("recoveryBtn");
    recoveryBtn.disabled = true;

    $.ajax({
      type: "POST",
      url: "./functions/recovery.php",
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
              popup: "small-alert",
              title: "small-title",
              content: "small-content",
            },
          });
        } else if (response === "csrf") {
          location.href = "./functions/config.php?logout=true";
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
