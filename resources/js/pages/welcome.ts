import Swiper from "swiper";
import {FreeMode, Mousewheel, Scrollbar} from "swiper/modules";

export default function initWelcome() {
  initCatSlider();
}

function initCatSlider() {
  document.querySelectorAll<HTMLDivElement>(".cat-sliders").forEach(function (wrapper) {
    const tabsElem = wrapper.querySelector<HTMLDivElement>(".cat-sliders__tabs");

    new Swiper(tabsElem, {
      modules: [FreeMode, Mousewheel],
      freeMode: true,
      mousewheel: {
        enabled: true,
      },
      slidesPerView: 'auto',
      spaceBetween: 10,
    });

    const catWrappers = wrapper.querySelectorAll<HTMLDivElement>(".cat-wrapper");
    const catTriggers = tabsElem.querySelectorAll<HTMLButtonElement>('.cat-trigger');

    catTriggers.forEach(trigger => {
      trigger.addEventListener('click', () => {
        catWrappers.forEach(slider => slider.style.display = slider.dataset.id == trigger.dataset.cat ? null : 'none');
        catTriggers.forEach(t => t.classList.remove('active'));
        trigger.classList.add('active');
      });
    });

    catWrappers.forEach(catWrapper => {
      const scrollbar = catWrapper.querySelector<HTMLDivElement>('.cat-scrollbar');
      const catSlider = catWrapper.querySelector<HTMLDivElement>('.cat-slider');
      new Swiper(catSlider, {
        modules: [Scrollbar],
        scrollbar: {
          el: scrollbar,
          draggable: true
        },
        spaceBetween: 4,
        slidesPerView: 1.2,
        centeredSlides: true,
        centeredSlidesBounds: true,
        breakpoints: {
          600: {
            slidesPerView: 2.1
          },
          1200: {
            slidesPerView: 3.4
          }
        },
        on: {
          init: (s) => setTimeout(() => s.slideTo(0), 100)
        }
      });
    });
  });
}