// Menu mobile
const navToggle = document.getElementById("nav-toggle");
const mainNav = document.getElementById("main-nav");

if(navToggle){
  navToggle.addEventListener("click", () => {
    const isExpanded = navToggle.getAttribute("aria-expanded") === "true";
    navToggle.setAttribute("aria-expanded", !isExpanded);
    mainNav.setAttribute("aria-hidden", isExpanded);
  });
}

// Année automatique
document.getElementById("year").textContent = new Date().getFullYear();
