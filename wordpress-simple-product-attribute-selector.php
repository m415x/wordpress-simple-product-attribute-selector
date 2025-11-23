<?php
/**
 * Plugin Name: Código8 - Selector de atributos en productos simples
 * Plugin URI: https://codigo8.com/download/selector-de-atributos-en-productos-simples-de-woocommerce/
 * Description: Agrega un selector dinámico de atributos visibles (ej. Sabor) a productos simples en WooCommerce, manteniendo un único precio. 
 * Version: 1.0.0
 * Author: Código8
 * Author URI: https://codigo8.com
 * License: GPL2
 * Text Domain: codigo8-simple-product-attribute-selector
 * Domain Path: /languages
 */

// Seguridad: bloqueamos acceso directo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Mostrar dropdowns de atributos visibles en productos simples
 */
add_action( 'woocommerce_before_add_to_cart_button', 'codigo8_selector_atributos' );
function codigo8_selector_atributos() {
    global $product;

    if ( $product->is_type( 'simple' ) ) {
        $atributos = $product->get_attributes();

        if ( ! empty( $atributos ) ) {
            foreach ( $atributos as $slug => $atributo ) {
                if ( $atributo->get_visible() ) {
                    $label   = wc_attribute_label( $atributo->get_name() );
                    $options = $atributo->get_options();

                    echo '<div class="codigo8-atributo">';
                    echo '<label for="attr_' . esc_attr( $slug ) . '">Elegí ' . esc_html( $label ) . ':</label>';
                    echo '<select name="custom_attr[' . esc_attr( $slug ) . ']" id="attr_' . esc_attr( $slug ) . '" required>';
                    echo '<option value="">-- Seleccionar --</option>';

                    foreach ( $options as $opcion ) {
                        // Si es taxonomía (ej: pa_sabor)
                        if ( taxonomy_exists( $atributo->get_name() ) ) {
                            $term  = get_term( $opcion );
                            $valor = $term ? $term->name : $opcion;
                        } else {
                            $valor = $opcion;
                        }
                        echo '<option value="' . esc_attr( $valor ) . '">' . esc_html( $valor ) . '</option>';
                    }

                    echo '</select>';
                    echo '</div>';
                }
            }
        }
    }
}

/**
 * Guardar selección en carrito
 */
add_filter( 'woocommerce_add_cart_item_data', 'codigo8_guardar_atributo_en_carrito', 10, 2 );
function codigo8_guardar_atributo_en_carrito( $cart_item_data, $product_id ) {
    if ( isset($_POST['custom_attr']) && is_array($_POST['custom_attr']) ) {
        $cart_item_data['custom_attr'] = array_map( 'sanitize_text_field', $_POST['custom_attr'] );
    }
    return $cart_item_data;
}

/**
 * Mostrar atributos en carrito y checkout
 */
add_filter( 'woocommerce_get_item_data', 'codigo8_mostrar_atributo_en_carrito', 10, 2 );
function codigo8_mostrar_atributo_en_carrito( $item_data, $cart_item ) {
    if ( isset($cart_item['custom_attr']) && is_array($cart_item['custom_attr']) ) {
        foreach ( $cart_item['custom_attr'] as $slug => $valor ) {
            $label = wc_attribute_label( $slug );
            $item_data[] = array(
                'name'  => $label,
                'value' => $valor,
            );
        }
    }
    return $item_data;
}

/**
 * Guardar atributos en el pedido (visible en admin)
 */
add_action( 'woocommerce_checkout_create_order_line_item', 'codigo8_guardar_atributo_en_pedido', 10, 4 );
function codigo8_guardar_atributo_en_pedido( $item, $cart_item_key, $values, $order ) {
    if ( isset($values['custom_attr']) && is_array($values['custom_attr']) ) {
        foreach ( $values['custom_attr'] as $slug => $valor ) {
            $label = wc_attribute_label( $slug );
            $item->add_meta_data( $label, $valor, true );
        }
    }
}
