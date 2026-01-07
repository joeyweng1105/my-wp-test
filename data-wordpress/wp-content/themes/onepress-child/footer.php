<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package OnePress
 */

$hide_footer = false;
$page_id     = get_the_ID();

if ( is_page() ) {
    $hide_footer = get_post_meta( $page_id, '_hide_footer', true );
}

if ( onepress_is_wc_active() ) {
    if ( is_shop() ) {
        $page_id     = wc_get_page_id( 'shop' );
        $hide_footer = get_post_meta( $page_id, '_hide_footer', true );
    }
}

if ( ! $hide_footer ) {
    ?>
    <footer id="colophon" class="site-footer" role="contentinfo">
        <?php
        /**
         * @since 2.0.0
         * @see onepress_footer_widgets
         * @see onepress_footer_connect
         */
        do_action( 'onepress_before_site_info' );
        $onepress_btt_disable = sanitize_text_field( get_theme_mod( 'onepress_btt_disable' ) );
        ?>

        <div class="site-info">
            <div class="container">
                <?php if ( isset($onepress_btt_disable) && $onepress_btt_disable != '1' ) : ?>
                    <div class="btt">
                        <a class="back-to-top" href="#page" title="<?php echo esc_attr__( 'Back To Top', 'onepress' ); ?>">
                            <i class="fa fa-angle-double-up wow flash" data-wow-duration="2s"></i>
                        </a>
                    </div>
                <?php endif; ?>

                <div class="custom-footer-text" style="text-align: center; padding: 10px 0;">
                    我的名字是翁家蔚testtesttest
                </div>
                
                <?php 
                /**
                 * 原本的版權資訊已經被註解掉
                 * do_action( 'onepress_footer_site_info' ); 
                 */
                ?>
            </div>
        </div>
    </footer>
<?php } ?>

<a href="https://line.me/R/ti/p/@039nbeqb" target="_blank" class="floating-icon-line" id="line-float-icon">
    <img src="https://homewindowfashion.life/wp-content/uploads/2025/05/Line-Icon-Circle-248.png" alt="LINE" style="width: 50px; height: 50px;">
</a>

<style>
.floating-icon-line {
    position: fixed;
    bottom: 40px;
    right: 30px;
    z-index: 9999;
    cursor: pointer;
    display: none; 
    transition: transform 0.3s ease; /* 讓放大效果更平滑 */
}
.floating-icon-line:hover {
    transform: scale(1.1);
}
.show-line-icon {
    display: block !important; /* 強制顯示 */
}
</style>

<script>
window.onscroll = function() {
    var icon = document.getElementById('line-float-icon');
    if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
        icon.classList.add('show-line-icon');
    } else {
        icon.classList.remove('show-line-icon');
    }
};
</script>

<?php
/**
 * Hooked: onepress_site_footer
 * @see onepress_site_footer
 */
do_action( 'onepress_site_end' );
?>
</div><?php do_action( 'onepress_after_site_end' ); ?>
<?php wp_footer(); ?>

</body>
</html>