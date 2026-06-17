document.addEventListener("DOMContentLoaded", () => {
  const header = document.querySelector(".site-header");
  const toggle = document.querySelector(".menu-toggle");

  if (toggle) {
    toggle.addEventListener("click", () => {
      header.classList.toggle("active");
    });
  }

  if (header) {
    const handleScroll = () => {
      if (window.scrollY > 50) {
        header.classList.add("scrolled");
      } else {
        header.classList.remove("scrolled");
      }
    };

    // Verifica ao carregar a página
    handleScroll();

    // Verifica durante o scroll
    window.addEventListener("scroll", handleScroll);
  }
});
