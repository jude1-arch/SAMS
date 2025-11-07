document.addEventListener("DOMContentLoaded", () => {
  const navbar = document.getElementById("navbar");
  const homeBackdrop = document.getElementById("home-backdrop");
  const keyFeatures = document.getElementById("key-features");
  const keyFeaturesDescription = document.getElementById(
    "key-features-description"
  );
  const handleScroll = () => {
    if (homeBackdrop) homeBackdrop.style.top = `-${window.scrollY / 2.5}px`;
    if (keyFeatures && keyFeaturesDescription) {
      if (window.scrollY >= 250) {
        keyFeaturesDescription.classList.add("text-white");
      } else {
        keyFeaturesDescription.classList.remove("text-white");
      }
      if (window.scrollY >= 170) {
        keyFeatures.classList.add("text-white");
      } else {
        keyFeatures.classList.remove("text-white");
      }
    }
    if (window.scrollY > 0) {
      navbar.classList.add(
        "bg-primary/5",
        "backdrop-blur-md",
        "shadow-primary/5",
        "shadow-2xl"
      );
    } else {
      navbar.classList.remove(
        "bg-primary/5",
        "backdrop-blur-md",
        "shadow-primary/5",
        "shadow-2xl"
      );
    }
  };
  window.addEventListener("scroll", handleScroll);
  window.addEventListener("load", handleScroll);
  window.addEventListener("pageshow", handleScroll);
});
