import Swiper from "swiper";
import {FreeMode, Mousewheel} from "swiper/modules";

export default function initAbout() {
  initCatsSlider();
}

function initCatsSlider() {
  const catsSlider = document.querySelector<HTMLElement>('.cats-inslider');
  if (!catsSlider)
    return;

  new Swiper(catsSlider, {
    modules: [FreeMode, Mousewheel],
    freeMode: true,
    mousewheel: {
      enabled: true,
    },
    slidesPerView: 'auto',
    spaceBetween: 8,
  });


}
