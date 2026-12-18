<?php
/**
 * Blog post entry used in lists (blog, archives).
 *
 * The markup follows the stored blog list layout:
 * - cards:   bordered card with meta, title, excerpt and read link
 * - table:   one terminal row per post (date, title, marker)
 * - compact: inline title with date and author
 *
 * @package fetchfolio-next
 */

$ffn_layout = ffn_blog_layout();
?>
<?php if ( 'table' === $ffn_layout ) : ?>
	<article <?php post_class( 'blog-row' ); ?>>
		<time class="blog-row-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
		<h2 class="blog-row-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<span class="blog-row-mark" aria-hidden="true">&gt;</span>
	</article>
<?php elseif ( 'compact' === $ffn_layout ) : ?>
	<article <?php post_class( 'blog-line' ); ?>>
		<h2 class="blog-line-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<span class="blog-line-meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
			· <?php the_author_posts_link(); ?>
		</span>
	</article>
<?php else : ?>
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
<?php endif; ?>
