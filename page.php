<?php
/**
 * Single page template.
 *
 * @package fetchfolio-next
 */

get_header();
$ffn_slug = get_post_field( 'post_name', get_queried_object_id() );
?>
<main class="terminal-body" id="main">
	<div class="terminal-prompt">
		<span class="prompt">$</span>
		<span class="cmd">cat <?php echo esc_html( ( 'licenses' === $ffn_slug ? 'LICENSE' : $ffn_slug ) . '.md' ); ?></span>
		<span class="cursor" aria-hidden="true"></span>
	</div>

	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="content" class="ff-content">
			<?php the_content(); ?>
		</article>
		<?php
	endwhile;
	?>

	<a class="back-link" href="<?php echo esc_url( home_url( '/' ) ); ?>">&lt; cd ~</a>
</main>
<?php get_footer(); ?>
