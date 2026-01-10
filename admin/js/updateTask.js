// Key to use for localStorage
const STORAGE_KEY = "lastBranchSelected";

document.addEventListener("click", (e) => {
  const btn = e.target.closest(".update-task-btn");
  if (!btn) return;

  const taskId = btn.getAttribute("data-task-id");
  const modalType = btn.getAttribute("data-modal-type") || "view";
  const branch = btn.getAttribute("data-branch") || "";

  if (branch) {
    localStorage.setItem(STORAGE_KEY, branch);
  }

  let modal = document.getElementById(`task_edit_${taskId}`);
  if (!modal) {
    modal = document.getElementById(`task_${taskId}`);
  }

  if (modal) {
    const inputBranch = modal.querySelector("input.modal-branch");
    if (inputBranch) {
      inputBranch.value = branch;
    }
  }

  const modalId =
    modalType === "edit" ? `task_edit_${taskId}` : `task_${taskId}`;
  const modalElement = document.getElementById(modalId);
  const bsModal = bootstrap.Modal.getOrCreateInstance(modalElement);
  bsModal.show();
});

$(document).on("submit", 'form[id^="updateTask_"]', function (e) {
  e.preventDefault();

  const $form = $(this);
  const $submitBtn = $form.find('[type="submit"]');
  $submitBtn.prop("disabled", true);

  const branchInput = $form.find("input.modal-branch");
  let branchVal = branchInput.val() || "";

  const storedBranch = localStorage.getItem(STORAGE_KEY) || "";

  if (!branchVal || branchVal !== storedBranch) {
    branchVal = storedBranch;
    branchInput.val(branchVal);
  }

  const formData = $form.serializeArray();
  for (let i = formData.length - 1; i >= 0; i--) {
    if (formData[i].name === "branch") {
      formData.splice(i, 1);
    }
  }
  formData.push({ name: "branch", value: branchVal });

  const updateProgress = $.param(formData);

  $.ajax({
    type: "POST",
    url: "function/updateTask.php",
    data: updateProgress,
    success: function (response) {
      const cleanResponse = response.trim().toLowerCase();

      if (cleanResponse === "updated") {
        Swal.fire({
          icon: "success",
          title: "Updated successfully",
          iconColor: "#28a745",
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          allowOutsideClick: false,
          willClose: () => {
            const modalId = $form.closest(".modal").attr("id");
            if (modalId) {
              const modalElement = document.getElementById(modalId);
              if (modalElement) {
                modalElement.setAttribute("inert", "true");
                const modal = bootstrap.Modal.getInstance(modalElement);
                modal.hide();
              }
            }
          },
        }).then(() => location.reload());
      } else {
        Swal.fire({
          icon: "error",
          title: cleanResponse || "Something went wrong.",
          confirmButtonText: "Try again",
          confirmButtonColor: "#d33",
          allowOutsideClick: false,
        });
      }
    },
    error: function (xhr, status, error) {
      Swal.fire({
        icon: "error",
        title: "AJAX Request Failed",
        text: error,
        confirmButtonColor: "#d33",
      });
    },
    complete: function () {
      $submitBtn.prop("disabled", false);
    },
  });
});
