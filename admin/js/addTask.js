// ADD TASK
$("#deptTask").submit(function (e) {
  e.preventDefault();

  const addTask = $(this).serialize();

  $.ajax({
    type: "POST",
    url: "./function/addDeptTasks.php",
    data: addTask,
    success: function (response) {
      switch (response) {
        case "added":
          Swal.fire({
            icon: "success",
            iconColor: "#28a745",
            title: "Tasks Added Successfully",
            text: "Task has been set up",
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false,
            allowOutsideClick: false,
            customClass: {
              popup: "small-alert",
              title: "small-title",
              content: "small-content",
            },
          }).then(() => {
            location.reload();
          });
          break;
        case "exists":
          Swal.fire({
            icon: "error",
            title: "Tasks already exists",
            timer: 2000,
            timerProgressBar: true,
            showConfirmButton: false,
            allowOutsideClick: false,
            customClass: {
              popup: "small-alert",
              title: "small-title",
              content: "small-content",
            },
          });
          break;
        default:
          Swal.fire({
            icon: "error",
            title: "Something went wrong.",
            text: "Please try again.",
            confirmButtonText: "Try again",
            confirmButtonColor: "#d33",
            allowOutsideClick: false,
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
        allowOutsideClick: false,
      });
    },
  });
});
