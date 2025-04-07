$(".modal").on('submit', "form[id^='setAdmin_']", function(e) {
  e.preventDefault();
    var updateAdmin = $(this).serialize();
    
    $.ajax({
        type: "POST",
        url: "./function/userAsAdmin.php",
        data: updateAdmin,
        success: function(res) {
            switch (res) {
                case "admin":
                    Swal.fire({
                        icon: "success",
                        iconColor: "#28a745",
                        title: "Updated successfully",
                        text: "User has been set as Administrator.",
                        timer: 2000,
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
                    }).then(() => {
                        location.reload();
                    })
                    break;
                case "user":
                    Swal.fire({
                        icon: "success",
                        iconColor: "#28a745",
                        title: "User has been updated",
                        timer: 2000,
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
                    }).then(() => {
                        location.reload();
                    })
                    break;
                case "existed":
                    Swal.fire({
                        icon: "error",
                        title: "Username is already taken",
                        text: "Please try another username.",
                        confirmButtonText: "Try again",
                        confirmButtonColor: "#d33",
                            allowOutsideClick: false,
                    })
                    break;
                case "invalidcsrf":
                    location.href = "./super_config.php?logout=true";
                    break;
                default:
                    Swal.fire({
                        icon: "error",
                        title: res,
                        confirmButtonText: "Try again",
                            confirmButtonColor: "#d33",
                            allowOutsideClick: false,
                    })
            }
        },
    });
});