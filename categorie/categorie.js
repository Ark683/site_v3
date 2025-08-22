// Menu responsive
const navToggle = document.getElementById("nav-toggle");
const mainNav = document.getElementById("main-nav");

navToggle.addEventListener("click", () => {
  const expanded = navToggle.getAttribute("aria-expanded") === "true" || false;
  navToggle.setAttribute("aria-expanded", !expanded);
  mainNav.setAttribute("aria-hidden", expanded);
});

// Année dynamique
document.getElementById("year").textContent = new Date().getFullYear();
