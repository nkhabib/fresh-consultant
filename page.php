<?php
/**
 * Standard Page Template
 *
 * @package Fresh_Consultant
 */

get_header();
?>

<main class="fc-generic-page">
	<div class="fc-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article class="fc-generic-article">
				<h1 class="fc-detail-title"><?php the_title(); ?></h1>
				<div class="fc-prose">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php
get_footer();
