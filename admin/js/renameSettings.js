// REGION
$(document).on("submit", 'form[id^="updateRegion_"]', function (e) {
  e.preventDefault();

  const formId = $(this).attr("id");
  const regionId = formId.split("_")[1];
  const renameBtn = document.getElementById(`renameBtn_${regionId}`);

  Swal.fire({
    title: "Rename this region?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Rename",
    allowOutsideClick: false,
  }).then((result) => {
    if (result.isConfirmed) {
      const rename = $(this).serialize();
      renameBtn.disabled = true;

      $.ajax({
        type: "POST",
        url: "./function/renameRegion.php",
        data: rename,
        success: function (response) {
          switch (response) {
            case "updated":
              Swal.fire({
                icon: "success",
                iconColor: "#28a745",
                title: "Success",
                text: "Region has been renamed",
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
              });
              break;
            case "existed":
              Swal.fire({
                icon: "error",
                title: "Region already exists",
                text: "Please try again",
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
                Swal.close();
              });
              break;
            case "invalid":
              Swal.fire({
                icon: "error",
                title: "Invalid renaming of region",
                text: "Please try again",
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
              });
              break;
            default:
              Swal.fire({
                icon: "error",
                // title: response,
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
      renameBtn.disabled = false;
    }
  });
});

// DEPARTMENT
$(document).on("submit", 'form[id^="updateDept_"]', function (e) {
  e.preventDefault();

  const formId = $(this).attr("id");
  const regionId = formId.split("_")[1];
  const renameBtn = document.getElementById(`renameDept_${regionId}`);

  Swal.fire({
    title: "Rename this department?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Rename",
    allowOutsideClick: false,
  }).then((result) => {
    if (result.isConfirmed) {
      const rename = $(this).serialize();
      renameBtn.disabled = true;

      $.ajax({
        type: "POST",
        url: "./function/renameDepartment.php",
        data: rename,
        success: function (response) {
          switch (response) {
            case "updated":
              Swal.fire({
                icon: "success",
                iconColor: "#28a745",
                title: "Success",
                text: "Department has been renamed",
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
              });
              break;
            case "existed":
              Swal.fire({
                icon: "error",
                title: "Department already exists",
                text: "Please try again",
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
                Swal.close();
              });
              break;
            case "invalid":
              Swal.fire({
                icon: "error",
                title: "Invalid renaming of department",
                text: "Please try again",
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
              });
              break;
            default:
              Swal.fire({
                icon: "error",
                // title: response,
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
      renameBtn.disabled = false;
    }
  });
});

// COMPANY
$(document).on("submit", 'form[id^="renameCompany_"]', function (e) {
  e.preventDefault();

  const formId = $(this).attr("id");
  const companyId = formId.split("_")[1];
  const companyBtn = document.getElementById(`renameCompanyBtn_${companyId}`);

  Swal.fire({
    title: "Rename company name?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes",
    allowOutsideClick: false,
  }).then((result) => {
    if (result.isConfirmed) {
      const company = $(this).serialize();
      companyBtn.disabled = true;

      $.ajax({
        type: "POST",
        url: "./function/renameCompany.php",
        data: company,
        success: function (response) {
          switch (response) {
            case "updated":
              Swal.fire({
                icon: "success",
                iconColor: "#28a745",
                title: "Success",
                text: "Company has been renamed",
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
              });
              break;
            case "existed":
              Swal.fire({
                icon: "error",
                title: "Company already exists",
                text: "Please try again",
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
                Swal.close();
              });
              break;
            case "invalid":
              Swal.fire({
                icon: "error",
                title: "Invalid renaming of company",
                text: "Please try again",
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
    }
  });
});

// BANK
$(document).on("submit", 'form[id^="renameBank_"]', function (e) {
  e.preventDefault();

  const formId = $(this).attr("id");
  const bankId = formId.split("_")[1];
  const bankBtn = document.getElementById(`renameBankBtn_${bankId}`);

  Swal.fire({
    title: "Rename bank name?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes",
    allowOutsideClick: false,
  }).then((result) => {
    if (result.isConfirmed) {
      const bank = $(this).serialize();
      bankBtn.disabled = true;

      $.ajax({
        type: "POST",
        url: "./function/renameBank.php",
        data: bank,
        success: function (response) {
          sessionStorage.setItem("scrollToBankId", `bankContainer`);
          switch (response) {
            case "updated":
              Swal.fire({
                icon: "success",
                iconColor: "#28a745",
                title: "Success",
                text: "Bank has been renamed",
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
              });
              break;
            case "existed":
              Swal.fire({
                icon: "error",
                title: "Bank name already exists",
                text: "Please try again",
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
                Swal.close();
              });
              break;
            case "invalid":
              Swal.fire({
                icon: "error",
                title: "Invalid renaming of bank",
                text: "Please try again",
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
    }
  });
});

// TELCO
$(document).on("submit", 'form[id^="renameTelco_"]', function (e) {
  e.preventDefault();

  const formId = $(this).attr("id");
  const telcoId = formId.split("_")[1];
  const telcoBtn = document.getElementById(`renameTelcoBtn_${telcoId}`);

  Swal.fire({
    title: "Rename this telco?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes",
    allowOutsideClick: false,
  }).then((result) => {
    if (result.isConfirmed) {
      const telco = $(this).serialize();
      telcoBtn.disabled = true;

      $.ajax({
        type: "POST",
        url: "./function/renameTelco.php",
        data: telco,
        success: function (response) {
          sessionStorage.setItem("scrollToTelcoId", `telcoContainer`);
          switch (response) {
            case "updated":
              Swal.fire({
                icon: "success",
                iconColor: "#28a745",
                title: "Success",
                text: "Telco has been renamed",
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
              });
              break;
            case "existed":
              Swal.fire({
                icon: "error",
                title: "Telco name already exists",
                text: "Please try again",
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
                Swal.close();
              });
              break;
            case "invalid":
              Swal.fire({
                icon: "error",
                title: "Invalid renaming of telco",
                text: "Please try again",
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
    }
  });
});

// LIVELIHOOD
$(document).on("submit", 'form[id^="renameLivelihood_"]', function (e) {
  e.preventDefault();

  const formId = $(this).attr("id");
  const livelihoodId = formId.split("_")[1];
  const livelihoodBtn = document.getElementById(
    `renameLivelihoodBtn_${livelihoodId}`
  );

  Swal.fire({
    title: "Rename this livelihood?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes",
    allowOutsideClick: false,
  }).then((result) => {
    if (result.isConfirmed) {
      const livelihood = $(this).serialize();
      livelihoodBtn.disabled = true;

      $.ajax({
        type: "POST",
        url: "./function/renameLivelihood.php",
        data: livelihood,
        success: function (response) {
          sessionStorage.setItem("scrollToLivelihoodId", `livelihoodContainer`);
          switch (response) {
            case "updated":
              Swal.fire({
                icon: "success",
                iconColor: "#28a745",
                title: "Success",
                text: "Livelihood has been renamed",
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
              });
              break;
            case "existed":
              Swal.fire({
                icon: "error",
                title: "Livelihood name already exists",
                text: "Please try again",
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
                Swal.close();
              });
              break;
            case "invalid":
              Swal.fire({
                icon: "error",
                title: "Invalid renaming of livelihood",
                text: "Please try again",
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
              });
              break;
            default:
              Swal.fire({
                icon: "error",
                // title: "Something went wrong.",
                title: response,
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
    }
  });
});

// COMPETITOR
$(document).on("submit", 'form[id^="renameCompetitor_"]', function (e) {
  e.preventDefault();

  const formId = $(this).attr("id");
  const competitorId = formId.split("_")[1];
  const competitorBtn = document.getElementById(
    `renameCompetitorBtn_${competitorId}`
  );

  Swal.fire({
    title: "Rename this competitor?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes",
    allowOutsideClick: false,
  }).then((result) => {
    if (result.isConfirmed) {
      const competitor = $(this).serialize();
      competitorBtn.disabled = true;

      $.ajax({
        type: "POST",
        url: "./function/renameCompetitor.php",
        data: competitor,
        success: function (response) {
          console.log(response);
          sessionStorage.setItem("scrollToCompetitorId", `competitorContainer`);
          switch (response) {
            case "updated":
              Swal.fire({
                icon: "success",
                iconColor: "#28a745",
                title: "Success",
                text: "Competitor has been renamed",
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
              });
              break;
            case "existed":
              Swal.fire({
                icon: "error",
                title: "Competitor name already exists",
                text: "Please try again",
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
                Swal.close();
              });
              break;
            case "invalid":
              Swal.fire({
                icon: "error",
                title: "Invalid renaming of competitor",
                text: "Please try again",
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
    }
  });
});

$(document).ready(function () {
  const bankIdToScroll = sessionStorage.getItem("scrollToBankId");
  const telcoIdToScroll = sessionStorage.getItem("scrollToTelcoId");
  const livelihoodIdToScroll = sessionStorage.getItem("scrollToLivelihoodId");
  const competitorIdToScroll = sessionStorage.getItem("scrollToCompetitorId");

  if (telcoIdToScroll) {
    const element = document.getElementById(telcoIdToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }

    // Clear the session storage once the scroll is done
    sessionStorage.removeItem("scrollToTelcoId");
  }

  if (bankIdToScroll) {
    const element = document.getElementById(bankIdToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }

    // Clear the session storage once the scroll is done
    sessionStorage.removeItem("scrollToBankId");
  }

  if (livelihoodIdToScroll) {
    const element = document.getElementById(livelihoodIdToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }

    sessionStorage.removeItem("scrollToLivelihoodId");
  }

  if (competitorIdToScroll) {
    const element = document.getElementById(competitorIdToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }

    sessionStorage.removeItem("scrollToCompetitorId");
  }
});
