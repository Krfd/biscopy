// ELIMINATE NUMBERS IN MANAGERS INPUT FIELD
function checkInputs() {
  var inputNames = document.querySelectorAll(".input");
  if (inputNames) {
    inputNames.forEach((input) => {
      input.addEventListener("input", function () {
        this.value = this.value.replace(/[^A-Za-z\s]/g, "");
      });
    });
  }
}

document.addEventListener("DOMContentLoaded", function () {
  // SHOW NEW PASSWORD FROM PROMPT
  const newPassInput = document.getElementById("new");
  const confirmPassInput = document.getElementById("confirmPassword");
  const showNewPass = document.getElementById("showNewPassword");
  const showConfirmPass = document.getElementById("showConfirmPassword");

  if (showNewPass) {
    showNewPass.addEventListener("click", function (e) {
      e.preventDefault();

      if (newPassInput.type == "password") {
        newPassInput.type = "text";
        // open
        showNewPass.classList.remove("bi-eye-slash-fill");
        showNewPass.classList.add("bi-eye-fill");
      } else {
        newPassInput.type = "password";
        // close
        showNewPass.classList.remove("bi-eye-fill");
        showNewPass.classList.add("bi-eye-slash-fill");
      }
    });
  } else {
    return;
  }

  if (showConfirmPass) {
    showConfirmPass.addEventListener("click", function (e) {
      e.preventDefault();

      if (confirmPassInput.type == "password") {
        confirmPassInput.type = "text";
        // open
        showConfirmPass.classList.remove("bi-eye-slash-fill");
        showConfirmPass.classList.add("bi-eye-fill");
      } else {
        confirmPassInput.type = "password";

        // close
        showConfirmPass.classList.remove("bi-eye-fill");
        showConfirmPass.classList.add("bi-eye-slash-fill");
      }
    });
  } else {
    return;
  }
  // END OF SHOW NEW PASSWORD

  function convertToUppercase(inputField) {
    // Make sure inputField is the input element and convert its value to uppercase
    if (inputField && inputField.value) {
      inputField.value = inputField.value.toUpperCase();
    }
  }

  // Function to handle phone number input
  function validatePhoneNumber(event) {
    const input = event.target;
    let value = input.value;

    // Remove all non-numeric characters
    value = value.replace(/\D/g, ""); // Removes everything that's not a digit

    // Ensure the first two digits are '09'
    if (value.length > 0 && value[0] !== "0") {
      value = "0" + value; // Add '0' at the start if missing
    }
    if (value.length > 1 && value[1] !== "9") {
      value = "09" + value.substring(2); // Force '09' as the first two digits
    }

    // Set the cleaned and modified value back to the input field
    input.value = value;
  }

  // Event listener to handle input event for phone number fields
  window.onload = function () {
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach((input) => {
      input.addEventListener("input", validatePhoneNumber);
    });
  };

  document.addEventListener("contextmenu", function (e) {
    e.preventDefault();
  });

  document.onkeydown = function (e) {
    if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && e.keyCode == 73)) {
      // F12 or Ctrl+Shift+I
      return false;
    }
  };
});
