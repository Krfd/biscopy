function scheduleAutoLogout() {
    // Get the current time in UTC
    const now = new Date();

    // Convert to the Philippines timezone (UTC+8) by creating a Date object with timezone adjustment
    const philippinesTime = new Date(now.toLocaleString('en-US', {
      timeZone: 'Asia/Manila'
    }));

    // Set the target logout time to 11:59 PM Philippines time
    const endOfDay = new Date(philippinesTime);
    endOfDay.setHours(23, 59, 0, 0); // Set to 11:59 PM in the Philippines timezone
    // Calculate the time remaining from now until 11:59 PM in the Philippines timezone
    let timeRemaining = endOfDay.getTime() - philippinesTime.getTime();

    // If timeRemaining is negative, it means it's already past 11:59 PM for today, 
    // so we should schedule it for the next day instead of today.
    if (timeRemaining < 0) {
      // Add one more day to the endOfDay
      endOfDay.setDate(endOfDay.getDate() + 1);
      // Recalculate time remaining for the next day
      timeRemaining = endOfDay.getTime() - philippinesTime.getTime();
    }

    // console.log("Current Philippines time: ", philippinesTime);
    // console.log("Target logout time: ", endOfDay);
    // console.log("Time remaining until logout: ", timeRemaining);

    // Set a timeout to call the logout function just before 11:59 PM Philippines time
    setTimeout(function() {
      // Send an AJAX request to PHP to log out the user
      fetch('./super_config.php?logout=true', {
          method: 'POST',
          credentials: 'same-origin' // Ensure cookies (sessions) are sent
        })
        .then(response => {
          if (response.ok) {
            // Redirect user to login page or home page
            window.location.href = 'index.php'; // Redirect to login page (or homepage)
          }
        })
        .catch(error => {
          console.error('Logout failed:', error);
        });
    }, timeRemaining);
  }

  // Run the function as soon as the page loads
  scheduleAutoLogout();