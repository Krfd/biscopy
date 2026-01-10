document.addEventListener("DOMContentLoaded", function () {
  let addPrqEnabled = false;
  let prqContainerExists = false;

  let selectedCategory = getSelectedCategory();

  function getSelectedCategory() {
    const selectedCategory = document.querySelector(
      'input[name="category"]:checked'
    );
    return selectedCategory ? selectedCategory.value : null;
  }

  const radioButtons = document.querySelectorAll('input[name="category"]');
  radioButtons.forEach((radio) => {
    radio.addEventListener("change", function () {
      selectedCategory = this.value;
    });
  });

  function toggleTaskButtons() {
    const taskInput = document.getElementById("task");
    const addPrqButton = document.getElementById("addPrerequisite");
    const saveButton = document.getElementById("taskSubmitBtn");

    const prerequisiteCheckboxes = document.querySelectorAll(
      'input[name="prerequisite[]"]'
    );

    let hasUncheckedCheckbox = Array.from(prerequisiteCheckboxes).some(
      (checkbox) => !checkbox.checked
    );

    if (taskInput.value.trim() !== "") {
      if (addPrqButton && !addPrqEnabled && !prqContainerExists) {
        // Check if it hasn't been enabled before
        addPrqButton.disabled = false;
        addPrqEnabled = true;
      }
      saveButton.disabled = false;
    } else {
      if (addPrqButton && !prqContainerExists) {
        addPrqButton.disabled = true;
        addPrqEnabled = false;
      }
      saveButton.disabled = true;
    }

    if (prerequisiteCheckboxes) {
      if (hasUncheckedCheckbox) {
        saveButton.disabled = true;
      }
    }
  }

  function setupTaskInputHandling() {
    const taskInput = document.getElementById("task");

    if (taskInput) {
      taskInput.addEventListener("input", toggleTaskButtons);
    }
  }

  function setupAddPrerequisiteHandling() {
    const addPrqButton = document.getElementById("addPrerequisite");
    const taskContainer = document.getElementById("taskContainer");
    const taskSubmitButton = document.getElementById("taskSubmitBtn");
    let deptContainer = [];
    let prqTitle,
      taskListsContainer,
      taskItemContainer,
      removeButton,
      trashIcon;

    const branch = document.getElementById("branch");
    branchValue = branch.value;

    if (addPrqButton) {
      addPrqButton.addEventListener("click", function (event) {
        prqContainerExists = false;
        event.preventDefault();

        if (prqContainerExists) {
          return;
        }

        addPrqButton.disabled = true;
        addButtonClicked = true;

        taskSubmitButton.disabled = true;

        prqTitle = document.createElement("label");
        prqTitle.classList.add("fw-semibold", "mt-2");
        prqTitle.innerHTML = "Prerequisite <span class='text-danger'>*</span>";

        taskListsContainer = document.createElement("div");
        taskListsContainer.classList.add(
          "d-flex",
          "flex-column",
          "gap-1",
          "mt-2"
        );

        taskItemContainer = document.createElement("div");

        taskListsContainer.appendChild(taskItemContainer);
        taskContainer.appendChild(prqTitle);
        taskContainer.appendChild(taskListsContainer);

        trashIcon = document.createElement("i");
        trashIcon.classList.add("bi", "bi-trash3");

        // Add a Remove button to remove the content
        removeButton = document.createElement("button");
        removeButton.classList.add(
          "btn",
          "btn-danger",
          "mt-2",
          "btn-sm",
          "float-end"
        );
        removeButton.setAttribute("data-bs-toggle", "tooltip");
        removeButton.setAttribute("title", "Remove Prerequisite");
        removeButton.appendChild(trashIcon);

        // Add event listener to remove button
        removeButton.addEventListener("click", function (event) {
          event.preventDefault();
          removeAddedContent();
        });

        taskContainer.insertBefore(removeButton, taskListsContainer);

        fetch(
          `api/fetchDept.php?department=${personRegion}&branch_status=${selectedCategory}`
        )
          .then((res) => res.text())
          .then((text) => {
            // console.log(`SELECTED CATEGORY: ${selectedCategory}`)
            return JSON.parse(text);
          })
          .then((data) => {
            if (data.error) {
              throw new Error(data.error);
            }

            deptContainer = data.options;

            taskItemContainer.innerHTML = "";

            if (deptContainer.length === 0) {
              const noDeptLabel = document.createElement("span");
              noDeptLabel.textContent = "No Available Department";
              taskItemContainer.appendChild(noDeptLabel);
            } else {
              deptContainer.forEach((deptData) => {
                const deptCheckboxWrapper = document.createElement("div");
                deptCheckboxWrapper.classList.add("form-check", "ps-3", "ms-3");

                const deptCheckbox = document.createElement("input");
                deptCheckbox.type = "checkbox";
                deptCheckbox.name = "prerequisiteDept[]";
                deptCheckbox.classList.add("form-check-input");
                deptCheckbox.id = `dept-${deptData.user_id}`;
                deptCheckbox.value = deptData.user_id;

                const deptLabel = document.createElement("label");
                deptLabel.classList.add("form-check-label");
                deptLabel.setAttribute("for", `dept-${deptData.user_id}`);
                deptLabel.textContent = deptData.region;

                deptCheckboxWrapper.appendChild(deptCheckbox);
                deptCheckboxWrapper.appendChild(deptLabel);
                taskItemContainer.appendChild(deptCheckboxWrapper);

                deptCheckbox.addEventListener("change", function () {
                  const taskWrapper =
                    deptCheckboxWrapper.querySelector(".tasks-wrapper");
                  const deptTasksCheckboxes = taskWrapper
                    ? taskWrapper.querySelectorAll('input[type="checkbox"]')
                    : [];

                  if (deptCheckbox.checked) {
                    if (deptTasksCheckboxes.length > 0) {
                      deptTasksCheckboxes[0].checked = true;
                    }
                  } else {
                    deptTasksCheckboxes.forEach((taskCheckbox) => {
                      taskCheckbox.checked = false;
                    });
                    taskSubmitButton.disabled = true;
                  }

                  if (deptCheckbox.checked) {
                    fetchTasksForDepartment(
                      deptData.user_id,
                      deptData.region,
                      deptCheckboxWrapper
                    );
                  } else {
                    if (taskWrapper) {
                      taskWrapper.innerHTML = "";
                    }
                  }
                  toggleSubmitButton();
                });
              });
            }
          })
          .catch((error) => {
            console.error("Error fetching departments: ", error);
            addPrqButton.disabled = false;
          });
        prqContainerExists = true;
      });
    }

    function fetchTasksForDepartment(userId, department, deptWrapper) {
      fetch(
        `api/fetchTasks.php?user_id=${userId}&department=${department}&branch_status=${selectedCategory}`
      )
        .then((response) => {
          if (!response.ok) {
            throw new Error("Failed to fetch tasks for this department");
          }
          return response.json();
        })
        .then((taskData) => {
          if (taskData.error) {
            throw new Error(taskData.error);
          }

          // console.log(`SELECTED CAT: ${selectedCategory}`)

          const tasks = taskData.tasks;
          let tasksWrapper = deptWrapper.querySelector(".tasks-wrapper");

          if (!tasksWrapper) {
            tasksWrapper = document.createElement("div");
            tasksWrapper.classList.add("tasks-wrapper", "mt-2", "ps-4");
            deptWrapper.appendChild(tasksWrapper);
          }

          tasksWrapper.innerHTML = "";

          if (tasks.length === 0) {
            const noTasksLabel = document.createElement("span");
            noTasksLabel.textContent =
              "No tasks available for this department.";
            tasksWrapper.appendChild(noTasksLabel);
          } else {
            tasks.forEach((deptTasks, index) => {
              // console.log("Task Data:", deptTasks);
              // console.log(`PRQ TASK CATEGORY: ${deptTasks.branch_category}`);
              const taskItemCheckbox = document.createElement("input");
              taskItemCheckbox.type = "checkbox";
              taskItemCheckbox.classList.add("form-check-input");
              taskItemCheckbox.id = deptTasks.id;
              taskItemCheckbox.value = deptTasks.id;
              taskItemCheckbox.name = "prerequisite[]";

              const taskItemLabel = document.createElement("label");
              taskItemLabel.textContent = deptTasks.tasks;
              taskItemLabel.classList.add("ms-1");
              taskItemLabel.setAttribute("for", `${deptTasks.id}`);

              const inlineWrapper = document.createElement("div");
              inlineWrapper.classList.add("d-flex", "align-items-baseline");
              inlineWrapper.appendChild(taskItemCheckbox);
              inlineWrapper.appendChild(taskItemLabel);

              tasksWrapper.appendChild(inlineWrapper);

              taskItemCheckbox.addEventListener("change", function () {
                toggleSubmitButton();
              });

              if (index === 0) {
                taskItemCheckbox.checked = true;
                taskSubmitButton.disabled = false;
              }
              taskItemCheckbox.addEventListener("change", function () {
                if (taskItemCheckbox.checked) {
                  toggleSubmitButton();
                } else {
                  toggleSubmitButton();
                }
              });
            });
          }
          removePrq;
        })
        .catch((error) => {
          console.error("Error fetching tasks: ", error);
        });
    }

    function toggleSubmitButton() {
      const deptCheckboxes = document.querySelectorAll(
        '.form-check input[type="checkbox"]'
      );
      const branch = document.getElementById("branch");
      const taskSubmitButton = document.getElementById("taskSubmitBtn");

      let isSubmitEnabled = true;

      Array.from(deptCheckboxes).forEach((deptCheckbox) => {
        if (deptCheckbox.checked) {
          const taskWrapper = deptCheckbox
            .closest(".form-check")
            .querySelector(".tasks-wrapper");

          if (taskWrapper) {
            const taskCheckboxes = taskWrapper.querySelectorAll(
              'input[type="checkbox"]'
            );

            const isAnyTaskChecked = Array.from(taskCheckboxes).some(
              (taskCheckbox) => taskCheckbox.checked
            );

            if (!isAnyTaskChecked) {
              isSubmitEnabled = false;
            }
            taskSubmitButton.disabled = !isSubmitEnabled;
          }
        }
      });
      branch.addEventListener("change", function () {
        if (branch.value.trim() !== "") {
          taskSubmitButton.disabled = isSubmitEnabled;
        } else {
          taskSubmitButton.disabled = !isSubmitEnabled;
        }
      });
    }

    // Function to remove added content and reset button states
    function removeAddedContent() {
      if (prqTitle) prqTitle.remove();
      if (taskListsContainer) taskListsContainer.remove();

      if (removeButton) removeButton.remove();

      const task = document.getElementById("task");

      if (task.value.trim() == "") {
        addPrqButton.disabled = true;
        addButtonClicked = true;
        taskSubmitButton.disabled = true;
      } else {
        addPrqButton.disabled = false;
        addButtonClicked = false;
        taskSubmitButton.disabled = false;
      }
    }
    toggleSubmitButton();
  }

  setupTaskInputHandling();
  setupAddPrerequisiteHandling();

  function removePrq() {
    const removePrqButton = document.getElementById("removePrq_");
    if (removePrqButton) {
      removePrqButton.addEventListener("click", function () {
        const prqContainer = document.querySelector(
          "div[id^='removePrqContainer_']"
        );

        if (prqContainer) {
          prqContainer.classList.add("d-none");
        } else {
          console.error(
            "No button with id starting with 'removeDept_' was found."
          );
        }
      });
    }
  }
  removePrq();
});
