import "swiper/css";
import "swiper/css/pagination";
import "swiper/css/effect-fade";
import "swiper/css/free-mode";

document.addEventListener('DOMContentLoaded', function () {
  document.body.classList.remove("no-js");

  const burger = document.querySelector<HTMLButtonElement>(".header-burger");
  burger.addEventListener("click", function () {
    burger.classList.toggle("active");
  })

  const catalog = document.querySelector<HTMLButtonElement>(".header-catalog-button");
  catalog.addEventListener("click", function () {
    catalog.classList.toggle("active");
  })
});

