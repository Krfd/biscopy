// REMOVE COMPANY
$(".remove-company").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/removeCompany.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToCompany", `companyContainer`);
      if (response == "removed") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Company has been removed",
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
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
          allowOutsideClick: false,
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// REMOVE BANK
$(".remove-bank").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/removeBank.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToBank", `bankContainer`);
      if (response == "removed") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Bank has been removed",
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
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
          allowOutsideClick: false,
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// REMOVE TELCO
$(".remove-telco").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/removeTelco.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToTelco", `telcoContainer`);
      if (response == "removed") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Telco has been removed",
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
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
          allowOutsideClick: false,
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// REMOVE TARGET DATE
$(".remove-target").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/removeTargetDate.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToDate", `dateContainer`);
      if (response == "removed") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Target date has been removed",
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
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
          allowOutsideClick: false,
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// REMOVE LOT AND AREA
$(".remove-area").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/removeArea.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToArea", `areaContainer`);
      if (response == "removed") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Target area has been removed",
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
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
          allowOutsideClick: false,
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// REMOVE LIVELIHOOD
$(".remove-livelihood").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/removeLivelihood.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToLivelihood", `livelihoodContainer`);
      if (response == "removed") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Livelihood has been removed",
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
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
          allowOutsideClick: false,
        }).then(() => {
          location.reload();
        });
      }
    },
  });
});

// REMOVE COMPETITOR
$(".remove-competitor").click(function (e) {
  e.preventDefault();

  var id = $(this).attr("data-id");

  $.ajax({
    type: "GET",
    url: "function/removeCompetitor.php",
    data: {
      id: id,
    },
    success: function (response) {
      sessionStorage.setItem("scrollToCompetitor", `competitorContainer`);
      if (response == "removed") {
        Swal.fire({
          icon: "success",
          iconColor: "#28a745",
          title: "Competitor has been removed",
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
          location.reload();
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Something went wrong!",
          text: "Please try again",
          iconColor: "#dc3545",
          allowOutsideClick: false,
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
  const areaToScroll = sessionStorage.getItem("scrollToArea");
  const dateToScroll = sessionStorage.getItem("scrollToDate");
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
