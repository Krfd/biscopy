// MOVE TASK
$(".move").click(function (e) {
  e.preventDefault();

  var task_id = $(this).attr("data-id");
  var user_id = $(this).attr("data-transfer-to");
  var dept = $(this).attr("data-department");
  var supervisor = $(this).attr("data-supervisor");

  //   console.log(task_id);
  //   console.log(user_id);
  //   console.log(dept);
  console.log(supervisor);

  Swal.fire({
    title: "Move this task to " + dept + "?",
    icon: "question",
    showCancelButton: true,
    confirmButtonColor: "#28a745",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes",
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        type: "GET",
        url: "function/move_task.php",
        data: {
          id: task_id,
          user_id: user_id,
          dept: dept,
          supervisor: supervisor,
        },
        success: function (response) {
          switch (response) {
            case "moved":
              Swal.fire({
                icon: "success",
                iconColor: "#28a745",
                title: "Moved Successfully!",
                text: "Task has been transferred to " + dept + ".",
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: false,
                customClass: {
                  popup: "small-alert",
                  title: "small-title",
                  content: "small-content",
                },
              }).then(() => {
                location.reload();
              });
              break;
            case "error":
              Swal.fire({
                icon: "error",
                title: "Error Moving task to " + dept + ".",
                text: "Please try again.",
                confirmButtonText: "Try again",
                confirmButtonColor: "#d33",
              }).then(() => {
                location.reload();
              });
              break;
            default:
              Swal.fire({
                icon: "error",
                title: response,
                text: response,
                confirmButtonText: "Try again",
                confirmButtonColor: "#d33",
              }).then(() => {
                location.reload();
              });
          }
        },
        error: function (xhr, status, error) {
          Swal.fire({
            icon: "error",
            title: "Request Failed",
            text: "There was an error processing your request. Please try again later.",
            confirmButtonText: "Try again",
            confirmButtonColor: "#d33",
          }).then(() => {
            location.reload();
          });
        },
      });
    }
  });
});
