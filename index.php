<?php
/**
 * The main template file (fallback)
 * 
 * @package AutomationPro
 */

get_header();
?>

<main class="section">
    <div class="container-custom">
        
        <?php if (have_posts()) : ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('floating-card group'); ?>>
                        
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="mb-4 overflow-hidden rounded-lg">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('autopro-thumbnail', array('class' => 'w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300')); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <header class="mb-3">
                            <h2 class="text-xl font-semibold text-ai-gray-50 hover:text-ai-blue transition-colors">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            <div class="text-ai-gray-400 text-sm mt-1">
                                <?php echo get_the_date(); ?>
                            </div>
                        </header>
                        
                        <div class="text-ai-gray-300 mb-4">
                            <?php the_excerpt(); ?>
                        </div>
                        
                        <a href="<?php the_permalink(); ?>" class="text-ai-blue hover:text-ai-blue-light font-medium inline-flex items-center space-x-1">
                            <span>Read more</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                        
                    </article>
                    
                <?php endwhile; ?>
                
            </div>
            
            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                <?php
                the_posts_pagination(array(
                    'mid_size' => 2,
                    'prev_text' => __('&larr; Previous', 'automation-pro'),
                    'next_text' => __('Next &rarr;', 'automation-pro'),
                    'class' => 'pagination',
                ));
                ?>
            </div>
            
        <?php else : ?>
            
            <div class="floating-card text-center py-12">
                <h2 class="heading-md mb-4">Nothing Found</h2>
                <p class="text-ai-gray-400 mb-6">Sorry, no posts matched your criteria.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primary">
                    Back to Home
                </a>
            </div>
            
        <?php endif; ?>
        
    </div>
</main>

<?php get_footer(); ?>
