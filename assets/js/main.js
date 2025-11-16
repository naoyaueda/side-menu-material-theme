/**
 * Go and See Learning Material Theme - Main JavaScript
 * Handles mobile menu, search, TOC, and interactive features
 */

(function() {
    'use strict';

    // Global utility functions
    const utils = {
        lockBodyScroll: () => document.body.style.overflow = 'hidden',
        unlockBodyScroll: () => document.body.style.overflow = '',
        
        closeAllOverlays: function() {
            this.closeMobileSidebar();
            this.closeTOCOverlay();
            this.closeSearchOverlay();
        },
        
        closeMobileSidebar: function() {
            const sidebar = document.querySelector('.material-sidebar');
            const overlay = document.querySelector('.mobile-overlay');
            if (sidebar && overlay) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                this.unlockBodyScroll();
            }
        },
        
        closeTOCOverlay: function() {
            const tocOverlay = document.querySelector('.toc-overlay');
            const tocBackgroundOverlay = document.querySelector('.toc-background-overlay');
            if (tocOverlay && tocBackgroundOverlay) {
                tocOverlay.classList.remove('active');
                tocBackgroundOverlay.classList.remove('active');
                this.unlockBodyScroll();
                document.removeEventListener('click', tocHandlers.closeOutside);
            }
        },
        
        closeSearchOverlay: function() {
            const searchOverlay = document.querySelector('.search-overlay');
            if (searchOverlay) {
                searchOverlay.classList.remove('active');
                this.unlockBodyScroll();
            }
        }
    };

    // Mobile Menu Handler
    const mobileMenu = {
        init: function() {
            this.menuToggle = document.querySelector('.mobile-menu-toggle');
            this.sidebar = document.querySelector('.material-sidebar');
            this.overlay = document.querySelector('.mobile-overlay');

            if (!this.menuToggle || !this.sidebar || !this.overlay) return;

            this.bindEvents();
        },

        bindEvents: function() {
            this.menuToggle.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggle();
            });

            this.overlay.addEventListener('click', () => this.close());

            // Close on link clicks (mobile only)
            const sidebarLinks = this.sidebar.querySelectorAll('a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    if (link.getAttribute('data-submenu-toggle') === 'true') return;
                    if (window.innerWidth <= 768) this.close();
                });
            });

            // Handle resize
            window.addEventListener('resize', () => {
                if (window.innerWidth > 768) this.close();
            });
        },

        open: function() {
            utils.closeAllOverlays();
            this.sidebar.classList.add('active');
            this.overlay.classList.add('active');
            utils.lockBodyScroll();
        },

        close: function() {
            this.sidebar.classList.remove('active');
            this.overlay.classList.remove('active');
            utils.unlockBodyScroll();
        },

        toggle: function() {
            this.sidebar.classList.contains('active') ? this.close() : this.open();
        }
    };

    // Smooth Scroll Handler
    const smoothScroll = {
        init: function() {
            const anchorLinks = document.querySelectorAll('a[href^="#"]');
            
            anchorLinks.forEach(link => {
                link.addEventListener('click', (e) => this.handleClick(e));
            });
        },

        handleClick: function(e) {
            const href = e.target.getAttribute('href');
            if (href === '#' || href === '#!') return;

            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                this.scrollToElement(target);
            }
        },

        scrollToElement: function(target) {
            const headerOffset = window.innerWidth <= 768 ? 80 : 20;
            const elementPosition = target.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
        }
    };

    // Lazy Load Images Handler
    const lazyLoad = {
        init: function() {
            const images = document.querySelectorAll('img[data-src]');
            
            if ('IntersectionObserver' in window) {
                this.setupObserver(images);
            } else {
                this.loadImagesImmediately(images);
            }
        },

        setupObserver: function(images) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.loadImage(entry.target, observer);
                    }
                });
            });

            images.forEach(img => imageObserver.observe(img));
        },

        loadImage: function(img, observer) {
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
            observer.unobserve(img);
        },

        loadImagesImmediately: function(images) {
            images.forEach(img => {
                img.src = img.dataset.src;
            });
        }
    };

    // Ripple Effect Handler
    const rippleEffect = {
        init: function() {
            const buttons = document.querySelectorAll('.read-more-btn, .back-home-btn, .primary-menu a');
            buttons.forEach(button => {
                button.addEventListener('click', (e) => this.createRipple(e));
            });
        },

        createRipple: function(e) {
            const button = e.currentTarget;
            const ripple = document.createElement('span');
            const rect = button.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');

            button.appendChild(ripple);

            setTimeout(() => ripple.remove(), 600);
        }
    };

    // Active Menu Item Handler
    const activeMenu = {
        init: function() {
            window.addEventListener('scroll', () => this.updateActiveMenuItem());
            this.updateActiveMenuItem(); // Initial call
        },

        updateActiveMenuItem: function() {
            const menuLinks = document.querySelectorAll('.primary-menu a');
            const sections = document.querySelectorAll('[id]');
            const scrollPos = window.scrollY + 100;
            const currentUrl = window.location.href;

            // Update based on current URL
            this.updateByUrl(menuLinks, currentUrl);
            
            // Update based on scroll position
            this.updateByScroll(menuLinks, sections, scrollPos);
        },

        updateByUrl: function(menuLinks, currentUrl) {
            menuLinks.forEach(link => {
                link.parentElement.classList.remove('current-menu-item');
                if (link.href === currentUrl) {
                    link.parentElement.classList.add('current-menu-item');
                }
            });
        },

        updateByScroll: function(menuLinks, sections, scrollPos) {
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.offsetHeight;
                const sectionId = section.getAttribute('id');

                if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                    menuLinks.forEach(link => {
                        if (link.getAttribute('href') === '#' + sectionId) {
                            menuLinks.forEach(l => l.parentElement.classList.remove('current-menu-item'));
                            link.parentElement.classList.add('current-menu-item');
                        }
                    });
                }
            });
        }
    };

    // Submenu Toggle Handler
    const submenuToggle = {
        init: function() {
            this.menuItems = document.querySelectorAll('.sidebar-navigation .menu-item-has-children');
            this.bindEvents();
        },

        bindEvents: function() {
            this.menuItems.forEach(menuItem => {
                const link = menuItem.querySelector(':scope > a');
                const submenu = menuItem.querySelector(':scope > .sub-menu');
                
                if (link && submenu) {
                    this.setupMenuItem(menuItem, link, submenu);
                }
            });
        },

        setupMenuItem: function(menuItem, link, submenu) {
            link.setAttribute('data-submenu-toggle', 'true');
            
            // Check if submenu contains current page
            const hasCurrentPage = submenu.querySelector('.current-menu-item, .current_page_item, .current-menu-ancestor, .current_page_ancestor');
            if (hasCurrentPage) {
                menuItem.classList.add('open');
                submenu.classList.add('active');
            }
            
            link.addEventListener('click', (e) => this.handleClick(e, menuItem, submenu));
        },

        handleClick: function(e, menuItem, submenu) {
            e.preventDefault();
            e.stopPropagation();
            
            const isOpen = menuItem.classList.contains('open');
            
            if (isOpen) {
                this.closeSubmenu(menuItem, submenu);
            } else {
                this.closeOtherSubmenus(menuItem);
                this.openSubmenu(menuItem, submenu);
            }
        },

        closeSubmenu: function(menuItem, submenu) {
            menuItem.classList.remove('open');
            submenu.classList.remove('active');
        },

        openSubmenu: function(menuItem, submenu) {
            menuItem.classList.add('open');
            submenu.classList.add('active');
        },

        closeOtherSubmenus: function(currentMenuItem) {
            this.menuItems.forEach(otherItem => {
                if (otherItem !== currentMenuItem) {
                    otherItem.classList.remove('open');
                    const otherSubmenu = otherItem.querySelector(':scope > .sub-menu');
                    if (otherSubmenu) {
                        otherSubmenu.classList.remove('active');
                    }
                }
            });
        }
    };



    // Preloader Handler
    const preloader = {
        init: function() {
            const preloaderElement = document.getElementById('preloader');
            if (preloaderElement) {
                preloaderElement.classList.add('fade-out');
                setTimeout(() => {
                    preloaderElement.style.display = 'none';
                }, 500);
            }
        }
    };

    // Desktop Search Handler
    const desktopSearch = {
        init: function() {
            this.searchToggle = document.querySelector('.search-toggle');
            this.searchOverlay = document.querySelector('.search-overlay');
            this.searchOverlayClose = document.querySelector('.search-overlay-close');

            if (!this.searchToggle || !this.searchOverlay || !this.searchOverlayClose) return;

            this.bindEvents();
        },

        bindEvents: function() {
            this.searchToggle.addEventListener('click', (e) => {
                e.preventDefault();
                this.open();
            });

            this.searchOverlayClose.addEventListener('click', (e) => {
                e.preventDefault();
                this.close();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.searchOverlay.classList.contains('active')) {
                    this.close();
                }
            });
        },

        open: function() {
            utils.closeAllOverlays();
            this.searchOverlay.classList.add('active');
            utils.lockBodyScroll();
        },

        close: function() {
            this.searchOverlay.classList.remove('active');
            utils.unlockBodyScroll();
        }
    };

    // Desktop TOC Handler
    const tocHandlers = {
        init: function() {
            this.tocToggle = document.querySelector('.toc-toggle');
            this.tocOverlay = document.querySelector('.toc-overlay');
            this.tocOverlayClose = document.querySelector('.toc-overlay-close');
            this.tocOverlayContent = document.querySelector('.toc-overlay-content');
            this.tocBackgroundOverlay = document.querySelector('.toc-background-overlay');

            if (!this.tocToggle || !this.tocOverlay || !this.tocOverlayClose || !this.tocOverlayContent) return;

            this.bindEvents();
            this.fetchTOCContent();
        },

        bindEvents: function() {
            this.tocToggle.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggle();
            });

            this.tocOverlayClose.addEventListener('click', (e) => {
                e.preventDefault();
                this.close();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.tocOverlay.classList.contains('active')) {
                    this.close();
                }
            });
        },

        open: function() {
            utils.closeAllOverlays();
            this.tocOverlay.classList.add('active');
            this.tocBackgroundOverlay.classList.add('active');
            utils.lockBodyScroll();
            
            setTimeout(() => {
                document.addEventListener('click', this.closeOutside);
            }, 10);
        },

        close: function() {
            this.tocOverlay.classList.remove('active');
            this.tocBackgroundOverlay.classList.remove('active');
            utils.unlockBodyScroll();
            document.removeEventListener('click', this.closeOutside);
        },

        closeOutside: (event) => {
            const toc = tocHandlers.tocOverlay;
            const toggle = tocHandlers.tocToggle;
            if (!toc.contains(event.target) && !toggle.contains(event.target)) {
                tocHandlers.close();
            }
        },

        toggle: function() {
            this.tocOverlay.classList.contains('active') ? this.close() : this.open();
        },

        fetchTOCContent: function() {
            const currentPostId = document.body.dataset.postId || null;
            const formData = new FormData();
            formData.append('action', 'get_toc_content');
            formData.append('post_id', currentPostId);
            formData.append('nonce', goseelearning_material_ajax.nonce);
            
            fetch(goseelearning_material_ajax.ajaxurl, {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.tocOverlayContent.innerHTML = data.data.toc_html;
                        smoothScroll.init(); // Re-initialize smooth scroll for new TOC links
                    } else {
                        this.tocOverlayContent.innerHTML = '<p>' + data.data.message + '</p>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching TOC:', error);
                    this.tocOverlayContent.innerHTML = '<p>Error loading Table of Contents.</p>';
                });
        }
    };

    // Initialize all modules
    function init() {
        preloader.init();
        submenuToggle.init();
        mobileMenu.init();
        smoothScroll.init();
        lazyLoad.init();
        rippleEffect.init();
        desktopSearch.init();
        tocHandlers.init();
        activeMenu.init();
    }

    // DOM Ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();