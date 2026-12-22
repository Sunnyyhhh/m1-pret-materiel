const html = document.documentElement;
const bouton = document.getElementById("btn-theme");

bouton.addEventListener("click", () => {
  const estSombre = html.getAttribute("data-bs-theme") === "dark";
  html.setAttribute("data-bs-theme", estSombre ? "light" : "dark");
  bouton.textContent = estSombre ? "Thème sombre" : "Thème clair";
});
