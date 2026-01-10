document.addEventListener("DOMContentLoaded", function () {
  $(document).on("submit", "#approveForm", function (e) {
    e.preventDefault();

    Swal.fire({
      title: "Submit target date?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes",
      allowOutsideClick: false,
    }).then((result) => {
      if (result.isConfirmed) {
        const update = $(this).serialize();
        const updateBtn = document.getElementById("updateBtn");
        updateBtn.disabled = true;

        $.ajax({
          type: "POST",
          url: "functions/updateApproved.php",
          data: update,
          success: function (response) {
            switch (response) {
              case "updated":
                Swal.fire({
                  icon: "success",
                  iconColor: "#28a745",
                  title: "Success",
                  text: "Target date has been added successfully!",
                  timer: 2000,
                  timerProgressBar: true,
                  showConfirmButton: false,
                  allowOutsideClick: false,
                  willClose: () => {
                    location.reload();
                  },
                  customClass: {
                    popup: "small-alert",
                    title: "small-title",
                    content: "small-content",
                  },
                }).then(() => {
                  location.href = "proposals.php";
                });
                break;
              case "invalid":
                Swal.fire({
                  icon: "error",
                  title: "Invalid Target Date",
                  text: "Please refer to the minimum required target date",
                  timer: 4000,
                  timerProgressBar: true,
                  showConfirmButton: false,
                  allowOutsideClick: false,
                  customClass: {
                    popup: "small-alert",
                    title: "small-title",
                    content: "small-content",
                  },
                }).then(() => {
                  Swal.close();
                  updateBtn.disabled = false;
                });
                break;
              default:
                Swal.fire({
                  icon: "error",
                  title: "Something went wrong.",
                  text: "Please try again.",
                  confirmButtonText: "Try again",
                  allowOutsideClick: false,
                  confirmButtonColor: "#d33",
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
        updateBtn.disabled = false;
      }
    });
  });
});

// ADD NEW TARGET DATE FOR APPROVED
function generateDayOptions(modal_id) {
  const selectElement = document.getElementById("target_date_");

  // Check if the select element exists
  if (!selectElement) {
    return;
  }

  // Get current date
  const today = new Date();
  const currentMonth = today.getMonth(); // 0-indexed (0 = January, 11 = December)
  const currentYear = today.getFullYear();

  // Get the number of days in the current month
  const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

  // Clear any previous options
  selectElement.innerHTML = "";

  // Generate options from 1 to the number of days in the current month
  for (let i = 1; i <= daysInMonth; i++) {
    const option = document.createElement("option");
    option.value = i;
    option.textContent = i;

    // Append the option to the select element
    selectElement.appendChild(option);
  }
}

document.querySelectorAll(".modal").forEach(function (modal) {
  const modalId = modal.id;
  generateDayOptions(modalId);
});

function generateDateSelectors() {
  const daySelect = document.getElementById("target_date_");
  const monthSelect = document.getElementById("target_month_");
  const yearSelect = document.getElementById("target_year_");

  const today = new Date();
  today.setDate(today.getDate() + 1);

  const tomorrowDay = today.getDate();
  const tomorrowMonth = today.getMonth();
  const tomorrowYear = today.getFullYear();

  const monthNames = [
    "January",
    "February",
    "March",
    "April",
    "May",
    "June",
    "July",
    "August",
    "September",
    "October",
    "November",
    "December",
  ];

  if (!monthSelect || !yearSelect || !daySelect) {
    console.error("One of the date select elements is missing.");
    return;
  }

  if (!monthSelect.value || monthSelect.value === "") {
    monthSelect.value = monthNames[tomorrowMonth];
  }
  yearSelect.value = tomorrowYear;

  // Get days in the selected month/year
  const daysInMonth = new Date(tomorrowYear, tomorrowMonth + 1, 0).getDate();

  // Populate day dropdown
  daySelect.innerHTML = "";
  for (let i = 1; i <= daysInMonth; i++) {
    const option = document.createElement("option");
    option.value = i;
    option.textContent = i;
    if (i === tomorrowDay) {
      option.selected = true; // Set default selected day
    }
    daySelect.appendChild(option);
  }
}

generateDateSelectors();
