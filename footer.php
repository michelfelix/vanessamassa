<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="social-bar">
    <a href="<?php echo esc_url( get_theme_mod( 'estetica_instagram' ) ); ?>" target="_blank" rel="noopener" aria-label="Instagram">
        <?php echo estetica_icon( 'instagram' ); ?>
    </a>
    <a href="https://wa.me/<?php echo esc_attr( get_theme_mod( 'estetica_whatsapp' ) ); ?>?text=Olá, gostaria de tirar uma dúvida." target="_blank" rel="noopener" aria-label="WhatsApp">
        <?php echo estetica_icon( 'whatsapp' ); ?>
    </a>
</div>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-brand"><?php bloginfo( 'name' ); ?></div>
                <p>Beleza, cuidado e atendimento personalizado para você.</p>
                <?php if ( estetica_crbm() ) : ?>
                    <p class="footer-credential">Dra. Vanessa Massa – Biomédica Esteta – <?php echo esc_html( estetica_crbm() ); ?></p>
                <?php endif; ?>
            </div>

            <div>
                <h2 class="footer-title">Navegação</h2>
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer',
                        'container'      => false,
                        'fallback_cb'    => 'estetica_footer_fallback_menu',
                        'menu_class'     => 'footer-list',
                    )
                );
                ?>
            </div>

            <div>
                <h2 class="footer-title">Posts recentes</h2>
                <ul class="footer-list">
                    <?php
                    $recent_posts = new WP_Query(
                        array(
                            'post_type'      => 'post',
                            'posts_per_page' => 3,
                            'post_status'    => 'publish',
                        )
                    );

                    if ( $recent_posts->have_posts() ) :
                        while ( $recent_posts->have_posts() ) :
                            $recent_posts->the_post();
                            ?>
                            <li>
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </li>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        ?>
                        <li>Nenhum post publicado ainda.</li>
                        <?php
                    endif;
                    ?>
                </ul>
            </div>

            <div>
                <h2 class="footer-title">Contato</h2>
                <?php if ( estetica_full_address() ) : ?>
                    <p><?php echo esc_html( estetica_full_address() ); ?></p>
                <?php endif; ?>

                <?php if ( estetica_phone_e164() ) : ?>
                    <p><a href="tel:<?php echo esc_attr( estetica_phone_e164() ); ?>"><?php echo esc_html( estetica_phone_display() ); ?></a></p>
                <?php endif; ?>

                <?php if ( estetica_directions_url() ) : ?>
                    <p><a href="<?php echo esc_url( estetica_directions_url() ); ?>" target="_blank" rel="noopener">Como chegar&nbsp;<?php echo estetica_icon( 'location' ); ?></a></p>
                <?php endif; ?>

                <?php if ( get_theme_mod( 'estetica_whatsapp' ) ) : ?>
                    <p><a href="https://wa.me/<?php echo esc_attr( get_theme_mod( 'estetica_whatsapp' ) ); ?>?text=Olá, gostaria de tirar uma dúvida." target="_blank" rel="noopener">WhatsApp&nbsp;<?php echo estetica_icon( 'whatsapp' ); ?></a></p>
                <?php endif; ?>

                <?php if ( get_theme_mod( 'estetica_instagram' ) ) : ?>
                    <p><a href="<?php echo esc_url( get_theme_mod( 'estetica_instagram' ) ); ?>" target="_blank" rel="noopener">Instagram&nbsp;<?php echo estetica_icon( 'instagram' ); ?></a></p>
                <?php endif; ?>

                <a class="button" href="<?php echo estetica_booking_url(); ?>" target="_blank" rel="noopener">
                    Agende sua consulta
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. Todos os direitos reservados.</span>
            <span>Desenvolvido por <a href="https://linkedin.com/in/michelfelixdias" target="_blank">Michel Felix Dias</a>.</span>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

<?php
function estetica_footer_fallback_menu() {
    ?>
    <ul class="footer-list">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Início</a></li>
        <li><a href="<?php echo esc_url( home_url( '/#sobre' ) ); ?>">Sobre</a></li>
        <li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">Blog</a></li>
        <li><a href="<?php echo estetica_booking_url(); ?>">Agende sua consulta</a></li>
    </ul>
    <?php
}
?>
