<?php
/**
 * Elementor Tabbed Gallery Widget
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Elementor_Tabbed_Gallery_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name
     */
    public function get_name() {
        return 'tabbed_gallery';
    }

    /**
     * Get widget title
     */
    public function get_title() {
        return __( 'Tabbed Gallery', 'elementor-tabbed-gallery' );
    }

    /**
     * Get widget icon
     */
    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    /**
     * Get widget categories
     */
    public function get_categories() {
        return [ 'general' ];
    }

    /**
     * Get widget keywords
     */
    public function get_keywords() {
        return [ 'gallery', 'tabs', 'images', 'menu', 'tabbed' ];
    }

    /**
     * Register widget controls
     */
    protected function register_controls() {

        // Content Tab - Tabs Section
        $this->start_controls_section(
            'section_tabs',
            [
                'label' => __( 'Tabs', 'elementor-tabbed-gallery' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'tab_title',
            [
                'label' => __( 'Tab Title', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Tab Title', 'elementor-tabbed-gallery' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'tab_gallery',
            [
                'label' => __( 'Add Images', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::GALLERY,
                'default' => [],
                'show_label' => false,
            ]
        );

        $this->add_control(
            'tabs',
            [
                'label' => __( 'Tabs Items', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tab_title' => __( 'Day Menu', 'elementor-tabbed-gallery' ),
                    ],
                    [
                        'tab_title' => __( 'Classic Menu', 'elementor-tabbed-gallery' ),
                    ],
                ],
                'title_field' => '{{{ tab_title }}}',
            ]
        );

        $this->end_controls_section();

        // Content Tab - Gallery Settings
        $this->start_controls_section(
            'section_gallery_settings',
            [
                'label' => __( 'Gallery Settings', 'elementor-tabbed-gallery' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label' => __( 'Columns', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'tablet_default' => '2',
                'mobile_default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'selectors' => [
                    '{{WRAPPER}} .etg-gallery-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->add_responsive_control(
            'gap',
            [
                'label' => __( 'Gap', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 15,
                ],
                'selectors' => [
                    '{{WRAPPER}} .etg-gallery-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'enable_lightbox',
            [
                'label' => __( 'Enable Lightbox', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'elementor-tabbed-gallery' ),
                'label_off' => __( 'No', 'elementor-tabbed-gallery' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Style Tab - Tab Style
        $this->start_controls_section(
            'section_tab_style',
            [
                'label' => __( 'Tabs', 'elementor-tabbed-gallery' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'tabs_alignment',
            [
                'label' => __( 'Tabs Alignment', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => __( 'Left', 'elementor-tabbed-gallery' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __( 'Center', 'elementor-tabbed-gallery' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'flex-end' => [
                        'title' => __( 'Right', 'elementor-tabbed-gallery' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                    'space-between' => [
                        'title' => __( 'Justified', 'elementor-tabbed-gallery' ),
                        'icon' => 'eicon-text-align-justify',
                    ],
                ],
                'default' => 'flex-start',
                'selectors' => [
                    '{{WRAPPER}} .etg-tabs-container' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tabs_container_padding',
            [
                'label' => __( 'Tabs Container Padding', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .etg-tabs-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_spacing',
            [
                'label' => __( 'Spacing Between Tabs', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .etg-tab-button' => 'margin-right: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .etg-tab-button:last-child' => 'margin-right: 0;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'tab_typography',
                'selector' => '{{WRAPPER}} .etg-tab-button',
            ]
        );

        $this->add_responsive_control(
            'tab_padding',
            [
                'label' => __( 'Padding', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => 12,
                    'right' => 30,
                    'bottom' => 12,
                    'left' => 30,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .etg-tab-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'tab_border_radius',
            [
                'label' => __( 'Border Radius', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 50,
                ],
                'selectors' => [
                    '{{WRAPPER}} .etg-tab-button' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'tabs_style' );

        // Normal State
        $this->start_controls_tab(
            'tab_style_normal',
            [
                'label' => __( 'Normal', 'elementor-tabbed-gallery' ),
            ]
        );

        $this->add_control(
            'tab_color',
            [
                'label' => __( 'Text Color', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#D4A047',
                'selectors' => [
                    '{{WRAPPER}} .etg-tab-button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_background_color',
            [
                'label' => __( 'Background Color', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'transparent',
                'selectors' => [
                    '{{WRAPPER}} .etg-tab-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'tab_border',
                'selector' => '{{WRAPPER}} .etg-tab-button',
                'fields_options' => [
                    'border' => [
                        'default' => 'solid',
                    ],
                    'width' => [
                        'default' => [
                            'top' => 2,
                            'right' => 2,
                            'bottom' => 2,
                            'left' => 2,
                        ],
                    ],
                    'color' => [
                        'default' => '#D4A047',
                    ],
                ],
            ]
        );

        $this->end_controls_tab();

        // Active State
        $this->start_controls_tab(
            'tab_style_active',
            [
                'label' => __( 'Active', 'elementor-tabbed-gallery' ),
            ]
        );

        $this->add_control(
            'tab_active_color',
            [
                'label' => __( 'Text Color', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#FFFFFF',
                'selectors' => [
                    '{{WRAPPER}} .etg-tab-button.active' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_active_background_color',
            [
                'label' => __( 'Background Color', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#D4A047',
                'selectors' => [
                    '{{WRAPPER}} .etg-tab-button.active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'tab_active_border',
                'selector' => '{{WRAPPER}} .etg-tab-button.active',
                'fields_options' => [
                    'border' => [
                        'default' => 'solid',
                    ],
                    'width' => [
                        'default' => [
                            'top' => 2,
                            'right' => 2,
                            'bottom' => 2,
                            'left' => 2,
                        ],
                    ],
                    'color' => [
                        'default' => '#D4A047',
                    ],
                ],
            ]
        );

        $this->end_controls_tab();

        // Hover State
        $this->start_controls_tab(
            'tab_style_hover',
            [
                'label' => __( 'Hover', 'elementor-tabbed-gallery' ),
            ]
        );

        $this->add_control(
            'tab_hover_color',
            [
                'label' => __( 'Text Color', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .etg-tab-button:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_hover_background_color',
            [
                'label' => __( 'Background Color', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .etg-tab-button:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'tab_hover_border_color',
            [
                'label' => __( 'Border Color', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .etg-tab-button:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        // Style Tab - Gallery Style
        $this->start_controls_section(
            'section_gallery_style',
            [
                'label' => __( 'Gallery', 'elementor-tabbed-gallery' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'gallery_margin_top',
            [
                'label' => __( 'Spacing from Tabs', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 30,
                ],
                'selectors' => [
                    '{{WRAPPER}} .etg-gallery-container' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_border_radius',
            [
                'label' => __( 'Image Border Radius', 'elementor-tabbed-gallery' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .etg-gallery-item img' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'image_box_shadow',
                'selector' => '{{WRAPPER}} .etg-gallery-item img',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['tabs'] ) ) {
            return;
        }

        $lightbox_enabled = $settings['enable_lightbox'] === 'yes';
        ?>
        <div class="elementor-tabbed-gallery-widget">
            <div class="etg-tabs-container">
                <?php foreach ( $settings['tabs'] as $index => $tab ) : ?>
                    <button class="etg-tab-button <?php echo $index === 0 ? 'active' : ''; ?>"
                            data-tab="tab-<?php echo esc_attr( $index ); ?>">
                        <?php echo esc_html( $tab['tab_title'] ); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="etg-gallery-container">
                <?php foreach ( $settings['tabs'] as $index => $tab ) : ?>
                    <div class="etg-gallery-content <?php echo $index === 0 ? 'active' : ''; ?>"
                         id="tab-<?php echo esc_attr( $index ); ?>">
                        <?php if ( ! empty( $tab['tab_gallery'] ) ) : ?>
                            <div class="etg-gallery-grid">
                                <?php foreach ( $tab['tab_gallery'] as $image ) : ?>
                                    <div class="etg-gallery-item">
                                        <?php if ( $lightbox_enabled ) : ?>
                                            <a href="<?php echo esc_url( $image['url'] ); ?>"
                                               data-elementor-open-lightbox="yes"
                                               data-elementor-lightbox-slideshow="gallery-<?php echo esc_attr( $index ); ?>">
                                                <img src="<?php echo esc_url( $image['url'] ); ?>"
                                                     alt="<?php echo esc_attr( \Elementor\Control_Media::get_image_alt( $image ) ); ?>">
                                            </a>
                                        <?php else : ?>
                                            <img src="<?php echo esc_url( $image['url'] ); ?>"
                                                 alt="<?php echo esc_attr( \Elementor\Control_Media::get_image_alt( $image ) ); ?>">
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }

    /**
     * Render widget output in the editor
     */
    protected function content_template() {
        ?>
        <#
        if ( settings.tabs.length ) {
            var lightboxEnabled = settings.enable_lightbox === 'yes';
            #>
            <div class="elementor-tabbed-gallery-widget">
                <div class="etg-tabs-container">
                    <# _.each( settings.tabs, function( tab, index ) { #>
                        <button class="etg-tab-button <# if ( index === 0 ) { #>active<# } #>"
                                data-tab="tab-{{{ index }}}">
                            {{{ tab.tab_title }}}
                        </button>
                    <# }); #>
                </div>

                <div class="etg-gallery-container">
                    <# _.each( settings.tabs, function( tab, index ) { #>
                        <div class="etg-gallery-content <# if ( index === 0 ) { #>active<# } #>"
                             id="tab-{{{ index }}}">
                            <# if ( tab.tab_gallery && tab.tab_gallery.length ) { #>
                                <div class="etg-gallery-grid">
                                    <# _.each( tab.tab_gallery, function( image ) { #>
                                        <div class="etg-gallery-item">
                                            <# if ( lightboxEnabled ) { #>
                                                <a href="{{{ image.url }}}"
                                                   data-elementor-open-lightbox="yes"
                                                   data-elementor-lightbox-slideshow="gallery-{{{ index }}}">
                                                    <img src="{{{ image.url }}}" alt="">
                                                </a>
                                            <# } else { #>
                                                <img src="{{{ image.url }}}" alt="">
                                            <# } #>
                                        </div>
                                    <# }); #>
                                </div>
                            <# } #>
                        </div>
                    <# }); #>
                </div>
            </div>
            <#
        }
        #>
        <?php
    }
}
