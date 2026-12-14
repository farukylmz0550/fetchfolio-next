<?php
/**
 * Single blog post template.
 *
 * @package fetchfolio-next
 */

get_header();
?>
<main class="terminal-body" id="main">
	<div class="terminal-prompt">
		<span class="prompt">$</span>
		<span class="cmd">cat blog/<?php echo esc_html( get_post_field( 'post_name', get_queried_object_id() ) ); ?>.md</span>
		<span class="cursor" aria-hidden="true"></span>
	</div>

	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="content" class="ff-content">
			<h1><?php the_title(); ?></h1>
			<p class="post-meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<span class="post-author"> · <?php the_author_posts_link(); ?></span>
			</p>
			<?php the_content(); ?>
		</article>

		<?php
		if ( ffn_comments_enabled() ) {
			comments_template();
		}
		?>

		<a class="back-link" href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ); ?>">&lt; cd blog</a>
		<?php
	endwhile;
	?>
</main>
<?php get_footer(); ?>
