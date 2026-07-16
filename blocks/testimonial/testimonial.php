<?php
/**
 * Testimonial Block Template
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Load ACF fields
$quote = get_field('quote');
$author = get_field('author');
$role = get_field('role');
$image = get_field('image');
$background_color = get_field('background_color');
$text_color = get_field('text_color');

// Build dynamic styles with Tailwind approach
$styles = '';
if ($background_color) {
    $styles .= 'background-color: ' . esc_attr($background_color) . ';';
}
if ($text_color) {
    $styles .= 'color: ' . esc_attr($text_color) . ';';
}

// Build class names - with proper fallbacks for $block
$wrapper_classes = 'testimonial-block p-8 rounded-lg my-6';

// Check if $block exists and is an array before accessing
if (isset($block) && is_array($block)) {
    if (!empty($block['className'])) {
        $wrapper_classes .= ' ' . $block['className'];
    }
    if (!empty($block['align'])) {
        $wrapper_classes .= ' align' . $block['align'];
    }
    
    // Generate unique ID
    $id = 'testimonial-' . $block['id'];
    if (!empty($block['anchor'])) {
        $id = $block['anchor'];
    }
} else {
    // Fallback ID if $block is not available
    $id = 'testimonial-' . uniqid();
}

// If you want to use the other passed variables (optional)
// $content = isset($content) ? $content : '';
// $is_preview = isset($is_preview) ? $is_preview : false;
// $post_id = isset($post_id) ? $post_id : get_the_ID();
?>

<div>
    <div class="flex gap-6 items-start max-w-3xl mx-auto">
        <?php if ($image) : ?>
            <div class="flex-shrink-0 w-24">
                <?php echo wp_get_attachment_image(
                    $image, 
                    'medium', 
                    false, 
                    array(
                        'class' => 'rounded-full w-24 h-24 object-cover'
                    )
                ); ?>
            </div>
        <?php endif; ?>
        
        <div class="flex-1">
            <?php if ($quote) : ?>
                <blockquote class="text-lg italic mb-4 leading-relaxed">
                    <?php echo wp_kses_post($quote); ?>
                </blockquote>
            <?php endif; ?>
            
            <div class="mt-2">
                <?php if ($author) : ?>
                    <cite class="font-bold not-italic text-base block">
                        <?php echo esc_html($author); ?>
                    </cite>
                <?php endif; ?>
                
                <?php if ($role) : ?>
                    <span class="text-sm opacity-80 block mt-1">
                        <?php echo esc_html($role); ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>