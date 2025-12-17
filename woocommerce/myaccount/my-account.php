<?php
defined( 'ABSPATH' ) || exit;

get_header();

do_action( 'woocommerce_before_account_navigation' );
?>

<div class="custom-myaccount-wrapper">
    
    <div class="account-header">
        <h1 class="account-title">My Account</h1>
        <?php if ( is_user_logged_in() ) : ?>
            <div class="account-welcome">
                <?php 
                $current_user = wp_get_current_user();
                echo sprintf( esc_html__( 'Welcome, %s', 'woocommerce' ), esc_html( $current_user->display_name ) );
                ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ( is_user_logged_in() ) : ?>

        <div class="account-layout">
            
            <!-- Left: Navigation -->
            <nav class="account-navigation">
                <?php do_action( 'woocommerce_account_navigation' ); ?>
                
                <div class="account-logout">
                    <a href="<?php echo esc_url( wc_logout_url() ); ?>" class="logout-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        Sign Out
                    </a>
                </div>
            </nav>

            <!-- Right: Content -->
            <div class="account-content-wrapper">
                <div class="account-content">
                    <?php do_action( 'woocommerce_account_content' ); ?>
                </div>
            </div>

        </div>

    <?php else : ?>

        <div class="login-wrapper">
            <div class="login-container">
                <div class="login-header">
                    <h2>Sign In to Your Account</h2>
                    <p>Access your orders, saved addresses, and more</p>
                </div>
                
                <div class="login-form-wrapper">
                    <?php wc_get_template( 'myaccount/form-login.php' ); ?>
                </div>
                
                <div class="login-footer">
                    <p>New customer? <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) . '?action=register' ); ?>">Create an account</a></p>
                </div>
            </div>
        </div>

    <?php endif; ?>

</div>

<?php 
do_action( 'woocommerce_after_account_navigation' );
get_footer();