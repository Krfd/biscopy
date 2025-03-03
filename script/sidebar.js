const body = document.querySelector("body"),
  sidebar = body.querySelector("nav"),
  toggle = body.querySelector(".toggle"),
  menuToggler = body.querySelector(".menu-toggler");
// modeText = body.querySelector(".mode-text");

toggle.addEventListener("click", () => {
  sidebar.classList.toggle("close");
});

menuToggler.addEventListener("click", () => {
  sidebar.classList.toggle("close");
});
