document.addEventListener("DOMContentLoaded", () => {
  const filterFunding = document.getElementById("filter-funding");
  const filterCategory = document.getElementById("filter-category");
  filterFunding.querySelectorAll("button").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (btn.classList.contains("pointer-events-none")) return;
      filterFunding
        .querySelectorAll("button")
        .forEach((b) =>
          b.classList.remove("bg-primary", "text-white", "pointer-events-none")
        );
      btn.classList.remove("bg-white");
      btn.classList.add("bg-primary", "text-white", "pointer-events-none");

      const val = btn.getAttribute("data-val");
      document.querySelectorAll("[data-funding]").forEach((card) => {
        if (val === "all" || card.getAttribute("data-funding") === val) {
          card.classList.remove("hidden");
        } else {
          card.classList.add("hidden");
        }
      });
    });
  });
  filterCategory.querySelectorAll("button").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (btn.classList.contains("pointer-events-none")) return;
      filterCategory
        .querySelectorAll("button")
        .forEach((b) =>
          b.classList.remove("bg-primary", "text-white", "pointer-events-none")
        );
      btn.classList.remove("bg-white");
      btn.classList.add("bg-primary", "text-white", "pointer-events-none");
      const val = btn.getAttribute("data-val");
      document.querySelectorAll("[data-category]").forEach((card) => {
        if (val === "all" || card.getAttribute("data-category") === val) {
          card.classList.remove("hidden");
        } else {
          card.classList.add("hidden");
        }
      });
    });
  });
});
