import Swiper from "swiper";
import {FreeMode, Mousewheel} from "swiper/modules";
import {lockBody, unlockBody} from "@/helpers/popups";

export default function initAbout() {
  initCatsSlider();
  initRanges();
  initSlides();
  initHidden();
  initFilters();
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

function initRanges(): void {
  document.querySelectorAll<HTMLDivElement>('.cf-range').forEach((root) => {
    const min = Number(root.dataset.min);
    const max = Number(root.dataset.max);
    const step = Number(root.dataset.step) || 1;

    const fieldFrom = root.querySelector<HTMLInputElement>('.cf-range__field--from');
    const fieldTo = root.querySelector<HTMLInputElement>('.cf-range__field--to');
    const thumbFrom = root.querySelector<HTMLInputElement>('.cf-range__thumb--from');
    const thumbTo = root.querySelector<HTMLInputElement>('.cf-range__thumb--to');
    const track = root.querySelector<HTMLDivElement>('.cf-range__track');

    [thumbFrom, thumbTo].forEach((thumb) => {
      thumb.min = min + '';
      thumb.max = max + '';
      thumb.step = step + '';
    });
    thumbFrom.value = min + '';
    thumbTo.value = max + '';

    const format = (n: number) => n.toLocaleString('ru-RU');
    const percent = (n: number) => ((n - min) / (max - min)) * 100 + '%';

    function render() {
      const from = Number(thumbFrom.value);
      const to = Number(thumbTo.value);
      fieldFrom.value = format(from);
      fieldTo.value = format(to);
      track.style.setProperty('--from', percent(from));
      track.style.setProperty('--to', percent(to));
      // чтобы ползунки не «залипали» у правого края
      thumbFrom.style.zIndex = (from > (min + max) / 2 ? 2 : 0) + '';
      thumbTo.style.zIndex = '1';
    }

    thumbFrom.addEventListener('input', () => {
      if (+thumbFrom.value > +thumbTo.value) thumbFrom.value = thumbTo.value;
      render();
    });

    thumbTo.addEventListener('input', () => {
      if (+thumbTo.value < +thumbFrom.value) thumbTo.value = thumbFrom.value;
      render();
    });

    // Ручной ввод: применяется по Enter или при уходе из поля
    function bindField(field: HTMLInputElement, thumb: HTMLInputElement, limit: (v: number) => number) {
      field.addEventListener('change', () => {
        const digits = field.value.replace(/\D/g, '');
        if (digits) thumb.value = limit(Number(digits)) + '';
        render();
      });
    }

    bindField(fieldFrom, thumbFrom, (n) => Math.min(n, +thumbTo.value));
    bindField(fieldTo, thumbTo, (n) => Math.max(n, +thumbFrom.value));

    render();
  });
}

function initSlides() {
  const groups = document.querySelectorAll<HTMLDivElement>('.cf-group.slide');
  if (groups.length == 0) return;

  const openSubmenu = (submenu: HTMLElement) => {
    submenu.classList.add('active');
    submenu.style.overflow = 'hidden';
    submenu.style.maxHeight = '0px';
    submenu.style.maxHeight = submenu.scrollHeight + 'px';
  }
  const closeSubmenu = (submenu: HTMLElement) => {
    submenu.style.maxHeight = submenu.scrollHeight + 'px';
    setTimeout(() => {
      submenu.style.overflow = 'hidden';
      submenu.style.maxHeight = '0px';
    }, 50)
    submenu.classList.remove('active');
  }

  groups.forEach((group) => {
    const title = group.querySelector<HTMLDivElement>('.cf-group__title');
    const content = group.querySelector<HTMLDivElement>('.cf-group__content');

    content.addEventListener('transitionend', (e) => {
      if (e.target !== content)
        return;
      if (content.classList.contains('active')) {
        content.style.overflow = 'visible';
        content.style.maxHeight = null;
      } else {
        content.style.overflow = null;
        content.style.maxHeight = null;
      }
    });

    title.addEventListener('click', () => {
      if (title.classList.contains('active')) {
        title.classList.remove('active');
        closeSubmenu(content);
      } else {
        title.classList.add('active');
        openSubmenu(content);
      }
    });
  });
}

function initHidden() {
  document.querySelectorAll<HTMLButtonElement>('.cf-show-hidden').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.closest('.cf-group__content').querySelectorAll('.hidden').forEach((el) => {
        el.classList.remove('hidden');
      });
      btn.remove();
    })
  });
}

function initFilters() {
  const wrapper = document.querySelector<HTMLDivElement>('.cat-filters-wrapper');
  if (!wrapper) return;

  const media = window.matchMedia('(max-width: 900px)');

  const close = () => {
    unlockBody();
    wrapper.classList.remove('active');
  }
  const open = () => {
    if (!media.matches)
      return;
    lockBody();
    wrapper.classList.add('active');
  }

  media.addEventListener('change', function () {
    if (!media.matches)
      close();
  });

  document.querySelector('.cf-open')?.addEventListener('click', open);
  document.querySelector('.cf-close')?.addEventListener('click', close);
}