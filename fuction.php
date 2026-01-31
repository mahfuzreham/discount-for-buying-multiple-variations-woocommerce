// 2️⃣ Apply 200 BDT discount if multiple variations in cart
add_action('woocommerce_cart_calculate_fees', 'apply_multiple_variation_discount');
function apply_multiple_variation_discount( $cart ) {
    if ( is_admin() && ! defined('DOING_AJAX') ) return;

    $variation_count = 0;

    foreach ( $cart->get_cart() as $cart_item ) {
        if ( $cart_item['variation_id'] > 0 ) {
            $variation_count++;
        }
    }

    if ( $variation_count > 1 ) { // more than one variation
        $discount = 200; // BDT
        $cart->add_fee( 'একাধিক প্রোডাক্ট ডিসকাউন্ট', -$discount );

        // Optional: display notice on checkout
        if ( ! wc_has_notice( 'You got 200 BDT discount for buying multiple variations!', 'success' ) ) {
            wc_add_notice( 'You got 200 BDT discount for buying multiple variations!', 'success' );
        }
    }
}
