import "swiper/css";
import "swiper/css/pagination";
import "swiper/css/scrollbar";
import "swiper/css/effect-fade";
import "swiper/css/free-mode";

import {initBurgers} from "@/components";
import {initWelcome} from "@/pages";


document.addEventListener('DOMContentLoaded', function () {
  document.body.classList.remove("no-js");

  // components
  initBurgers();

  // pages
  initWelcome();
});

