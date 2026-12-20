<header class="page-header">
    <div class="top-header">
        <div class="container top-header-inner">
            <nav class="top-header-menu">
                <ul>
                    <li><a href="#">Акции</a></li>
                    <li><a href="#">Доставка и оплата</a></li>
                    <li><a href="#">Меры господдержки</a></li>
                    <li><a href="#">Услуги</a></li>
                    <li><a href="#">Орто-гид</a></li>
                    <li><a href="#">Сотрудничество</a></li>
                </ul>
            </nav>
            <div class="top-header-info">
                <?php include __DIR__ . "/header-phone.php"; ?>
                <div class="socials">
                    <a href="#" class="social-link">
                        <img src="/assets/img/icons/telegram.svg" alt="" style="transform: translateX(-1px)"/>
                    </a>
                    <a href="#" class="social-link">
                        <img src="/assets/img/icons/vk.svg" alt=""/>
                    </a>
                    <a href="#" class="social-link">
                        <img src="/assets/img/icons/max.svg" alt=""/>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="main-header">
        <div class="main-header-inner container">
            <a href="/" class="header-logo">
                <img src="/assets/img/header-logo.png" alt=""/>
            </a>
            <button type="button" class="header-catalog-button catalog-trigger-catalog">
                <span></span>
                Каталог
            </button>
            <form class="header-search">
                <input type="text" name="search" placeholder="Поиск"/>
                <button type="submit">
                    <svg width="20" height="20">
                        <use xlink:href="/assets/img/icons.svg#search"></use>
                    </svg>
                </button>
            </form>
            <div class="header-links">
                <a href="#" class="header-link">
                    <svg height="24" style="align-self: flex-end">
                        <use xlink:href="/assets/img/icons.svg#user"></use>
                    </svg>
                </a>
                <a href="#" class="header-link">
                    <svg height="18">
                        <use xlink:href="/assets/img/icons.svg#cart"></use>
                    </svg>
                </a>
                <a href="#" class="header-link">
                    <svg height="16">
                        <use xlink:href="/assets/img/icons.svg#fav"></use>
                    </svg>
                </a>
            </div>
            <div class="main-header__phone">
                <?php include __DIR__ . "/header-phone.php"; ?>
            </div>
            <button class="header-burger-trigger catalog-trigger-menu">
                <span></span>
            </button>
        </div>
    </div>

    <div class="header-burger" data-type="catalog">
        <div class="container">
            <div class="header-burger-inner">
                <div class="hb-heading">

                    <div class="hb-heading-default">Каталог</div>
                    <div class="hb-heading-sub">
                        <button type="button" class="hb-back">
                            <img src="/assets/img/icons/chevron-left.svg" alt=""/>
                        </button>

                        <span></span>
                    </div>

                    <button type="button" class="hb-close">
                        <img src="/assets/img/icons/times.svg" alt=""/>
                    </button>
                </div>

                <div class="header-burger-list">
                    <a href="#" class="btn header-burger-ai">
                        Онлайн подбор
                        <img src="/assets/img/icons/ai.svg" alt="">
                    </a>
                    <ul class="header-burger-menu">
                        <li>
                            <a href="#" class="has-sub" data-sub="shoes" data-title="Ортопедическая обувь">
                                <span>Ортопедическая обувь</span>
                                <svg width="9" height="14">
                                    <use xlink:href="/assets/img/icons.svg#chevron-right"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="has-sub" data-sub="adaptive" data-title="Адаптивная одежда">
                                <span>Адаптивная одежда</span>
                                <svg width="9" height="14">
                                    <use xlink:href="/assets/img/icons.svg#chevron-right"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="has-sub" data-sub="functional" data-title="Функциональная одежда">
                                <span>Функциональная одежда</span>
                                <svg width="9" height="14">
                                    <use xlink:href="/assets/img/icons.svg#chevron-right"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="has-sub" data-sub="accessories" data-title="Аксессуары">
                                <span>Аксессуары</span>
                                <svg width="9" height="14">
                                    <use xlink:href="/assets/img/icons.svg#chevron-right"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="has-sub" data-sub="individual" data-title="Индивидуальное изготовление">
                                <span>Индивидуальное изготовление</span>
                                <svg width="9" height="14">
                                    <use xlink:href="/assets/img/icons.svg#chevron-right"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#">Средства реабилитации (ТСР)</a>
                        </li>
                        <li>
                            <a href="#" class="marked">Распродажа</a>
                        </li>
                        <li>
                            <a href="#" class="has-sub" data-sub="services" data-title="Услуги">
                                <span>Услуги</span>
                                <svg width="9" height="14">
                                    <use xlink:href="/assets/img/icons.svg#chevron-right"/>
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="header-burger-default active">
                    <div class="ai-advice">
                        <div class="ai-advice__title">
                            Найдём подходящий вариант
                        </div>
                        <div class="ai-advice__text">
                            <p>Ответьте на несколько вопросов — покажем товары по вашим задачам и особенностям.</p>
                            <a href="#" class="btn">
                                <img src="/assets/img/icons/ai.svg" alt="" style="margin-right: 10px">
                                Начать онлайн-подбор
                            </a>
                        </div>
                    </div>
                </div>
                <div class="header-burger-subs">
                    <div class="header-burger-sub" data-name="shoes">

                        <div class="hb-menus hb-menus--3">
                            <div class="hb-menu">
                                <div class="hb-menu__title">Для кого</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Женщинам</a></li>
                                    <li><a href="#">Мужчинам</a></li>
                                    <li><a href="#">Детям</a></li>
                                </ul>
                            </div>
                            <div class="hb-menu">
                                <div class="hb-menu__title">Тип обуви</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Кроссовки</a></li>
                                    <li><a href="#">Ботинки</a></li>
                                    <li><a href="#">Домашняя обувь</a></li>
                                    <li><a href="#">Сандалии</a></li>
                                    <li><a href="#">Сабо</a></li>
                                    <li><a href="#" class="hb-showall">Смотреть все</a></li>
                                </ul>
                            </div>
                            <div class="hb-menu">
                                <div class="hb-menu__title">Линейка</div>
                                <ul class="hb-menu__list">
                                    <li><a href="/catalog/products">Диабетическая стопа</a></li>
                                    <li><a href="/catalog/products">Обувь на протез или ортез</a></li>
                                    <li><a href="/catalog/products">Вальгусная или варусная деформация</a></li>
                                    <li><a href="/catalog/products">Лимфостаз</a></li>
                                    <li><a href="/catalog/products">Комфорт</a></li>
                                    <li><a href="/catalog/products">Реабилитационная обувь</a></li>
                                    <li><a href="/catalog/products">ДЦП</a></li>
                                    <li><a href="/catalog/products">Первые шаги</a></li>
                                    <li><a href="/catalog/products" class="hb-showall">Смотреть все</a></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                    <div class="header-burger-sub" data-name="adaptive">

                        <div class="hb-menus hb-menus--3">
                            <div class="hb-menu">
                                <div class="hb-menu__title">Для кого</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Женщинам</a></li>
                                    <li><a href="#">Мужчинам</a></li>
                                    <li><a href="#">Детям</a></li>
                                </ul>
                            </div>
                            <div class="hb-menu">
                                <div class="hb-menu__title">Тип одежды</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Брюки</a></li>
                                    <li><a href="#">Комплекты</a></li>
                                    <li><a href="#">Куртки, ветровки</a></li>
                                    <li><a href="#">Спортивные костюмы</a></li>
                                    <li><a href="#">Комбинезоны</a></li>
                                    <li><a href="#">Жилеты</a></li>
                                    <li><a href="#">Дождевики, плащи</a></li>
                                    <li><a href="#">Домашняя одежда</a></li>
                                    <li><a href="#" class="hb-showall">Смотреть все</a></li>
                                </ul>
                            </div>
                            <div class="hb-menu">
                                <div class="hb-menu__title">Линейка</div>
                                <ul class="hb-menu__list">
                                    <li><a href="/catalog/products">При ДЦП и мышечном гипертонусе</a></li>
                                    <li><a href="/catalog/products">При РАС и гиперчуствительности</a></li>
                                    <li><a href="/catalog/products">Для пользователей колясок</a></li>
                                    <li><a href="/catalog/products">Паллиативный статус</a></li>
                                    <li><a href="/catalog/products">При артрите и после инсульта</a></li>
                                    <li><a href="/catalog/products">При диабете и наличии стом</a></li>
                                    <li><a href="/catalog/products">При наличии протеза, ортеза</a></li>
                                    <li><a href="/catalog/products" class="hb-showall">Смотреть все</a></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                    <div class="header-burger-sub" data-name="functional">

                        <div class="hb-menus">
                            <div class="hb-menu">
                                <div class="hb-menu__title">Для кого</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Женщинам</a></li>
                                    <li><a href="#">Мужчинам</a></li>
                                    <li><a href="#">Детям</a></li>
                                </ul>
                            </div>
                            <div class="hb-menu">
                                <div class="hb-menu__title">Тип одежды</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Футболки и лонгсливы</a></li>
                                    <li><a href="#">Худи и свитшоты</a></li>
                                    <li><a href="#">Брюки</a></li>
                                    <li><a href="#">Комплекты</a></li>
                                    <li><a href="#">Верхняя одежда</a></li>
                                    <li><a href="#" class="hb-showall">Смотреть все</a></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                    <div class="header-burger-sub" data-name="accessories">

                        <div class="hb-menus">
                            <div class="hb-menu">
                                <div class="hb-menu__title">Сопутствующие товары</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Сумки</a></li>
                                    <li><a href="#">Шоперы</a></li>
                                    <li><a href="#">Рюкзаки</a></li>
                                    <li><a href="#">Головные уборы</a></li>
                                    <li><a href="#" class="hb-showall">Смотреть все</a></li>
                                </ul>
                            </div>
                        </div>

                    </div>
                    <div class="header-burger-sub" data-name="individual">

                        <div class="hb-menus">
                            <div class="hb-menu">
                                <div class="hb-menu__title">Виды изготовления</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Индивидуальное изготовление обуви</a></li>
                                    <li><a href="#">Индивидуальный пошив одежды</a></li>
                                    <li><a href="#">Индивидуальные ортопедические стельки</a></li>
                                    <li><a href="#">Доработка одежды и обуви</a></li>
                                    <li><a href="#">Изготовление вкладного башмачка</a></li>
                                    <li><a href="#">Косметическая оболочка на протез</a></li>
                                </ul>
                            </div>

                            <div class="hb-assist">
                                <div class="hb-assist__title" style="max-width: 370px">Обсудите заказ
                                    с&nbsp;менеджером
                                </div>
                                <div class="hb-assist__text">Расскажем, какой вариант изготовления подойдёт, как
                                    проходят замеры и из каких этапов состоит заказ.
                                </div>
                                <a href="tel:84952555524" class="hb-assist__phone">8 (495) 255 55 24</a>
                                <div class="hb-assist__plabel">Единая справочная служба</div>
                                <a href="#" class="btn">
                                    <img src="/assets/img/icons/ai.svg" alt="" style="margin-right: 10px">
                                    Спросить ассистента
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="header-burger-sub" data-name="services">

                        <div class="hb-menus">
                            <div class="hb-menu">
                                <div class="hb-menu__title">Все услуги</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Онлайн-консультация врача-ортопеда</a></li>
                                    <li><a href="#">Дистанционный заказ</a></li>
                                    <li><a href="#">Чек-ап стопы</a></li>
                                    <li><a href="#">Онлайн-подбор</a></li>
                                    <li><a href="#">Акции на услуги</a></li>
                                </ul>
                            </div>

                            <div class="hb-assist">
                                <div class="hb-assist__title">Подскажем подходящую услугу</div>
                                <div class="hb-assist__text">Уточним задачу и расскажем, нужен визит в салон или
                                    подойдёт дистанционный формат.
                                </div>
                                <a href="tel:84952555524" class="hb-assist__phone">8 (495) 255 55 24</a>
                                <div class="hb-assist__plabel">Единая справочная служба</div>
                                <a href="#" class="btn">
                                    <img src="/assets/img/icons/ai.svg" alt="" style="margin-right: 10px">
                                    Спросить ассистента
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="header-burger" data-type="menu">
        <div class="container">
            <div class="header-burger-inner">
                <div class="hb-heading">

                    <div class="hb-heading-default">Каталог</div>
                    <div class="hb-heading-sub">
                        <button type="button" class="hb-back">
                            <img src="/assets/img/icons/chevron-left.svg" alt=""/>
                        </button>

                        <span></span>
                    </div>

                    <button type="button" class="hb-close">
                        <img src="/assets/img/icons/times.svg" alt=""/>
                    </button>
                </div>

                <div class="header-burger-list">
                    <ul class="header-burger-menu">
                        <li>
                            <a href="#" class="has-sub" data-sub="services" data-title="Услуги">
                                <span>Услуги</span>
                                <svg width="9" height="14">
                                    <use xlink:href="/assets/img/icons.svg#chevron-right"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="has-sub" data-sub="individual" data-title="Индивидуальное изготовление">
                                <span>Индивидуальное изготовление</span>
                                <svg width="9" height="14">
                                    <use xlink:href="/assets/img/icons.svg#chevron-right"/>
                                </svg>
                            </a>
                        </li>


                        <li>
                            <a href="#" class="has-sub" data-sub="about" data-title="О компании">
                                <span>О компании</span>
                                <svg width="9" height="14">
                                    <use xlink:href="/assets/img/icons.svg#chevron-right"/>
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="has-sub" data-sub="customers" data-title="Покупателям">
                                <span>Покупателям</span>
                                <svg width="9" height="14">
                                    <use xlink:href="/assets/img/icons.svg#chevron-right"/>
                                </svg>
                            </a>
                        </li>

                        <li>
                            <a href="#">Сотрудничество</a>
                        </li>

                        <li>
                            <a href="#">Новости</a>
                        </li>

                        <li>
                            <a href="#">Контакты</a>
                        </li>

                    </ul>
                </div>
                <div class="header-burger-default active">
                    <div class="ai-advice">
                        <div class="ai-advice__title">
                            Найдём подходящий вариант
                        </div>
                        <div class="ai-advice__text">
                            <p>Ответьте на несколько вопросов — покажем товары по вашим задачам и особенностям.</p>
                            <a href="#" class="btn">
                                <img src="/assets/img/icons/ai.svg" alt="" style="margin-right: 10px">
                                Начать онлайн-подбор
                            </a>
                        </div>
                    </div>
                </div>
                <div class="header-burger-subs">
                    <div class="header-burger-sub" data-name="about">

                        <div class="hb-menus">
                            <div class="hb-menu">
                                <div class="hb-menu__title">ОРТОМОДА</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">История</a></li>
                                    <li><a href="#">Ценности</a></li>
                                    <li><a href="#">Стандарты качества</a></li>
                                    <li><a href="#">Технологии</a></li>
                                    <li><a href="#">Наши проекты</a></li>
                                    <li><a href="#">Сертификаты и лицензии</a></li>
                                    <li><a href="#">Вакансии</a></li>
                                    <li><a href="#">Блог</a></li>
                                </ul>
                            </div>

                            <div class="hb-assist">
                                <div class="hb-assist__title" style="max-width: 370px">Нужна помощь?</div>
                                <div class="hb-assist__text">Свяжитесь с нами или задайте вопрос ассистенту</div>
                                <a href="tel:84952555524" class="hb-assist__phone">8 (495) 255 55 24</a>
                                <div class="hb-assist__plabel">Единая справочная служба</div>
                                <a href="#" class="btn">
                                    <img src="/assets/img/icons/ai.svg" alt="" style="margin-right: 10px">
                                    Спросить ассистента
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="header-burger-sub" data-name="customers">

                        <div class="hb-menus">
                            <div class="hb-menu">
                                <div class="hb-menu__title">Покупателям</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Доставка и оплата</a></li>
                                    <li><a href="#">Обмен и возврат</a></li>
                                    <li><a href="#">Программа лояльности</a></li>
                                    <li><a href="#">Меры господдержки</a></li>
                                    <li><a href="#">Где купить</a></li>
                                    <li><a href="#">Наши партнёры</a></li>
                                    <li><a href="#">Размерные сетки</a></li>
                                </ul>
                            </div>

                            <div class="hb-assist">
                                <div class="hb-assist__title" style="max-width: 370px">Нужна помощь?</div>
                                <div class="hb-assist__text">Свяжитесь с нами или задайте вопрос ассистенту</div>
                                <a href="tel:84952555524" class="hb-assist__phone">8 (495) 255 55 24</a>
                                <div class="hb-assist__plabel">Единая справочная служба</div>
                                <a href="#" class="btn">
                                    <img src="/assets/img/icons/ai.svg" alt="" style="margin-right: 10px">
                                    Спросить ассистента
                                </a>
                            </div>
                        </div>

                    </div>

                    <div class="header-burger-sub" data-name="individual">

                        <div class="hb-menus">
                            <div class="hb-menu">
                                <div class="hb-menu__title">Виды изготовления</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Индивидуальное изготовление обуви</a></li>
                                    <li><a href="#">Индивидуальный пошив одежды</a></li>
                                    <li><a href="#">Индивидуальные ортопедические стельки</a></li>
                                    <li><a href="#">Доработка одежды и обуви</a></li>
                                    <li><a href="#">Изготовление вкладного башмачка</a></li>
                                    <li><a href="#">Косметическая оболочка на протез</a></li>
                                </ul>
                            </div>

                            <div class="hb-assist">
                                <div class="hb-assist__title" style="max-width: 370px">Обсудите заказ
                                    с&nbsp;менеджером
                                </div>
                                <div class="hb-assist__text">Расскажем, какой вариант изготовления подойдёт, как
                                    проходят замеры и из каких этапов состоит заказ.
                                </div>
                                <a href="tel:84952555524" class="hb-assist__phone">8 (495) 255 55 24</a>
                                <div class="hb-assist__plabel">Единая справочная служба</div>
                                <a href="#" class="btn">
                                    <img src="/assets/img/icons/ai.svg" alt="" style="margin-right: 10px">
                                    Спросить ассистента
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="header-burger-sub" data-name="services">

                        <div class="hb-menus">
                            <div class="hb-menu">
                                <div class="hb-menu__title">Все услуги</div>
                                <ul class="hb-menu__list">
                                    <li><a href="#">Онлайн-консультация врача-ортопеда</a></li>
                                    <li><a href="#">Дистанционный заказ</a></li>
                                    <li><a href="#">Чек-ап стопы</a></li>
                                    <li><a href="#">Онлайн-подбор</a></li>
                                    <li><a href="#">Акции на услуги</a></li>
                                </ul>
                            </div>

                            <div class="hb-assist">
                                <div class="hb-assist__title">Подскажем подходящую услугу</div>
                                <div class="hb-assist__text">Уточним задачу и расскажем, нужен визит в салон или
                                    подойдёт дистанционный формат.
                                </div>
                                <a href="tel:84952555524" class="hb-assist__phone">8 (495) 255 55 24</a>
                                <div class="hb-assist__plabel">Единая справочная служба</div>
                                <a href="#" class="btn">
                                    <img src="/assets/img/icons/ai.svg" alt="" style="margin-right: 10px">
                                    Спросить ассистента
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<div class="header-placeholder"></div>