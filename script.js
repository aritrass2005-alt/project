const progressBars = document.querySelectorAll(".metric-fill");

progressBars.forEach((bar) => {
  const value = bar.dataset.progress || 0;
  bar.style.width = `${value}%`;
});

const navLinks = document.querySelectorAll(".nav a");

window.addEventListener("scroll", () => {
  const fromTop = window.scrollY + 120;

  navLinks.forEach((link) => {
    const section = document.querySelector(link.hash);
    if (!section) {
      return;
    }
    if (section.offsetTop <= fromTop && section.offsetTop + section.offsetHeight > fromTop) {
      link.classList.add("active");
    } else {
      link.classList.remove("active");
    }
  });
});
