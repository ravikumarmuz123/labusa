function debounce(func, wait) {
    let timeout;
    return function (...args) {
        const context = this;
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(context, args), wait);
    };
}

document.addEventListener('DOMContentLoaded', function () {

    // ================ Header Search Form Toggle ================

    const searchFormContainer = document.querySelector('.site-search-form');
    const searchFormToggler = document.querySelector('.search-form-toggle');
    const headerOverlay = document.getElementById('header-overlay');

    if (searchFormContainer && searchFormToggler) {
        searchFormToggler.addEventListener('click', function (e) {
            e.preventDefault();
            searchFormContainer.classList.toggle('active');
            searchFormToggler.classList.toggle('active');
            headerOverlay.classList.toggle('active');
        })
        document.addEventListener('click', function (e) {
            if (!searchFormContainer.contains(e.target) && !searchFormToggler.contains(e.target)) {
                searchFormContainer.classList.remove('active');
                searchFormToggler.classList.remove('active');
                headerOverlay.classList.remove('active');
            }
        });
    }

    // ================ Mobile Navigation Toggle ================

    const mobileNavigation = document.querySelector('#site-header .navigation-wrapper');
    const mobileNavigationToggler = document.querySelector('#site-header #nav-toggle');
    const overlay = document.getElementById('overlay-area');

    if (mobileNavigation && mobileNavigationToggler) {
        mobileNavigationToggler.addEventListener('click', function () {
            mobileNavigation.classList.toggle('active');
            document.body.classList.toggle('no-scroll');
        });
        document.addEventListener('click', function (e) {
            if (!mobileNavigation.contains(e.target) && !mobileNavigationToggler.contains(e.target)) {
                mobileNavigation.classList.remove('active');
                document.body.classList.remove('no-scroll');
            }
        });
    }

    // ================ Footer Menu toggle Function ================

    function handleClick() {
        this.classList.toggle('active');
        const nextSibling = this.nextElementSibling;
        if (nextSibling) {
            nextSibling.classList.toggle('open');
        }
    }

    function toggleMenu() {
       
        const menuTitle = document.querySelectorAll('.footer-top .block-menu h5');

        let socialMenu = document.querySelector('#block-labusa-social h5');

        

        if (menuTitle.length === 0) {
            return;
        }

        if (window.innerWidth > 768) {
            menuTitle.forEach(title => {
                title.removeEventListener('click', handleClick);
            });
        } else {
            menuTitle.forEach(title => {
                title.removeEventListener('click', handleClick);
                title.addEventListener('click', handleClick);
            });
        }
        if (socialMenu) {
            socialMenu.removeEventListener('click', handleClick);
        }
    }

    toggleMenu();

    window.addEventListener('resize', debounce(toggleMenu, 1000));

});

// =============== Appending pager in header of view ================

(function ($, Drupal, once) {
    Drupal.behaviors.movePager = {
        attach: function (context, settings) {

            // if(drupalSettings.path.isFront == false){
            //     return;
            // }  

            movePager();

            $(document).ajaxComplete(function (event, xhr, settings) {
                if (settings.url.includes('/views/ajax')) {
                    movePager();
                }
            });

            function movePager() {
                const views = ['.view-latest-news.view-display-id-block_1', '.view-insight.view-display-id-block_1', '.view-insight.view-display-id-block_4'];
                views.forEach((view) => {
                    const pager = document.querySelector(`${view} nav.pager`);
                    const viewHeader = document.querySelector(`${view} .view-header div.view__pager`);
                    if (pager && viewHeader) {
                        viewHeader.appendChild(pager);
                    }   
                });
            }
        }
    };
})(jQuery, Drupal, once);








