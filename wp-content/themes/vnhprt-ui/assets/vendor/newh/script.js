document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('.hprt-nav-header');
    const searchBtn = document.querySelector('.hprt-nav-search-toggle');

    // Scroll Effect
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
            header.style.height = '70px'; // Shrink slightly
            // Adjust line-height/padding for links if needed via class toggle
        } else {
            header.style.boxShadow = 'var(--shadow-sm)';
            header.style.height = 'var(--header-height)';
        }
    });

    // Search Toggle
    const searchWrapper = document.querySelector('.hprt-nav-hprt-nav-modal-search-container');
    const searchInput = document.querySelector('.hprt-nav-search-input');
    const searchCloseBtn = document.querySelector('.hprt-nav-search-close');

    function toggleSearch() {
        searchBtn.classList.toggle('active');
        searchWrapper.classList.toggle('active');

        if (searchWrapper.classList.contains('active')) {
            searchBtn.style.color = 'var(--primary-color)';
            setTimeout(() => {
                searchInput.focus();
            }, 100); // Slight delay for transition
        } else {
            searchBtn.style.color = '';
            searchInput.blur();
        }
    }

    function closeSearch() {
        searchBtn.classList.remove('active');
        searchWrapper.classList.remove('active');
        searchBtn.style.color = '';
    }

    searchBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleSearch();
    });

    if (searchCloseBtn) {
        searchCloseBtn.addEventListener('click', closeSearch);
    }

    // Close on click outside
    document.addEventListener('click', (e) => {
        // If search is active and click is outside header and search box
        if (searchWrapper.classList.contains('active')) {
            if (!searchWrapper.contains(e.target) && !searchBtn.contains(e.target)) {
                closeSearch();
            }
        }
    });

    // Close on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && searchWrapper.classList.contains('active')) {
            closeSearch();
        }
    });


    // Language Modal Logic
    const langBtns = document.querySelectorAll('.hprt-nav-lang-btn, .hprt-nav-mob-lang-trigger');
    const langModal = document.getElementById('hprt-nav-lang-modal');
    const closeModal = document.querySelector('.hprt-nav-close-modal');
    const langOptions = document.querySelectorAll('.hprt-nav-lang-option');
    const langSearch = document.querySelector('.hprt-nav-lang-input');

    // Open Modal
    langBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault(); // Prevent default anchor behavior if it's a link
            e.stopPropagation(); // Prevent immediate close trigger
            langModal.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
            if (langSearch) langSearch.focus();
        });
    });

    // Close Modal Function
    function hideModal() {
        langModal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Close on X button
    closeModal.addEventListener('click', hideModal);

    // Close on Outside Click
    langModal.addEventListener('click', (e) => {
        if (e.target === langModal || e.target.classList.contains('hprt-nav-hprt-nav-lang-modal-wrap')) {
            hideModal();
        }
    });

    // Close on Escape Key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && langModal.classList.contains('active')) {
            hideModal();
        }
    });

    // Language Selection (Visual Only)
    langOptions.forEach(option => {
        option.addEventListener('click', () => {
            // Remove active class from all
            langOptions.forEach(opt => opt.classList.remove('active'));
            // Add active to clicked
            option.classList.add('active');

            // Optional: Update button text or close modal
            // const selectedLang = option.textContent;
            // langBtn.querySelector('span').textContent = selectedLang.substring(0, 2).toUpperCase();

            // Close modal after selection (interaction feel)
            setTimeout(hideModal, 200);
        });
    });

    // Search Functionality
    if (langSearch) {
        langSearch.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            langOptions.forEach(option => {
                const langName = option.textContent.toLowerCase();
                if (langName.includes(searchTerm)) {
                    option.style.display = 'block';
                } else {
                    option.style.display = 'none';
                }
            });
        });
    }

    // Solutions Tabs Logic
    const solTabs = document.querySelectorAll('.hprt-nav-sol-tab');
    const solPanels = document.querySelectorAll('.hprt-nav-sol-panel');

    solTabs.forEach(tab => {
        tab.addEventListener('mouseenter', () => {
            // 1. Remove active from all tabs
            solTabs.forEach(t => t.classList.remove('active'));
            // 2. Add active to current tab
            tab.classList.add('active');

            // 3. Hide all panels
            solPanels.forEach(panel => panel.classList.remove('active'));

            // 4. Show target panel
            const targetId = tab.getAttribute('data-target');
            const targetPanel = document.getElementById(targetId);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }
        });
    });

    // --- Mobile Menu Logic ---
    const mobileProductToggle = document.querySelector('.hprt-nav-product-toggle');
    const mobileMenuToggle = document.querySelector('.hprt-nav-menu-toggle');
    const productDrawer = document.querySelector('.hprt-nav-drawer-product');
    const menuDrawer = document.querySelector('.hprt-nav-drawer-menu');
    const drawerOverlay = document.querySelector('.hprt-nav-overlay');
    const productCloseBtn = document.querySelector('.hprt-nav-close-product');
    const menuCloseBtn = document.querySelector('.hprt-nav-close-menu');

    function openDrawer(drawer) {
        if (!drawer) return;
        drawer.classList.add('active');
        if (drawerOverlay) drawerOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeAllDrawers() {
        if (productDrawer) productDrawer.classList.remove('active');
        if (menuDrawer) menuDrawer.classList.remove('active');
        if (drawerOverlay) drawerOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (mobileProductToggle) {
        mobileProductToggle.addEventListener('click', () => {
            closeAllDrawers(); // Ensure others are closed
            openDrawer(productDrawer);
        });
    }

    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
            closeAllDrawers(); // Ensure others are closed
            openDrawer(menuDrawer);
        });
    }

    if (productCloseBtn) productCloseBtn.addEventListener('click', closeAllDrawers);
    if (menuCloseBtn) menuCloseBtn.addEventListener('click', closeAllDrawers);
    if (drawerOverlay) drawerOverlay.addEventListener('click', closeAllDrawers);

    // Accordion Logic
    const accordionHeaders = document.querySelectorAll('.hprt-nav-acc-header');

    accordionHeaders.forEach(header => {
        header.addEventListener('click', (e) => {
            e.stopPropagation(); // Stop bubbling to prevent parent triggers if nested
            
            const body = header.nextElementSibling;
            const isOpen = header.classList.contains('active');

            // Toggle current
            header.classList.toggle('active');

            if (!isOpen) {
                // Opening
                body.style.maxHeight = body.scrollHeight + "px";
                
                // If nested, we need to update parent's max-height to accommodate new child height
                let parentBody = header.closest('.hprt-nav-acc-body');
                if (parentBody) {
                    // Method: Reset parent max-height to "none" temporarily or increase it
                    // Easiest robust way for nested accordions:
                    // If we are opening a child, the parent is already open (visible).
                    // Its max-height is currently fixed at some pixel value.
                    // We simply add the child's scrollHeight to the parent's current max-height style.
                    // BUT, if we have multiple levels, we need to go up the chain.
                    
                    let current = header;
                    while (current) {
                        let parentB = current.closest('.hprt-nav-acc-body');
                        if (parentB) {
                            // If parent has a max-height set (it should if it's open), increase it
                            if (parentB.style.maxHeight && parentB.style.maxHeight !== 'none') {
                                const currentHeight = parseInt(parentB.style.maxHeight);
                                parentB.style.maxHeight = (currentHeight + body.scrollHeight) + "px";
                            }
                            // Move current pointer up to find next parent
                            current = parentB.parentElement; 
                        } else {
                            break;
                        }
                    }
                }
            } else {
                // Closing
                body.style.maxHeight = null;
                
                // Note: We don't necessarily need to shrink the parent immediately, 
                // but if we don't, there will be empty space.
                // However, 'max-height' just limits height. If content shrinks, it just takes less space 
                // unless height is explicitly set. But here we set max-height.
                // So the parent will stay at the large max-height, but the content will shrink.
                // This is visually fine (no empty white space generated because the parent container shrinks to fit content 
                // as long as it's not 'height', but 'max-height' only limits the maximum).
                // WAIT: If max-height is 1000px and content is 500px, it shows 500px.
                // So we don't strictly need to reduce parent max-height on close.
            }
        });
    });
});
