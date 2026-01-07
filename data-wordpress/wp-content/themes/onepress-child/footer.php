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
    <section class="clinic-footer-section" style="background: #f9f9f9; padding: 40px 0;">
    <div class="container" style="display: flex; flex-wrap: wrap; gap: 30px;">
        
        <div class="clinic-info" style="flex: 1; min-width: 300px;">
            <h3 style="color: #0056b3;">牙醫診所</h3>
            <p><strong>地址：</strong> 這裡貼上診所完整地址<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3679.797067948034!2d120.3320792!3d22.7357829!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x346e0fbc4d9e1657%3A0x8b9bcf4feaa18fc6!2z5ou-5YKi56qX6aO-5qWg5qKT5bqXKOW7uuitsOmgkOe0hCkgLSDnqpfnsL7oqILoo70gfCDmpaDmopPnqpfnsL4gfCDpq5jpm4TnqpfnsL4gfCDou5_ku7bphY3nva4gfCDmnKjlnLDmnb8!5e0!3m2!1szh-TW!2stw!4v1767773209271!5m2!1szh-TW!2stw" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></p>
            <p><strong>電話：</strong> 02-1234-5678</p>
            <p><strong>門診時間：</strong> 09:00 - 21:00 (週日公休)</p>
            
        </div>

        <div class="clinic-calendar" style="width: 100%; max-width: 1200px; margin: 30px auto; padding: 0 15px;">
    <h3 style="text-align: center; color: #0056b3;">醫師排班與公告</h3>
    <div class="calendar-wrapper">
       <!-- Google Calendar Appointment Scheduling begin -->
<iframe src="https://calendar.google.com/calendar/appointments/schedules/AcZssZ0hIF8ig74E2UsJa101a4wTfkWJH-gdhAtguhFjzFLad-RKpvumR9fffhwNgEU5kYld1XU1jA8y?gv=true" style="border: 0" width="100%" height="600" frameborder="0"></iframe>
<!-- end Google Calendar Appointment Scheduling -->
    </div>
</div>

    </div>
</section>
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