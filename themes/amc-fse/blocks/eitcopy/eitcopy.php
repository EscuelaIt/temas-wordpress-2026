<?php
/**
 * Copyright block template.
 *
 * @package AMC
 */

$text_ini = ! empty( get_field( 'text_ini' ) ) ? get_field( 'text_ini' ) : '';
$show_ini = ! empty( get_field( 'show_ini' ) ) ? get_field( 'show_ini' ) : false;
$text_color = get_field( 'text_color' );

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'eitcopy';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $class_name .= ' align' . $block['align'];
}
if ( $text_color ) {
    $class_name .= ' has-custom-acf-color';
}

$wrapper_attributes = array(
    'class' => $class_name,
);
if ( $text_color ) {
    $wrapper_attributes['style'] = 'color: ' . esc_attr( $text_color ) . ';';
}

$wrapper_attributes = get_block_wrapper_attributes( $wrapper_attributes );

$current_year = date( 'Y' );

if ( $text_ini && $show_ini ) {
    $display_date = $text_ini . '–' . $current_year;
} else {
    $display_date = $current_year;
}
?>


<div <?php echo $wrapper_attributes; ?>>
    <p>© <?php echo esc_html( $display_date ); ?></p>
</div>