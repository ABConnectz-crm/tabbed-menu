/**
 * Elementor Tabbed Gallery Widget JavaScript
 * Handles tab switching, mobile swipe, and gallery functionality
 */

(function ($) {
    'use strict';

    /**
     * Tabbed Gallery Handler
     */
    class TabbedGalleryHandler {
        constructor($widget) {
            this.$widget = $widget;
            this.$tabsContainer = $widget.find('.etg-tabs-container');
            this.$tabButtons = $widget.find('.etg-tab-button');
            this.$galleryContents = $widget.find('.etg-gallery-content');

            this.init();
        }

        init() {
            this.bindEvents();
            this.initMobileSwipe();
            this.centerActiveTab();
        }

        /**
         * Bind click events to tabs
         */
        bindEvents() {
            this.$tabButtons.on('click', (e) => {
                e.preventDefault();
                const $button = $(e.currentTarget);
                const tabId = $button.data('tab');

                this.switchTab(tabId, $button);
            });
        }

        /**
         * Switch to selected tab
         */
        switchTab(tabId, $button) {
            // Remove active class from all tabs and contents
            this.$tabButtons.removeClass('active');
            this.$galleryContents.removeClass('active');

            // Add active class to selected tab and content
            $button.addClass('active');
            this.$widget.find(`#${tabId}`).addClass('active');

            // Center active tab on mobile
            this.centerActiveTab($button);

            // Refresh lightbox if Elementor lightbox is available
            this.refreshLightbox();
        }

        /**
         * Center active tab in mobile view
         */
        centerActiveTab($activeButton) {
            const $button = $activeButton || this.$tabButtons.filter('.active');

            if ($button.length && this.$tabsContainer.length) {
                const container = this.$tabsContainer[0];
                const button = $button[0];

                if (container && button) {
                    const containerWidth = container.offsetWidth;
                    const buttonLeft = button.offsetLeft;
                    const buttonWidth = button.offsetWidth;

                    // Calculate scroll position to center the button
                    const scrollPosition = buttonLeft - (containerWidth / 2) + (buttonWidth / 2);

                    // Smooth scroll to center
                    this.$tabsContainer.animate({
                        scrollLeft: scrollPosition
                    }, 300);
                }
            }
        }

        /**
         * Initialize mobile swipe functionality
         */
        initMobileSwipe() {
            if (!this.$tabsContainer.length) return;

            const container = this.$tabsContainer[0];
            let isDown = false;
            let startX;
            let scrollLeft;

            // Mouse down event
            this.$tabsContainer.on('mousedown', (e) => {
                isDown = true;
                this.$tabsContainer.addClass('dragging');
                startX = e.pageX - container.offsetLeft;
                scrollLeft = container.scrollLeft;
            });

            // Mouse leave event
            this.$tabsContainer.on('mouseleave', () => {
                isDown = false;
                this.$tabsContainer.removeClass('dragging');
            });

            // Mouse up event
            this.$tabsContainer.on('mouseup', () => {
                isDown = false;
                this.$tabsContainer.removeClass('dragging');
            });

            // Mouse move event
            this.$tabsContainer.on('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - container.offsetLeft;
                const walk = (x - startX) * 2;
                container.scrollLeft = scrollLeft - walk;
            });

            // Touch events for mobile
            let touchStartX = 0;
            let touchScrollLeft = 0;

            this.$tabsContainer.on('touchstart', (e) => {
                touchStartX = e.touches[0].pageX;
                touchScrollLeft = container.scrollLeft;
            });

            this.$tabsContainer.on('touchmove', (e) => {
                const touchX = e.touches[0].pageX;
                const walk = (touchStartX - touchX);
                container.scrollLeft = touchScrollLeft + walk;
            });
        }

        /**
         * Refresh Elementor lightbox
         */
        refreshLightbox() {
            if (typeof elementorFrontend !== 'undefined' && elementorFrontend.utils && elementorFrontend.utils.lightbox) {
                // Re-initialize lightbox for newly visible gallery items
                const activeGallery = this.$widget.find('.etg-gallery-content.active');
                const lightboxLinks = activeGallery.find('a[data-elementor-open-lightbox="yes"]');

                if (lightboxLinks.length) {
                    elementorFrontend.utils.lightbox.createLightbox(lightboxLinks);
                }
            }
        }
    }

    /**
     * Initialize widget on Elementor frontend
     */
    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/tabbed_gallery.default', function ($scope) {
            new TabbedGalleryHandler($scope.find('.elementor-tabbed-gallery-widget'));
        });
    });

    /**
     * Initialize for non-Elementor pages (if widget is used outside Elementor)
     */
    $(document).ready(function () {
        // Only initialize if not in Elementor editor or frontend
        if (typeof elementorFrontend === 'undefined') {
            $('.elementor-tabbed-gallery-widget').each(function () {
                new TabbedGalleryHandler($(this));
            });
        }
    });

    /**
     * Refresh on window resize for responsive adjustments
     */
    let resizeTimer;
    $(window).on('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            $('.elementor-tabbed-gallery-widget').each(function () {
                const handler = new TabbedGalleryHandler($(this));
                handler.centerActiveTab();
            });
        }, 250);
    });

})(jQuery);
