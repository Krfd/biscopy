document.getElementById("draft").addEventListener("click", function (event) {
  event.preventDefault();

  var form = document.getElementById("form");
  var formData = new FormData(form);

  const branchContainer = document.getElementById("branchFieldContainer");
  const branch = document.getElementById("branch");
  const warehouse = document.getElementById("warehouse");
  const warning = document.getElementById("required");

  if (branch) {
    if (branch.value.trim() === "") {
      branchContainer.scrollIntoView({
        behavior: "smooth",
        block: "center",
        inline: "center",
      });
      branch.style.border = "1px solid #dc3545";
      branch.style.outline = "1px solid #dc3545";
      warning.removeAttribute("hidden");
      return;
    }
  }
  if (warehouse) {
    if (warehouse.value.trim() === "") {
      branchContainer.scrollIntoView({
        behavior: "smooth",
        block: "center",
        inline: "center",
      });
      warehouse.style.border = "1px solid #dc3545";
      warehouse.style.outline = "1px solid #dc3545";
      warning.removeAttribute("hidden");
      return;
    }
  }

  // Get all the input and select elements with 'required' attribute
  var inputs = form.querySelectorAll("input[required], select[required]");

  // Remove the "required" attribute from all inputs and selects
  inputs.forEach(function (input) {
    input.removeAttribute("required");
  });

  // Show SweetAlert2 confirmation modal
  Swal.fire({
    title: "Save as Draft?",
    icon: "question",
    showCancelButton: true,
    confirmButtonText: "Save",
    confirmButtonColor: "#3085d6",
    cancelButtonText: "Cancel",
    customClass: {
      cancelButton: "btn-grey",
    },
  }).then((result) => {
    if (result.isConfirmed) {
      var xhr = new XMLHttpRequest();

      xhr.open("POST", "./functions/draft.php", true);

      xhr.onload = function () {
        if (xhr.status === 200) {
          var response = JSON.parse(xhr.responseText);
          if (response.success === "saved") {
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: response.message,
              timer: 1500,
              showConfirmButton: false,
              timerProgressBar: true,
              allowOutsideClick: false,
            }).then(() => {
              location.href = "drafts.php";
            });
          } else if (response.success === "exists") {
            Swal.fire({
              icon: "error",
              iconColor: "#d33",
              title: response.message,
              text: "Please try other names",
              timer: 1500,
              showConfirmButton: false,
              timerProgressBar: true,
              allowOutsideClick: false,
            });
          } else {
            Swal.fire({
              icon: "error",
              iconColor: "#d33",
              title: "Error saving draft",
              text:
                response.message ||
                "There was an issue while saving your draft.",
              timer: 1500,
              showConfirmButton: false,
              timerProgressBar: true,
              allowOutsideClick: false,
            }).then(() => {
              location.reload();
            });
          }
        } else {
          Swal.fire({
            icon: "error",
            iconColor: "#d33",
            title: response,
            timer: 1500,
            showConfirmButton: false,
            timerProgressBar: true,
          });
          console.log(response);
        }
      };
      xhr.send(formData);
    }
  });
});
