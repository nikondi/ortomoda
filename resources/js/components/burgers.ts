import {lockBody, unlockBody} from "@/helpers/popups";

export default function initBurgers() {
  const burger = document.querySelector<HTMLButtonElement>(".header-burger-trigger");
  burger.addEventListener("click", function () {
    burger.classList.toggle("active");
  })

  const media = window.matchMedia('(max-width: 767px)');
  const openSubmenu = (submenu: HTMLElement) => {
    if (!media.matches)
      return;
    submenu.classList.add('active');
    submenu.style.overflow = 'hidden';
    submenu.style.maxHeight = '0px';
    submenu.style.maxHeight = submenu.scrollHeight + 'px';
  }
  const closeSubmenu = (submenu: HTMLElement) => {
    if (!media.matches)
      return;
    submenu.style.maxHeight = submenu.scrollHeight + 'px';
    setTimeout(() => {
      submenu.style.overflow = 'hidden';
      submenu.style.maxHeight = '0px';
    }, 50)
    submenu.classList.remove('active');
  }

  const triggers = document.querySelectorAll<HTMLElement>('.footer-section__title');

  media.addEventListener('change', function () {
    if (!media.matches)
      triggers.forEach((t) => {
        const submenu = t.nextElementSibling as HTMLElement;
        closeSubmenu(submenu);
        t.classList.remove('active');
      });
  })

  triggers.forEach((t) => {
    const submenu = t.nextElementSibling as HTMLElement;
    submenu.addEventListener('transitionend', (e) => {
      if (e.target !== submenu)
        return;
      if (submenu.classList.contains('active')) {
        submenu.style.overflow = 'visible';
        submenu.style.maxHeight = null;
      } else {
        submenu.style.overflow = null;
        submenu.style.maxHeight = null;
      }
    });

    t.addEventListener('click', () => {
      if (!media.matches)
        return;

      if (submenu.classList.contains('active')) {
        closeSubmenu(submenu);
        t.classList.remove('active');
      } else {
        openSubmenu(submenu);
        t.classList.add('active');
      }
    });
  });

  initCatalogBurger();
}


function initCatalogBurger() {
  const wrapper = document.querySelector<HTMLDivElement>('.catalog-burger');

  const triggers = wrapper.querySelectorAll<HTMLAnchorElement>('.has-sub');
  const subs = wrapper.querySelector<HTMLDivElement>('.catalog-burger-subs');
  const def = wrapper.querySelector<HTMLDivElement>('.catalog-burger-default');
  const contents = subs.querySelectorAll<HTMLDivElement>('.catalog-burger-sub');
  const inner = wrapper.querySelector<HTMLDivElement>('.catalog-burger-inner');

  const heading_sub = wrapper.querySelector<HTMLSpanElement>('.cb-heading-sub span');

  const close_trigger = wrapper.querySelector<HTMLButtonElement>('.cb-close');
  const openTriggers = document.querySelectorAll<HTMLButtonElement>(".catalog-trigger");

  const open = () => {
    openTriggers.forEach(function (trigger) {
      trigger.classList.add("active");
    });
    wrapper.classList.add("active");
    window.addEventListener('keyup', closeOnEscape);
    lockBody();
  }
  const close = () => {
    openTriggers.forEach(function (trigger) {
      trigger.classList.remove("active");
    });
    wrapper.classList.remove('active');
    window.removeEventListener('keyup', closeOnEscape);
    unlockBody();
  }
  const closeOnEscape = (e: KeyboardEvent) => {
    if (e.key == 'Escape')
      close();
  }
  const toggle = (e: PointerEvent) => {
    if ((e.target as HTMLElement).closest('.catalog-trigger').classList.contains('active'))
      close();
    else
      open();
  }

  openTriggers.forEach(function (trigger) {
    trigger.addEventListener("click", toggle);
  });
  close_trigger.addEventListener("click", close);
  document.addEventListener('click', event => {
    if (!inner.contains(event.target as HTMLElement) && !(event.target as HTMLElement).closest('.catalog-trigger'))
      close();
  })


  const setCurrentMenu = (name: string | null) => {
    let changed = false;
    let title = '';
    contents.forEach((c) => {
      if (c.dataset.name === name) {
        c.classList.add('active');
        changed = true;
      } else
        c.classList.remove('active');
    });

    triggers.forEach((t) => {
      if (t.dataset.sub == name) {
        t.classList.add('active');
        title = t.dataset.title;
      } else
        t.classList.remove('active');
    })

    heading_sub.innerText = title;
    inner.scrollTo({top: 0, behavior: 'smooth'});


    if (changed) {
      def.classList.remove('active');
      subs.classList.add('active');
      wrapper.classList.add('subs-opened');
    } else {
      def.classList.add('active');
      subs.classList.remove('active');
      wrapper.classList.remove('subs-opened');
    }
  }

  triggers.forEach((t) => {
    t.addEventListener('click', (e) => {
      e.preventDefault();
      setCurrentMenu(t.classList.contains('active') ? null : t.dataset.sub);
    });
  });

  document.querySelectorAll<HTMLButtonElement>('.cb-back').forEach((b) => {
    b.addEventListener('click', () => setCurrentMenu(null))
  })
}