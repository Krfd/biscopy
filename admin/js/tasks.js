// DURATION
const duration = document.getElementById("duration");

duration.addEventListener("input", (e) => {
  let value = e.target.value;
  value = value.replace(/\D/g, "");
  value = value.replace(/^0+/, "");
  if (value.length > 3) {
    value = value.slice(0, 3);
  }

  e.target.value = value;
});

duration.addEventListener("blur", (e) => {
  let value = e.target.value;

  if (value === "" || parseInt(value) < 3) {
    e.target.value = "3";
  }
});
