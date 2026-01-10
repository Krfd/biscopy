// RESTORE COMPANY
$(".restore-company").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/restoreCompany.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToCompany", `companyContainer`);
      if (response == "restored") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Company has been restored",
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: {
            popup: "small-alert",
            title: "small-title",
            content: "small-content",
          },
        }).then(() => {
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// RESTORE BANK
$(".restore-bank").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/restoreBank.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToBank", `bankContainer`);
      if (response == "restored") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Bank has been restored",
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: {
            popup: "small-alert",
            title: "small-title",
            content: "small-content",
          },
        }).then(() => {
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// RESTORE TELCO
$(".restore-telco").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/restoreTelco.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToBank", `bankContainer`);
      if (response == "restored") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Telco has been restored",
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: {
            popup: "small-alert",
            title: "small-title",
            content: "small-content",
          },
        }).then(() => {
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// RESTORE TARGET DATE
$(".restore-target").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/restoreTargetDate.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToDate", `dateContainer`);
      if (response == "restored") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Target date has been restored",
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: {
            popup: "small-alert",
            title: "small-title",
            content: "small-content",
          },
        }).then(() => {
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// RESTORE LOT AND AREA
$(".restore-area").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/restoreArea.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToArea", `areaContainer`);
      if (response == "restored") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Target area has been restored",
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: {
            popup: "small-alert",
            title: "small-title",
            content: "small-content",
          },
        }).then(() => {
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// RESTORE LIVELIHOOD
$(".restore-livelihood").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/restoreLivelihood.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToLivelihood", `livelihoodContainer`);
      if (response == "restored") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Livelihood has been restored",
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: {
            popup: "small-alert",
            title: "small-title",
            content: "small-content",
          },
        }).then(() => {
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// RESTORE COMPETITOR
$(".restore-competitor").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/restoreCompetitor.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToCompetitor", `competitorContainer`);
      if (response == "restored") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Competitor has been restored",
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: {
            popup: "small-alert",
            title: "small-title",
            content: "small-content",
          },
        }).then(() => {
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

$(document).ready(function () {
  const companyToScroll = sessionStorage.getItem("scrollToCompany");
  const bankToScroll = sessionStorage.getItem("scrollToBank");
  const telcoToScroll = sessionStorage.getItem("scrollToTelco");
  const dateToScroll = sessionStorage.getItem("scrollToDate");
  const areaToScroll = sessionStorage.getItem("scrollToArea");
  const livelihoodToScroll = sessionStorage.getItem("scrollToLivelihood");
  const competitorToScroll = sessionStorage.getItem("scrollToCompetitor");

  if (companyToScroll) {
    const element = document.getElementById(companyToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }
    sessionStorage.removeItem("scrollToCompany");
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

  if (livelihoodToScroll) {
    const element = document.getElementById(livelihoodToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }
    sessionStorage.removeItem("scrollToLivelihood");
  }

  if (competitorToScroll) {
    const element = document.getElementById(competitorToScroll);
    if (element) {
      element.scrollIntoView({
        behavior: "smooth",
        block: "center",
      });
    }
    sessionStorage.removeItem("scrollToCompetitor");
  }
});
