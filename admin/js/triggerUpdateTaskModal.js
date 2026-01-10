document.addEventListener("click", (e) => {
  const btn = e.target.closest(".update-task-btn");
  if (!btn) return;

  const taskId = btn.getAttribute("data-task-id");
  const modalType = btn.getAttribute("data-modal-type") || "view";
  const branch = btn.getAttribute("data-branch");

  // Try to get modal element by ID
  let modalId = modalType === "edit" ? `task_edit_${taskId}` : `task_${taskId}`;
  let modalElement = document.getElementById(modalId);

  // Fallback if not found
  if (!modalElement) {
    modalId = modalType === "edit" ? `task_${taskId}` : `task_edit_${taskId}`;
    modalElement = document.getElementById(modalId);
  }

  if (!modalElement) {
    console.error(
      `Modal element with id '${modalId}' not found for taskId: ${taskId}`
    );
    return; // Exit early if modal doesn't exist
  }

  const inputBranch = modalElement.querySelector("input.modal-branch");
  if (inputBranch) {
    inputBranch.value = branch || "";
  }

  const bsModal = bootstrap.Modal.getOrCreateInstance(modalElement);
  bsModal.show();
});
