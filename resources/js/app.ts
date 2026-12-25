import "swiper/css";
import "swiper/css/pagination";
import "swiper/css/scrollbar";
import "swiper/css/effect-fade";
import "swiper/css/free-mode";

import {initBurgers} from "@/components";
import {initCatalog, initWelcome} from "@/pages";


document.addEventListener('DOMContentLoaded', function () {
  document.body.classList.remove("no-js");

  // components
  initBurgers();

  // pages
  initWelcome();
  initCatalog();

  // HEADER
  const header = document.querySelector<HTMLElement>(".page-header");

  function checkScroll() {
    if (window.scrollY >= 10)
      header.classList.add("scrolled");
    else
      header.classList.remove("scrolled");
  }

  window.addEventListener("scroll", checkScroll);
  checkScroll();
});