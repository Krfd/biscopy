let previousDate = null;

async function checkDateChange() {
  try {
    const response = await fetch("fetchServerDate.php");
    if (!response.ok) throw new Error("Server error: " + response.status);
    const data = await response.json();

    const currentDate = data.date;

    if (previousDate === null) {
      previousDate = currentDate;
      document.getElementById("display").textContent =
        "Current Date: " + currentDate;
    } else if (previousDate !== currentDate) {
      // Action only when the calendar date changes

      // UPDATE ALL THE DELAYED TASKS

      console.log("Date changed from", previousDate, "to", currentDate);

      fetch("updateDelayedTasks.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({ trigger: true }), // optional payload
      })
        .then((res) => res.json())
        .then((data) => {
          console.log("Update result:", data.message);
        })
        .catch((error) => {
          console.error("Error updating tasks:", error);
        });

      document.body.style.backgroundColor = "#ffcccc";
      document.getElementById("display").textContent =
        "New Date Detected: " + currentDate;
      previousDate = currentDate;
    }
  } catch (error) {
    console.error("Error fetching date:", error);
  }
}

// Run every second
setInterval(checkDateChange, 1000);
