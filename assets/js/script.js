document.addEventListener("DOMContentLoaded", function() {
  const toggles = document.querySelectorAll(".toggle-password");
  toggles.forEach(toggle => {
    toggle.addEventListener("click", () => {
      const input = document.querySelector(toggle.dataset.toggle);
      input.type = input.type === "password" ? "text" : "password";
    });
  });
});
