// ADD COMPANY
$(document).ready(function () {
  $("#addCompany").submit(function (e) {
    e.preventDefault();
    var company = $(this).serialize();

    $.ajax({
      type: "POST",
      url: "./function/addCompany.php",
      data: company,
      success: function (res) {
        sessionStorage.setItem("scrollToCompany", `companyContainer`);
        switch (res) {
          case "added":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Success!",
              text: "Company has been added",
              confirmButtonColor: "#67CC65",
              confirmButtonText: "Continue",
              allowOutsideClick: false,
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false,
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
          case "exists":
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
          default:
            Swal.fire({
              icon: "error",
              title: res,
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            })
        }
      },
    });
  });
});

// ADD BANK
$(document).ready(function () {
  $("#addBank").submit(function (e) {
    e.preventDefault();
    var bank = $(this).serialize();

    const bankBtn = document.getElementById("addBankBtn");
    bankBtn.disabled = true;

    $.ajax({
      type: "POST",
      url: "./function/addBank.php",
      data: bank,
      success: function (res) {
        sessionStorage.setItem("scrollToBank", `bankContainer`);
        switch (res) {
          case "added":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Success!",
              text: "Bank has been added",
              confirmButtonColor: "#67CC65",
              confirmButtonText: "Continue",
              allowOutsideClick: false,
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false,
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
          case "exists":
            Swal.fire({
              icon: "error",
              title: "Bank already exists",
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
          default:
            Swal.fire({
              icon: "error",
              title: res,
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            }).then(() => {
              location.reload();
            });
        }
      },
    });
  });
});

// ADD TELCO
$(document).ready(function () {
  $("#addTelco").submit(function (e) {
    e.preventDefault();
    var telco = $(this).serialize();

    const telcoBtn = document.getElementById("addTelcoBtn");
    telcoBtn.disabled = true;

    $.ajax({
      type: "POST",
      url: "./function/addTelco.php",
      data: telco,
      success: function (res) {
        sessionStorage.setItem("scrollToTelco", `telcoContainer`);
        switch (res) {
          case "added":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Success!",
              text: "Telco has been added",
              confirmButtonColor: "#67CC65",
              confirmButtonText: "Continue",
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
          case "exists":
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
          default:
            Swal.fire({
              icon: "error",
              title: res,
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            }).then(() => {
              location.reload();
            });
        }
      },
    });
  });
});

// ADD TARGET DATE
$(document).ready(function () {
  $("#addDate").submit(function (e) {
    e.preventDefault();
    var targetDate = $(this).serialize();

    const dateBtn = document.getElementById("addDateBtn");
    dateBtn.disabled = true;

    $.ajax({
      type: "POST",
      url: "./function/addTargetDate.php",
      data: targetDate,
      success: function (res) {
        sessionStorage.setItem("scrollToDate", `dateContainer`);
        switch (res) {
          case "added":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Success!",
              text: "Target date area has been added",
              confirmButtonColor: "#67CC65",
              confirmButtonText: "Continue",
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
          case "updated":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Target date has been updated",
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false,
              allowOutsideClick: false,
            }).then(() => {
              location.reload();
            });
            break;
          default:
            Swal.fire({
              icon: "error",
              title: res,
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            }).then(() => {
              location.reload();
            });
        }
      },
    });
  });
});

// ADD LOT AND FRONTAGE
$(document).ready(function () {
  $("#addArea").submit(function (e) {
    e.preventDefault();
    var area = $(this).serialize();

    const areaBtn = document.getElementById("addAreaBtn");
    areaBtn.disabled = true;

    $.ajax({
      type: "POST",
      url: "./function/addArea.php",
      data: area,
      success: function (res) {
        sessionStorage.setItem("scrollToArea", `areaContainer`);
        switch (res) {
          case "added":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Success!",
              text: "Target area has been added",
              confirmButtonColor: "#67CC65",
              confirmButtonText: "Continue",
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
          case "updated":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Target area has been updated",
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: false,
              allowOutsideClick: false,
            }).then(() => {
              location.reload();
            });
            break;
          default:
            Swal.fire({
              icon: "error",
              title: res,
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            }).then(() => {
              location.reload();
            });
        }
      },
    });
  });
});

// ADD REGION
$(document).ready(function () {
  $("#addRegion").submit(function (e) {
    e.preventDefault();
    var region = $(this).serialize();

    const regionBtn = document.getElementById("addRegionBtn");
    regionBtn.disabled = true;

    $.ajax({
      type: "POST",
      url: "./function/addRegion.php",
      data: region,
      success: function (res) {
        sessionStorage.setItem("scrollToRegion", `regionContainer`);
        switch (res) {
          case "added":
            Swal.fire({
              icon: "success",
              iconColor: "#28a745",
              title: "Success!",
              text: "Region has been added",
              confirmButtonColor: "#67CC65",
              confirmButtonText: "Continue",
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
          case "exists":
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
          default:
            Swal.fire({
              icon: "error",
              title: res,
              confirmButtonText: "Try again",
              confirmButtonColor: "#d33",
              allowOutsideClick: false,
            }).then(() => {
              location.reload();
            });
        }
      },
    });
  });
});

// SCROLL INTO VIEW
$(document).ready(function () {
  const areaToScroll = sessionStorage.getItem("scrollToArea");
  const dateToScroll = sessionStorage.getItem("scrollToDate");
  const telcoToScroll = sessionStorage.getItem("scrollToTelco");
  const bankToScroll = sessionStorage.getItem("scrollToBank");
  const regionToScroll = sessionStorage.getItem("scrollToRegion");
  const companyToScoll = sessionStorage.getItem("scrollToCompany")

  if (areaToScroll) {
    const element = document.getElementById(areaToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }
    sessionStorage.removeItem("scrollToArea");
  }

  if (dateToScroll) {
    const element = document.getElementById(dateToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }
    sessionStorage.removeItem("scrollToDate");
  }

  if (telcoToScroll) {
    const element = document.getElementById(telcoToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }
    sessionStorage.removeItem("scrollToTelco");
  }

  if (bankToScroll) {
    const element = document.getElementById(bankToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }
    sessionStorage.removeItem("scrollToBank");
  }

  if (regionToScroll) {
    const element = document.getElementById(regionToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }
    sessionStorage.removeItem("scrollToRegion");
  }

  if(companyToScoll) {
    const element = document.getElementById(companyToScoll);
    if(element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center"
      })
    }
    sessionStorage.removeItem("scrollToCompany")
  }
});
