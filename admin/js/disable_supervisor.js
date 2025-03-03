$(".disable").click(function(e) {
                e.preventDefault();

                var user_id = $(this).attr("data-id");
                var username = $(this).attr("user-name");

                Swal.fire({
                    title: "Disable " + username + "'s" + " account?",
                    text: "Account disabling blocks login.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Confirm",
                    confirmButtonColor: "#45eb45",
                    cancelButtonText: "Cancel",
                    cancelButtonColor: "#dc3545",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: "GET",
                            url: "function/disable_user.php",
                            data: {
                                id: user_id
                            },
                            success: function(res) {
                                if (res == "ok") {
                                    Swal.fire({
                                        icon: "success",
                                        iconColor: "#28a745",
                                        title: "Success!",
                                        text: "User has been disabled",
                                        confirmButtonColor: "#45eb45",
                                        confirmButtonText: "Continue",
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: res,
                                        confirmButtonColor: "#EB5546",
                                        confirmButtonText: "Try Again",
                                    }).then(() => {
                                        location.reload();
                                    });
                                }
                            }
                        })
                    }
                })
            })