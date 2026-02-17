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

</div>

<?php get_footer(); ?>
