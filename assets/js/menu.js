document.addEventListener("DOMContentLoaded", () => {
  const header = document.querySelector(".site-header");
  const toggle = document.querySelector(".menu-toggle");

  if (!header) return;

  header.classList.remove("active");

  if (toggle) {
    toggle.addEventListener("click", () => {
      header.classList.toggle("active");
    });
  }

  const handleScroll = () => {
    header.classList.toggle("scrolled", window.scrollY > 50);
  };

  handleScroll();

  window.addEventListener("scroll", handleScroll);
});
