document.addEventListener("DOMContentLoaded", function () {
  document.getElementById("draft").addEventListener("click", function (event) {
    event.preventDefault();

    const imagesContainer = document.getElementById("imagesContainer");
    const fileInputs = document.querySelectorAll('input[type="file"]');
    const maxSize = 5000000;
    const allowedExtensions = ["jpg", "jpeg", "png"];

    let alertTriggered = false;
    let invalidFileType = false;

    fileInputs.forEach((fileInput) => {
      const files = fileInput.files;

      if (files.length > 0) {
        const file = files[0];
        const fileExtension = file.name.split(".").pop().toLowerCase();

        // Check for invalid file extension
        if (!allowedExtensions.includes(fileExtension)) {
          invalidFileType = true;
        }

        if (file.size > maxSize && !alertTriggered) {
          alertTriggered = true;
        }
      }
    });

    // If invalid file type found, display error and stop submission
    if (invalidFileType) {
      imagesContainer.scrollIntoView({
        behavior: "smooth",
        block: "center",
        inline: "center",
      });
      Swal.fire({
        icon: "error",
        title: "Invalid file type",
        text: "Only .jpg, .jpeg, or .png files are allowed.",
        confirmButtonText: "Continue",
      });
      return;
    }

    fileInputs.forEach((fileInput) => {
      const files = fileInput.files;

      if (files.length > 0) {
        const file = files[0];
        if (file.size > maxSize && !alertTriggered) {
          alertTriggered = true;
        }
      }
    });

    if (alertTriggered) {
      imagesContainer.scrollIntoView({
        behavior: "smooth",
        block: "center",
        inline: "center",
      });
      Swal.fire({
        icon: "error",
        title: "Maximum file size has been reached",
        text: "Please upload a file less than 5 MB",
        confirmButtonText: "Continue",
      });
      return;
    }

    let maxLandmarkFiles = 3;
    const landmarkInput = document.getElementById("landmark");
    if (landmarkInput && landmarkInput.files.length > maxLandmarkFiles) {
      imagesContainer.scrollIntoView({
        behavior: "smooth",
        block: "center",
        inline: "center",
      });
      Swal.fire({
        icon: "error",
        title: "Maximum file quantity exceeded",
        text: `You can upload a maximum of ${maxLandmarkFiles} images for the landmark.`,
        confirmButtonText: "Continue",
      });
      return;
    }

    var form = document.getElementById("form");
    var formData = new FormData(form);

    const branchContainer = document.getElementById("branchFieldContainer");
    const branch = document.getElementById("branch");
    const warehouse = document.getElementById("warehouse");
    const warning = document.getElementById("required");

    let selectedBranch = null;

    if (branch) {
      selectedBranch = branch.value;
    } else if (warehouse) {
      selectedBranch = warehouse.value;
    } else {
      selectedBranch = null;
    }

    if (selectedBranch) {
      selectedBranch = selectedBranch.trim();
    } else {
      selectedBranch = null;
    }

    console.log(`SELECTED BRANCH: ${selectedBranch}`);

    fetch(`api/checkBranchOnDrafts.php`, {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `selectedBranch=${encodeURIComponent(selectedBranch)}`,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.exists) {
          const isWarehouse = data.isWarehouse;

          console.log(`IS WAREHOUSE: ${isWarehouse}`);

          if (data.isWarehouse) {
            console.log(`WAREHOUSE ALREADY EXISTS`);
          } else {
            console.log(`BRANCH ALREADY EXISTS`);
          }
          Swal.fire({
            icon: "error",
            title: isWarehouse
              ? "Warehouse already exists"
              : "Branch already exists",
            text: isWarehouse
              ? "Please enter different warehouse"
              : "Please enter different branch",
            confirmButtonText: "OKAY",
          });
          return;
        } else {
          console.log(`BRANCH DOES NOT EXISTS`);
        }
      })
      .catch((error) => {
        console.error("Error checking branch on drafts: ", error);
      });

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

    var inputs = form.querySelectorAll("input[required], select[required]");
    inputs.forEach(function (input) {
      input.removeAttribute("required");
    });
    // console.log("Remove required on inputs");

    // SETS THE BORDERS TO DEFAULT
    var inputs = form.querySelectorAll("input, select"); // Select all input and select elements
    inputs.forEach(function (input) {
      input.style.border = "";
      input.style.outline = "";
    });

    Swal.fire({
      title: "Save as Draft?",
      icon: "question",
      showCancelButton: true,
      confirmButtonText: "Save",
      confirmButtonColor: "#3085d6",
      cancelButtonText: "Cancel",
      allowOutsideClick: false,
      customClass: {
        cancelButton: "btn-grey",
      },
    }).then((result) => {
      if (result.isConfirmed) {
        var xhr = new XMLHttpRequest();

        xhr.open("POST", "./functions/draft.php", true);

        xhr.onload = function () {
          // console.log(xhr.status);
          if (xhr.status === 200) {
            try {
              var response = JSON.parse(xhr.responseText);
              console.log(response);
              switch (response.success) {
                case "saved":
                  Swal.fire({
                    icon: "success",
                    iconColor: "#28a745",
                    title: response.message,
                    timer: 1500,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    allowOutsideClick: false,
                  }).then(() => {
                    window.location.href = "drafts.php";
                  });
                  break;
                case "exists":
                  Swal.fire({
                    icon: "error",
                    iconColor: "#d33",
                    title: response.message,
                    text: "Please try other name",
                    timer: 1500,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    allowOutsideClick: false,
                  });
                  break;
                case "limit":
                  Swal.fire({
                    icon: "error",
                    iconColor: "#d33",
                    title: response.message,
                    timer: 1500,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    allowOutsideClick: false,
                  });
                  break;
                case "failed":
                  Swal.fire({
                    icon: "error",
                    iconColor: "#d33",
                    title: response.message,
                    timer: 1500,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    allowOutsideClick: false,
                  });
                  break;
                default:
                  console.log("Unhandled success case: ", response.success);
                  Swal.fire({
                    icon: "error",
                    iconColor: "#d33",
                    title: "Error saving draft",
                    text:
                      response.success ||
                      response.message ||
                      "There was an issue while saving your draft.",
                    timer: 1500,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    allowOutsideClick: false,
                  });
              }
            } catch (error) {
              console.error("Error parsing JSON:", error);
              console.error("Raw response:", xhr.responseText);
            }
          } else {
            Swal.fire({
              icon: "error",
              iconColor: "#d33",
              title: "Invalid server connection!",
              text: "Please try again later.",
              timer: 4000,
              showConfirmButton: false,
              timerProgressBar: true,
              allowOutsideClick: false,
            });
          }
        };
        xhr.send(formData);
      } else {
        // inputs.forEach(function (input) {
        //   if (input && !input.classList.contains("invisible")) {
        //     if (input.type !== "checkbox") {
        //       input.required = true;
        //     } else {
        //       input.removeAttribute("required"); // Remove 'required' from checkboxes
        //     }
        //   }
        //   else {
        //     input.removeAttribute("required");
        //   }
        // });

        inputs.forEach(function (input) {
          // Skip if it's a checkbox
          if (input.type === "checkbox") {
            input.removeAttribute("required");
            return;
          }

          // For file inputs, check if empty AND if a "View" anchor exists for it
          if (input.type === "file") {
            const id = input.id;
            const anchor = document.querySelector('a[href*="' + id + '"]');
            if ((!input.files || input.files.length === 0) && anchor) {
              input.removeAttribute("required");
              return;
            }
          }

          // Handle distance inputs that are shown when a checkbox is checked
          if (input.classList.contains("distance-input")) {
            const inputId = input.id;
            const checkboxId = inputId.replace("checkInput_", "dist_");
            const checkbox = document.getElementById(checkboxId);

            if (
              checkbox &&
              checkbox.checked &&
              !input.classList.contains("invisible")
            ) {
              input.required = true;
            } else {
              input.removeAttribute("required");
            }
          } else {
            // General input visibility check
            if (input.offsetParent !== null) {
              input.required = true;
            } else {
              input.removeAttribute("required");
            }
          }
        });

        console.log("Set inputs as required");
      }
    });
  });
});
