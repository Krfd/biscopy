let logoutTimer;
let INACTIVITY_LIMIT = 15 * 60 * 1000;

async function fetchLogoutDuration() {
  try {
    const res = await fetch(`${BASE_URL}/api/logoutDuration.php`);
    const data = await res.json();
    const duration = data.logoutDuration ?? 15;
    INACTIVITY_LIMIT = duration * 60 * 1000;
    resetLogoutTimer();
  } catch (err) {
    console.error("Failed to fetch logout duration:", err);
    resetLogoutTimer();
  }
}

function resetLogoutTimer() {
  clearTimeout(logoutTimer);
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

  window.location.href = `${BASE_URL}/admin/super_config.php?logout=true`;
}

["click", "mousemove", "keydown", "scroll", "touchstart"].forEach((event) => {
  document.addEventListener(event, resetLogoutTimer);
});

fetchLogoutDuration();
