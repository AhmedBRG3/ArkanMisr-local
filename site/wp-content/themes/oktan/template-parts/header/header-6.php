<?php
/**
 * The template part for selected header
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$options = oktan_get_options();
$section = oktan_get_section_options( $options, 'header_' );

?>

<header class="page_header header-6 s-py-0 <?php echo esc_attr( $section['section_class'] ); ?>"
	<?php echo ( !empty( $section['section_id'] ) ) ? 'id="'. esc_attr( $section['section_id'] ) . '"' : ''; ?>
	<?php echo ( !empty( $section['section_background_image'] ) ) ? 'style="'. esc_attr( $section['section_background_image'] ) . '"' : ''; ?>
>
	<div class="container<?php echo esc_attr( $section['section_container_class_suffix'] ); ?>">
		<div class="row d-flex align-items-center">

			<div class="col-xl-2 col-md-4 col-9 light-pattern">
				<?php get_template_part( 'template-parts/logo/header-logo' ); ?>
			</div>
			<div class="col-xl-8 col-md-3 col-0">
                <div class="nav-wrap text-center">
                    <nav class="top-nav">
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'menu_class'     => 'sf-menu nav',
                            'container'      => 'ul'
                        ) );
                        ?>
                    </nav>
                </div>
			</div>
            <div class="col-2 col-md-5 col-xl-2">
                 <?php if ( is_active_sidebar( 'sidebar-side-header' ) ) { ?>
                     <ul class="top-includes">
                        <li class="special-menu">
                            <span class="toggle_menu toggle_menu_side header-slide toggle_menu_side_special"><span></span></span>
                        </li>
                    </ul>
                 <?php } ?>
            </div>
		</div>
	</div>
	<!-- header toggler -->
	<span class="toggle_menu"><span><?php echo esc_html('menu')?></span></span>
</header>

<?php if( is_active_sidebar( 'sidebar-side-header' ) ){ ?>
    <header class="page_header_side header_slide header-special header_side_right ls">
        <div class="scrollbar-macosx">
			<div class="side_header_inner">
				<p class="text-right mb-0 close-wrapper"><a href="javascript:void(0)">×</a></p>
				<?php dynamic_sidebar( 'sidebar-side-header' ); ?>
			</div>
		</div>
	</header>
<?php } ?>