$(document).ready(function () {
  $("#forgot").click(function (e) {
    e.preventDefault();

    Swal.fire({
      icon: "warning",
      title:
        "Please contact Software Development for account recovery assistance, or call 0967-302-5163",
      confirmButtonText: "OKAY",
    });
  });
});
