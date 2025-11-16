<?php get_header(); ?>

<div class="content-container error-404-container">
    <div class="error-404-content">
        <h1 class="page-title">404</h1>
        <h2>Page Not Found</h2>
        <p>The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="back-home-btn">Go Back Home</a>
    </div>
</div>

<?php get_footer(); ?>
