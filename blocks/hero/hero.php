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

<section id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($wrapper_classes); ?>" style="<?php echo esc_attr($styles); ?>">
    <div class="grid grid-cols-1 lg:grid-cols-2 items-center">
        <div class="flex align-center min-h-full md:order-1 lg:h-[400px]">
            <?php if ($image) : ?>
                <?php echo wp_get_attachment_image($image, 'large', false, array(
                    'class' => 'object-cover sm:aspect-2/1',
                    'alt' => esc_attr($heading ?: 'Hero image'),
                )); ?>
            <?php endif; ?>
        </div>
        <div class="flex flex-col h-fit justify-center px-4 py-8 lg:p-16 items-center text-center lg:items-start lg:text-left gap-8">
            <?php if ($heading) : ?>
                <h1>
                    <?php echo esc_html($heading); ?>
                </h1>
            <?php endif; ?>

            <?php if ($description) : ?>
                <div class="text-gray-700">
                    <?php echo $description; ?>
                </div>
            <?php endif; ?>

            <?php if ($button_text && $button_url) : ?>
                <div class="inline-block bg-primary text-white font-bold px-16 py-3 hover:bg-primary-dark transition-colors duration-200">
                    <a href="<?php echo esc_url($button_url); ?>">
                        <?php echo esc_html($button_text); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>