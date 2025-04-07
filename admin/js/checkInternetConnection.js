// Function to check if the internet is available by pinging the server
function checkConnection() {
    var xhr = new XMLHttpRequest();
    xhr.open('GET', './../api/transferBranch.php', true); // Adjust this URL to a file on your server that always returns a response
    xhr.timeout = 5000; // 5-second timeout for the request

    xhr.onload = function() {
      if (xhr.status === 200) {
        // document.getElementById('status').textContent = 'You are online.';
      }
    };

    xhr.onerror = function() {
      // document.getElementById('status').textContent = 'You are offline. Logging out...';

      // Trigger logout if offline (you can replace the URL with your actual logout endpoint)
      window.location.href = 'super_config.php?logout=true'; // This redirects the user to the logout page
    };

    xhr.ontimeout = function() {
      // Timeout case when the server does not respond
      // document.getElementById('status').textContent = 'You are offline. Logging out...';
      window.location.href = 'super_config.php?logout=true'; // Logout the user
    };

    xhr.send();
  }

  // Check connection initially
  checkConnection();

  // Check every 5 seconds (you can adjust the interval as necessary)
  setInterval(checkConnection, 5000);