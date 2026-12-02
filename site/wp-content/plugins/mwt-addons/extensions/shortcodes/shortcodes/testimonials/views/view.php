<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$id = uniqid( 'testimonials-' );

?>

<?php if ( ! empty( $atts['title'] ) ): ?>
    <h3 class="fw-testimonials-title text-center"><?php echo esc_html( $atts['title'] ); ?></h3>
<?php endif;

switch ( $atts['layout'] ) :
	case '2':
?>
    <div class="owl-carousel testimonials2"
         data-responsive-lg="1"
         data-responsive-md="1"
         data-responsive-sm="1"
         data-responsive-xs="1"
         data-center="false"
         data-loop="true"
         data-autoplay="false"
         data-nav="false"
         data-dots="true">
        <?php foreach ( $atts['testimonials'] as $testimonial ): ?>
            <div class="quote-item">
                <div class="quote-image">
                    <?php
                    $author_image_url = ! empty( $testimonial['author_avatar']['url'] )
                        ? $testimonial['author_avatar']['url']
                        : fw_get_framework_directory_uri( '/static/img/no-image.png' );
                    ?>
                    <img src="<?php echo esc_attr( $author_image_url ); ?>"
                         alt="<?php echo esc_attr( $testimonial['author_name'] ); ?>"/>
                </div>
                <?php if ( ! empty( $testimonial['author_name'] ) ) : ?>
                    <div class="quote-name">
                        <?php echo esc_html( $testimonial['author_name'] ); ?>
                    </div>
                <?php endif; ?>
                <div class="quote-content">
                    <?php if ( ! empty( $testimonial['content'] ) ) : ?>
                        <p>
                            <?php echo esc_html( $testimonial['content'] ); ?>
                        </p>
                    <?php endif; ?>
                    <?php if ( ! empty( $testimonial['author_date'] ) ) : ?>
                        <cite class="color-main"><?php echo esc_html( $testimonial['author_date'] ); ?></cite>
                    <?php endif; ?>
               </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php
//2
    break;
    case '3':
?>
    <div class="owl-carousel testimonials3 top-right-nav"
         data-responsive-lg="2"
         data-responsive-md="2"
         data-responsive-sm="2"
         data-responsive-xs="1"
         data-center="false"
         data-loop="true"
         data-autoplay="false"
         data-nav="true"
         data-dots="false"
         data-nav-speed="500"
    >
        <?php foreach ( $atts['testimonials'] as $testimonial ): ?>
            <div class="quote-item">
                <div class="top-quote">
                    <div class="top-quote-content">
                        <div class="quote-image">
                            <?php
                            $author_image_url = ! empty( $testimonial['author_avatar']['url'] )
                                ? $testimonial['author_avatar']['url']
                                : fw_get_framework_directory_uri( '/static/img/no-image.png' );
                            ?>
                            <img src="<?php echo esc_attr( $author_image_url ); ?>"
                                 alt="<?php echo esc_attr( $testimonial['author_name'] ); ?>"/>
                        </div>
                        <div class="top-quote-block">
                              <?php if ( ! empty( $testimonial['author_name'] ) ) : ?>
                                <h6 class="quote-name">
                                    <?php echo esc_html( $testimonial['author_name'] ); ?>
                                </h6>
                            <?php endif; ?>
	                        <?php if ( ! empty( $testimonial['author_position'] ) ) : ?>
                                <p class="quote-position">
                                    <?php echo esc_html( $testimonial['author_position'] ); ?>
                                    <?php if ( ! empty( $testimonial['author_date'] ) ) : ?>
                                        , <span class="color-dark"><?php echo esc_html( $testimonial['author_date'] ); ?></span>
                                    <?php endif; ?>
                                </p>
	                        <?php endif; ?>
                        </div>
                    </div>
                </div>
                 <div class="bottom-quote">
                      <?php if ( ! empty( $testimonial['content'] ) ) : ?>
                          <p>
                            <?php echo esc_html( $testimonial['content'] ); ?>
                        </p>
                      <?php endif; ?>
                     <div class="bottom-quote-block">
                         <?php if ( ! empty( $testimonial['author_name'] ) ) : ?>
                             <h6 class="quote-name">
                                <?php echo esc_html( $testimonial['author_name'] ); ?>
                            </h6>
                         <?php endif; ?>
	                     <?php if ( ! empty( $testimonial['author_position'] ) ) : ?>
                             <p class="quote-position">
                                <?php echo esc_html( $testimonial['author_position'] ); ?>
	                             <?php if ( ! empty( $testimonial['author_date'] ) ) : ?>
                                     , <span class="color-dark"><?php echo esc_html( $testimonial['author_date'] ); ?></span>
	                             <?php endif; ?>
                            </p>
	                     <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php
//3
    break;
	default:
?>
    <div class="row">
        <div class="col-lg-6">
            <div class="owl-carousel sync1 testimonials-image"
                 data-responsive-lg="3"
                 data-responsive-md="3"
                 data-responsive-sm="3"
                 data-responsive-xs="2"
                 data-center="false"
                 data-loop="true"
                 data-autoplay="false"
                 data-margin="30"
                 data-nav="false"
                 data-dots="true">
                <?php foreach ( $atts['testimonials'] as $testimonial ): ?>
                    <div class="quote-item">
                        <div class="quote-image">
                            <?php
                            $author_image_url = ! empty( $testimonial['author_avatar']['url'] )
	                            ? $testimonial['author_avatar']['url']
	                            : fw_get_framework_directory_uri( '/static/img/no-image.png' );
                            ?>
                            <img src="<?php echo esc_attr( $author_image_url ); ?>"
                                 alt="<?php echo esc_attr( $testimonial['author_name'] ); ?>"/>
                        </div>
	                    <?php if ( ! empty( $testimonial['author_name'] ) ) : ?>
                            <span class="quote-name">
                                <?php echo esc_html( $testimonial['author_name'] ); ?>
                            </span>
	                    <?php endif; ?>
                    </div>
                <?php endforeach; ?>
    
            </div>
        </div>
        <div class="col-lg-6">
            <div class="owl-carousel sync2 testimonials-content"
                 data-nav="false"
                 data-margin="0"
                 data-loop="true"
                 data-draggable="false"
                 data-responsive-lg="1"
                 data-responsive-md="1"
                 data-responsive-sm="1"
                 data-responsive-xs="1">
    
                <?php foreach ( $atts['testimonials'] as $testimonial ): ?>
                    <blockquote>
		                <?php if ( ! empty( $testimonial['content'] ) ) : ?>
                            <p>
                                <?php echo esc_html( $testimonial['content'] ); ?>
                            </p>
		                <?php endif; ?>
		                <?php if ( ! empty( $testimonial['author_date'] ) ) : ?>
                            <cite class="color-main"><?php echo esc_html( $testimonial['author_date'] ); ?></cite>
		                <?php endif; ?>
                   </blockquote>
                <?php endforeach; ?>
    
            </div>
        </div>
    </div>
		<?php
		break;
endswitch;