<?php
/**
 * Cartoes "Nossas iniciativas": projetos do grupo, usados dentro do hero.
 */

$projetos = get_posts(
	array(
		'post_type'   => 'projeto',
		'numberposts' => -1,
		'orderby'     => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	)
);

if ( empty( $projetos ) ) {
	return;
}

$idioma_atual = function_exists( 'pll_current_language' ) ? pll_current_language() : 'pt';
?>

<div class="mt-14">
	<h2 class="text-center text-xs font-semibold tracking-[0.3em] text-roxo uppercase">
		<?php cr_e( 'Nossas iniciativas' ); ?>
	</h2>

	<ul class="mt-6 grid gap-4 text-left sm:grid-cols-2 lg:grid-cols-3">
		<?php foreach ( $projetos as $projeto ) : ?>
			<?php
			$url_projeto = get_post_meta( $projeto->ID, '_crc_url', true );
			$desc_pt     = get_post_meta( $projeto->ID, '_crc_desc_pt', true );
			$desc_en     = get_post_meta( $projeto->ID, '_crc_desc_en', true );
			$descricao   = ( 'en' === $idioma_atual && $desc_en ) ? $desc_en : $desc_pt;
			$logo_html   = get_the_post_thumbnail(
				$projeto->ID,
				'medium',
				array(
					'class' => 'h-10 w-auto max-w-28 object-contain',
					'alt'   => $projeto->post_title,
				)
			);
			?>
			<li class="flex flex-col rounded-2xl border border-roxo/15 bg-superficie/80 p-5 shadow-lg shadow-roxo/10">
				<?php if ( $logo_html ) : ?>
					<div class="mb-3 flex h-14 w-fit items-center rounded-xl bg-white px-3 ring-1 ring-roxo/10">
						<?php echo $logo_html; ?>
					</div>
				<?php endif; ?>

				<h3 class="text-lg font-bold"><?php echo esc_html( $projeto->post_title ); ?></h3>

				<?php if ( $descricao ) : ?>
					<p class="mt-1 text-sm opacity-80"><?php echo esc_html( $descricao ); ?></p>
				<?php endif; ?>

				<?php if ( $url_projeto ) : ?>
					<a
						href="<?php echo esc_url( $url_projeto ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						class="mt-4 text-sm font-semibold text-azul transition hover:text-roxo"
					>
						<?php cr_e( 'Conhecer' ); ?> →
					</a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>