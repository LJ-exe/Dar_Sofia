
  const section = document.getElementById("sliderSection");
  const slides = section.querySelectorAll(".slide");
  const nextBtn = section.querySelector(".arrow.right");
  const prevBtn = section.querySelector(".arrow.left");

  let index = 0;
  let interval = null;
  const duration = 3000; // 3 secondes

  function showSlide(i) {
    slides.forEach(slide => slide.classList.remove("active"));
    slides[i].classList.add("active");
  }

  function nextSlide() {
    index = (index + 1) % slides.length;
    showSlide(index);
  }

  function prevSlide() {
    index = (index - 1 + slides.length) % slides.length;
    showSlide(index);
  }

  function startSlider() {
    if (!interval) {
      interval = setInterval(nextSlide, duration);
    }
  }

  function stopSlider() {
    clearInterval(interval);
    interval = null;
  }

  // Flèches
  nextBtn.addEventListener("click", () => {
    nextSlide();
    stopSlider();
    startSlider();
  });

  prevBtn.addEventListener("click", () => {
    prevSlide();
    stopSlider();
    startSlider();
  });

  // OBSERVER : démarre / arrête selon visibilité
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          startSlider(); // visible → ON
        } else {
          stopSlider();  // hors écran → OFF
        }
      });
    },
    {
      threshold: 0.4 // au moins 40% visible
    }
  );

  observer.observe(section);


  