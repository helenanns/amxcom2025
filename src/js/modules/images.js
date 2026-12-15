const loadImages = () => {
  const images = document.querySelectorAll(".image-wrapper img");

  const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;

      const img = entry.target;

      if (img.dataset.src) {
        img.src = img.dataset.src;
      }

      if (img.complete) {
        showImage(img);
      } else {
        img.addEventListener("load", () => showImage(img), { once: true });
        img.addEventListener("error", () => hideLoader(img), { once: true });
      }

      observer.unobserve(img);
    });
  }, {
    rootMargin: "200px 0px",
    threshold: 0.1
  });

  images.forEach(img => imageObserver.observe(img));

  function showImage(img) {
    img.classList.add("is-loaded");
    const loader = img.previousElementSibling;
    if (loader) loader.style.display = "none";
  }

  function hideLoader(img) {
    const loader = img.previousElementSibling;
    if (loader) loader.style.display = "none";
  }
};

export { loadImages };
