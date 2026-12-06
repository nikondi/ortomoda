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
                <div class="header-socials">
                    <a href="#" class="header-social">
                        <img src="/assets/img/icons/telegram.svg" alt="" style="transform: translateX(-1px)"/>
                    </a>
                    <a href="#" class="header-social">
                        <img src="/assets/img/icons/vk.svg" alt=""/>
                    </a>
                    <a href="#" class="header-social">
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
            <button type="button" class="header-catalog-button">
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
            <button class="header-burger">
                <span></span>
            </button>
        </div>
    </div>
</header>