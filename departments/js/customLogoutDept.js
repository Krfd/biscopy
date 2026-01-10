let logoutTimer;
let logoutCountdownInterval;
let INACTIVITY_LIMIT = 15 * 60 * 1000;
let timeLeft = INACTIVITY_LIMIT;

async function fetchLogoutDuration() {
  try {
    const res = await fetch(`${BASE_URL}/api/logoutDuration.php`);
    const data = await res.json();
    const duration = data.logoutDuration ?? 15;
    INACTIVITY_LIMIT = duration * 60 * 1000;
    timeLeft = INACTIVITY_LIMIT;
    // console.log("SET INACTIVE LIMIT", INACTIVITY_LIMIT);
    resetLogoutTimer();
  } catch (err) {
    console.error("Failed to fetch logout duration:", err);
    resetLogoutTimer();
  }
}

function resetLogoutTimer() {
  clearTimeout(logoutTimer);
  clearInterval(logoutCountdownInterval);

  timeLeft = INACTIVITY_LIMIT;

  logoutCountdownInterval = setInterval(() => {
    timeLeft -= 1000;
    // const minutes = Math.floor(timeLeft / 60000);
    // const seconds = Math.floor((timeLeft % 60) / 1000);
    // console.log(`Time left before logout: ${minutes}m ${seconds}s`);

    if (timeLeft <= 0) {
      clearInterval(logoutCountdownInterval);
    }
  }, 1000);

  logoutTimer = setTimeout(autoLogout, INACTIVITY_LIMIT);
}

function autoLogout() {
  // const now = new Date();
  // const philippinesTime = new Date(
  //   now.toLocaleString("en-US", { timeZone: "Asia/Manila" })
  // );

  // console.log(
  //   "Auto logout triggered at:",
  //   philippinesTime.toLocaleString("en-US", { timeZone: "Asia/Manila" })
  // );

  window.location.href = `${BASE_URL}/departments/functions/config.php?logout=true`;
}

["click", "mousemove", "keydown", "scroll", "touchstart"].forEach((event) => {
  document.addEventListener(event, resetLogoutTimer);
});

fetchLogoutDuration();
