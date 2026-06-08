document.addEventListener("DOMContentLoaded", () => {
  const header = document.querySelector(".site-header");
  const toggle = document.querySelector(".menu-toggle");

  toggle.addEventListener("click", () => {
    header.classList.toggle("active");
  });
});
