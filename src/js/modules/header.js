const toggleMenu = () => {
    const btnToggleMenu = document.querySelector('.JS__toggle-menu');
    const header = document.querySelector('.m-header');
    const menu = document.querySelector('.JS__header-menu');
    
    const openMenu = () => {
        menu.style.display = 'block';
        header.classList.add('active');

        setTimeout(() => {
            menu.style.opacity = '1';
        }, 10);
    };

    const closeMenu = () => {
        menu.style.opacity = '0';
        header.classList.remove('active');

        setTimeout(() => {
            menu.style.display = 'none';
        }, 300);
    };

    btnToggleMenu.addEventListener('click', () => {
        if (header.classList.contains('active')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    document.querySelectorAll('.menu-item a').forEach((menuItem) => {
        menuItem.addEventListener('click', closeMenu);
    });
};

const toggleHeaderOnScroll = () => {
    const header = document.querySelector('.m-header');
    if (!header) return;

    let lastScroll = 0;
    const hidePoint = 108;

    window.addEventListener('scroll', () => {
        const current = window.scrollY;

        if (current === 0) {
            header.classList.remove('scrolled', 'scroll-up');
            header.classList.remove('scrolling');
            lastScroll = current;
            return;
        }

        if (current < hidePoint) {
            header.classList.remove('scrolled');
            lastScroll = current;
            return;
        }

        if (current > lastScroll) {
            header.classList.add('scrolled');
            header.classList.add('scrolling');
            header.classList.remove('scroll-up');
        }
        else {
            header.classList.add('scroll-up');
            header.classList.remove('scrolled');
        }

        lastScroll = current;
    });
};

export { toggleMenu, toggleHeaderOnScroll } ;