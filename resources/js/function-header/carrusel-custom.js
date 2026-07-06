document.addEventListener('DOMContentLoaded', () => {
  // Seleccionamos todos los carruseles
  const carruseles = document.querySelectorAll('.carrusel');

  carruseles.forEach(carrusel => {
    const inner = carrusel.querySelector('.carrusel-promo-inner') || carrusel.querySelector('.carrusel-nosotros-inner');
    const items = carrusel.querySelectorAll('.carrusel-itemPromo, .carrusel-itemNosotros');
    const btnNext = carrusel.querySelector('.next');
    const btnPrev = carrusel.querySelector('.prev');

    let currentIndex = 0;
    const totalSlides = items.length;
    let autoSlideInterval;

    function showSlide(index) {
      inner.style.transform = `translateX(-${index * 100}%)`;
    }

    function nextSlide() {
      currentIndex = (currentIndex + 1) % totalSlides;
      showSlide(currentIndex);
    }

    function prevSlide() {
      currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
      showSlide(currentIndex);
    }

    function startAutoSlide() {
      autoSlideInterval = setInterval(nextSlide, 5000);
    }

    function resetAutoSlide() {
      clearInterval(autoSlideInterval);
      startAutoSlide();
    }

    // Eventos
    if (btnNext && btnPrev) {
      btnNext.addEventListener('click', () => {
        nextSlide();
        resetAutoSlide();
      });

      btnPrev.addEventListener('click', () => {
        prevSlide();
        resetAutoSlide();
      });
    }

    startAutoSlide();
  });
});