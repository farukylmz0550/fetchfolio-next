<?php
/**
 * Blog post card used in lists (blog, archives, search).
 *
 * @package fetchfolio-next
 */
?>
<article <?php post_class( 'blog-card' ); ?>>
	<div class="blog-meta">
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
		<span class="blog-author"> · <?php the_author_posts_link(); ?></span>
	</div>
	<h2 class="blog-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<?php if ( has_excerpt() ) : ?>
		<p class="blog-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
	<?php endif; ?>
	<a class="blog-read" href="<?php the_permalink(); ?>"><?php esc_html_e( 'read post', 'fetchfolio-next' ); ?> &gt;</a>
</article>
