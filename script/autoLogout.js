function scheduleAutoLogout() {
  const now = new Date();

  const philippinesTime = new Date(
    now.toLocaleString("en-US", {
      timeZone: "Asia/Manila",
    })
  );

  const endOfDay = new Date(philippinesTime);
  endOfDay.setHours(23, 59, 0, 0);
  let timeRemaining = endOfDay.getTime() - philippinesTime.getTime();

  if (timeRemaining < 0) {
    endOfDay.setDate(endOfDay.getDate() + 1);
    timeRemaining = endOfDay.getTime() - philippinesTime.getTime();
  }

  setTimeout(function () {
    fetch("./config.php?logout=true", {
      method: "POST",
      credentials: "same-origin",
    })
      .then((response) => {
        if (response.ok) {
          window.location.href = "index.php";
        }
      })
      .catch((error) => {
        console.error("Logout failed:", error);
      });
  }, timeRemaining);
}

scheduleAutoLogout();
