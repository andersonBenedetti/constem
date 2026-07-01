document.addEventListener("DOMContentLoaded", () => {
  const category = document.querySelector("#equipment-category");

  if (category) {
    category.addEventListener("change", () => {
      category.form.submit();
    });
  }
});
