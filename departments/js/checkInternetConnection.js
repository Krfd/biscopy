function checkConnection() {
  var xhr = new XMLHttpRequest();
  xhr.open("GET", "./../api/transferBranch.php", true);
  xhr.timeout = 5000;

  xhr.onload = function () {
    if (xhr.status === 200) {
    }
  };

  xhr.onerror = function () {
    window.location.href = "./functions/config.php?logout=true";
  };

  xhr.ontimeout = function () {
    window.location.href = "./functions/config.php?logout=true";
  };

  xhr.send();
}

checkConnection();

setInterval(checkConnection, 5000);
