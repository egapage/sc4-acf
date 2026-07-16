<?php
/**
 * Hero Block Template
 */

$heading = get_field('heading');
$description = get_field('description');
$button_text = get_field('button_text');
$button_url = get_field('button_url');
$image = get_field('image');
$background_color = get_field('background_color');
$text_color = get_field('text_color');

$styles = '';
if ($background_color) {
    $styles .= 'background-color: ' . esc_attr($background_color) . ';';
}
if ($text_color) {
    $styles .= 'color: ' . esc_attr($text_color) . ';';
}

$wrapper_classes = 'hero-block';
if (isset($block) && is_array($block)) {
    if (!empty($block['className'])) {
        $wrapper_classes .= ' ' . $block['className'];
    }
    $id = !empty($block['anchor']) ? $block['anchor'] : 'hero-' . $block['id'];
} else {
    $id = 'hero-' . uniqid();
}
?>

<div id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($wrapper_classes); ?>" style="<?php echo esc_attr($styles); ?>">
    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[450px]">
        <div class="flex flex-col justify-center px-8 py-16 lg:px-16">
            <?php if ($heading) : ?>
                <h1 class="text-4xl lg:text-5xl font-black text-primary mb-6">
                    <?php echo esc_html($heading); ?>
                </h1>
            <?php endif; ?>

            <?php if ($description) : ?>
                <p class="text-lg text-gray-700 mb-8 leading-relaxed">
                    <?php echo wp_kses_post($description); ?>
                </p>
            <?php endif; ?>

            <?php if ($button_text && $button_url) : ?>
                <div>
                    <a href="<?php echo esc_url($button_url); ?>"
                       class="inline-block bg-primary text-white font-bold px-8 py-4 rounded-lg hover:bg-primary-dark transition-colors duration-200">
                        <?php echo esc_html($button_text); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="relative min-h-[300px] lg:min-h-full">
            <?php if ($image) : ?>
                <?php echo wp_get_attachment_image($image, 'large', false, array(
                    'class' => 'absolute inset-0 w-full h-full object-cover',
                    'alt' => esc_attr($heading ?: 'Hero image'),
                )); ?>
            <?php endif; ?>
        </div>
    </div>
</div>