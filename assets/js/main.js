document.addEventListener("DOMContentLoaded", () => {
  if (window.AOS) {
    AOS.init({ duration: 900, once: true });
  }

  const slides = Array.from(document.querySelectorAll(".hero-slide"));
  const heroDotsWrap = document.querySelector(".hero-dots");
  const heroPrev = document.querySelector(".hero-control--prev");
  const heroNext = document.querySelector(".hero-control--next");
  let active = 0;
  let heroTimer;
  if (slides.length > 1) {
    const updateHero = (nextIndex) => {
      slides[active].classList.remove("active");
      active = (nextIndex + slides.length) % slides.length;
      slides[active].classList.add("active");
      if (heroDotsWrap) {
        const dots = heroDotsWrap.querySelectorAll("button");
        dots.forEach((dot, index) => {
          dot.classList.toggle("active", index === active);
        });
      }
    };
    const startHeroAutoplay = () => {
      clearInterval(heroTimer);
      heroTimer = setInterval(() => updateHero(active + 1), 5000);
    };
    if (heroDotsWrap) {
      slides.forEach((_, index) => {
        const dot = document.createElement("button");
        dot.type = "button";
        dot.setAttribute("aria-label", `Go to slide ${index + 1}`);
        dot.classList.toggle("active", index === 0);
        dot.addEventListener("click", () => {
          updateHero(index);
          startHeroAutoplay();
        });
        heroDotsWrap.appendChild(dot);
      });
    }
    if (heroPrev) {
      heroPrev.addEventListener("click", () => {
        updateHero(active - 1);
        startHeroAutoplay();
      });
    }
    if (heroNext) {
      heroNext.addEventListener("click", () => {
        updateHero(active + 1);
        startHeroAutoplay();
      });
    }
    startHeroAutoplay();
  }

  const testimonialSlider = document.getElementById("testimonialSlider");
  if (testimonialSlider) {
    const track = testimonialSlider.querySelector(".testimonial-track");
    const cards = track ? Array.from(track.children) : [];
    let index = 0;
    const getVisibleCards = () => {
      if (window.innerWidth <= 640) return 1;
      if (window.innerWidth <= 991) return 2;
      return 3;
    };
    const slideTestimonials = () => {
      if (!track || cards.length <= 1) return;
      const visible = getVisibleCards();
      const maxIndex = Math.max(cards.length - visible, 0);
      index = index >= maxIndex ? 0 : index + 1;
      const firstCard = cards[0];
      const gap = 16;
      const move = index * (firstCard.getBoundingClientRect().width + gap);
      track.style.transform = `translateX(-${move}px)`;
    };
    setInterval(slideTestimonials, 2800);
    window.addEventListener("resize", () => {
      index = 0;
      if (track) track.style.transform = "translateX(0)";
    });
  }

  if (window.gsap) {
    gsap.to(".section-bg--left", {
      y: -35,
      x: 25,
      duration: 6,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut",
    });
    gsap.to(".section-bg--right", {
      y: 30,
      x: -20,
      duration: 7,
      repeat: -1,
      yoyo: true,
      ease: "sine.inOut",
    });
  }

  const menuToggle = document.getElementById("menuToggle");
  const navLinks = document.getElementById("navLinks");
  if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", () => {
      navLinks.classList.toggle("open");
    });
  }

  const lightbox = document.getElementById("galleryLightbox");
  const galleryItems = document.querySelectorAll("[data-gallery-item]");
  if (lightbox && galleryItems.length) {
    const lightboxImg = lightbox.querySelector(".lightbox__image");
    const closeBtn = lightbox.querySelector(".lightbox__close");
    const prevBtn = lightbox.querySelector(".lightbox__nav--prev");
    const nextBtn = lightbox.querySelector(".lightbox__nav--next");
    const images = Array.from(galleryItems).map((item) => item.querySelector("img"));
    let activeIndex = 0;

    const openLightbox = (index) => {
      activeIndex = index;
      lightboxImg.src = images[activeIndex].src;
      lightbox.classList.add("is-open");
      lightbox.setAttribute("aria-hidden", "false");
      document.body.style.overflow = "hidden";
    };

    const closeLightbox = () => {
      lightbox.classList.remove("is-open");
      lightbox.setAttribute("aria-hidden", "true");
      document.body.style.overflow = "";
    };

    const showPrev = () => {
      activeIndex = activeIndex === 0 ? images.length - 1 : activeIndex - 1;
      lightboxImg.src = images[activeIndex].src;
    };

    const showNext = () => {
      activeIndex = activeIndex === images.length - 1 ? 0 : activeIndex + 1;
      lightboxImg.src = images[activeIndex].src;
    };

    galleryItems.forEach((item, index) => {
      item.addEventListener("click", () => openLightbox(index));
    });

    closeBtn.addEventListener("click", closeLightbox);
    prevBtn.addEventListener("click", showPrev);
    nextBtn.addEventListener("click", showNext);
    lightbox.addEventListener("click", (e) => {
      if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener("keydown", (e) => {
      if (!lightbox.classList.contains("is-open")) return;
      if (e.key === "Escape") closeLightbox();
      if (e.key === "ArrowLeft") showPrev();
      if (e.key === "ArrowRight") showNext();
    });
  }
});
