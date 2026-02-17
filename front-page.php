<?php get_header(); ?>

<div class="container">

    <!-- Announcement -->
    <div class="announcement">
        <?php the_field('announcement_text'); ?>
    </div>

    <!-- Mobile Header -->
    <div class="mobile-header">
        <div class="menu-icon">☰</div>
        <div class="logo">SHOP.CO</div>
        <div class="header-icons">
            <span>🔍</span>
            <span>🛒</span>
            <span>👤</span>
        </div>
    </div>

    <!-- Hero Section -->
    <?php $hero_image = get_field('hero_image'); ?>

    <section class="hero">

        <div class="hero-text">
            <h1><?php the_field('hero_heading'); ?></h1>

            <p><?php the_field('hero_subheading'); ?></p>

            <a href="<?php the_field('hero_button_link'); ?>" class="hero-btn">
                SHOP NOW
            </a>

            <div class="hero-stats">
                <div>
                    <strong>200+</strong>
                    <span>International Brands</span>
                </div>

                <div>
                    <strong>2,000+</strong>
                    <span>High-Quality Products</span>
                </div>

                <div>
                    <strong>30,000+</strong>
                    <span>Happy Customers</span>
                </div>
            </div>
        </div>

        <?php if($hero_image): ?>
            <div class="hero-image">
                <img src="<?php echo $hero_image['url']; ?>" alt="">
            </div>
        <?php endif; ?>

    </section>


    <!-- Brand Section -->
<?php
$logos = array(
    get_field('brand_logo_1'),
    get_field('brand_logo_2'),
    get_field('brand_logo_3'),
    get_field('brand_logo_4'),
    get_field('brand_logo_5'),
);

$filtered_logos = array_filter($logos);
?>

<?php if($filtered_logos): ?>
<section class="brands">
    <div class="brands-wrapper">

        <?php foreach($filtered_logos as $logo): ?>
            <div class="brand-item">
                <img src="<?php echo $logo['url']; ?>" alt="">
            </div>
        <?php endforeach; ?>

    </div>
</section>
<?php endif; ?>



    <!-- New Arrivals Section -->
<section class="new-arrivals">

    <h2>NEW ARRIVALS</h2>

    <?php
    $category_id = get_field('select_collection');

    if($category_id):

        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 2,
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $category_id,
                ),
            ),
        );

    else:

        // fallback if nothing selected
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 2,
        );

    endif;

    $query = new WP_Query($args);

    if($query->have_posts()):
        echo '<div class="products-grid">';
        while($query->have_posts()): $query->the_post();
            global $product;
    ?>

            <div class="product-card">
                <?php the_post_thumbnail('medium'); ?>
                <h3><?php the_title(); ?></h3>

                <div class="price">
                    <?php echo $product->get_price_html(); ?>
                </div>
            </div>

    <?php
        endwhile;
        echo '</div>';
    endif;

    wp_reset_postdata();
    ?>

</section>



</div>

<?php get_footer(); ?>
