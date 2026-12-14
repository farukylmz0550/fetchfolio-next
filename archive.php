<?php
/**
 * Archive template: category, tag, author, and date archives.
 *
 * @package fetchfolio-next
 */

get_header();
?>
<main class="terminal-body" id="main">
	<div class="terminal-prompt">
		<span class="prompt">$</span>
		<span class="cmd">ls blog/ --filter="<?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?>"</span>
		<span class="cursor" aria-hidden="true"></span>
	</div>

	<?php the_archive_description( '<div class="archive-description ff-content">', '</div>' ); ?>

	<?php if ( have_posts() ) : ?>
		<div class="blog-list">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'post' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="blog-empty"><?php esc_html_e( 'No posts found.', 'fetchfolio-next' ); ?></p>
	<?php endif; ?>

	<a class="back-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">&lt; cd ~</a>
</main>
<?php get_footer(); ?>
