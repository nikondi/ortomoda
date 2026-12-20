const getScrollbarWidth = () => window.innerWidth - document.documentElement.clientWidth;

let body_scrollTop = 0;
let is_locked_body = false;

export function lockBody() {
  if (is_locked_body)
    return;

  document.documentElement.style.setProperty('--scrollbar-width', getScrollbarWidth() + 'px');

  body_scrollTop = document.documentElement.scrollTop;
  document.body.style.top = -(body_scrollTop) + 'px';
  document.body.classList.add('ohidden');

  is_locked_body = true;
}

export function unlockBody() {
  if (!is_locked_body)
    return;

  document.body.classList.remove('ohidden');
  document.documentElement.scrollTo(0, body_scrollTop);

  document.documentElement.style.removeProperty('--scrollbar-width');

  document.body.style.top = '';
  document.body.style.marginRight = '';
  is_locked_body = false;
}

window.onbeforeunload = function () {
  unlockBody();
};