// ELIMINATE NUMBERS IN MANAGERS INPUT FIELD
      function checkInputs() {
        var inputNames = document.querySelectorAll(".input");

        if (inputNames) {
          inputNames.forEach(input => {
            input.addEventListener("input", function() {
              this.value = this.value.replace(/[^A-Za-z\s]/g, '');
            })
          })
        }
      }