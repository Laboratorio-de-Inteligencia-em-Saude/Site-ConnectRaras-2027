<?php
/**
 * Secao "Palestrantes": le os palestrantes cadastrados no painel.
 */

$palestrantes = get_posts(
	array(
		'post_type'   => 'palestrante',
		'numberposts' => -1,
		'orderby'     => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	)
);

$em_ingles = function_exists( 'pll_current_language' ) && 'en' === pll_current_language();
?>

<section id="palestrantes" class="scroll-mt-20 px-6 py-20">
	<div class="mx-auto max-w-6xl">
		<h2 class="text-center text-3xl font-extrabold md:text-4xl"><?php cr_e( 'Palestrantes' ); ?></h2>

		<?php if ( empty( $palestrantes ) ) : ?>
			<p class="mx-auto mt-6 max-w-xl text-center text-lg opacity-80">
				<?php cr_e( 'Em breve, os palestrantes do congresso serão divulgados aqui.' ); ?>
			</p>
		<?php else : ?>
			<ul class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
				<?php foreach ( $palestrantes as $palestrante ) : ?>
					<?php
					$id          = $palestrante->ID;
					$instituicao = get_post_meta( $id, '_crc_instituicao', true );
					$palestra    = get_post_meta( $id, $em_ingles ? '_crc_palestra_en' : '_crc_palestra_pt', true );
					$bio         = get_post_meta( $id, $em_ingles ? '_crc_bio_en' : '_crc_bio_pt', true );
					$dia         = get_post_meta( $id, '_crc_dia', true );
					$horario     = get_post_meta( $id, '_crc_horario', true );
					$url         = get_post_meta( $id, '_crc_url', true );

					// Se faltar o texto em ingles, usa o portugues.
					if ( ! $palestra ) {
						$palestra = get_post_meta( $id, '_crc_palestra_pt', true );
					}
					if ( ! $bio ) {
						$bio = get_post_meta( $id, '_crc_bio_pt', true );
					}

					$quando = '';
					if ( $dia ) {
						$quando = $em_ingles ? 'April ' . $dia : $dia . ' de abril';
					}
					if ( $horario ) {
						$quando .= ( $quando ? ' · ' : '' ) . $horario;
					}

					$foto_html = get_the_post_thumbnail(
						$id,
						'medium',
						array(
							'class' => 'h-32 w-32 rounded-full object-cover ring-4 ring-roxo/20',
							'alt'   => $palestrante->post_title,
						)
					);
					if ( ! $foto_html ) {
						$inicial   = mb_strtoupper( mb_substr( $palestrante->post_title, 0, 1 ) );
						$foto_html = '<span class="flex h-32 w-32 items-center justify-center rounded-full bg-linear-to-br from-rosa via-roxo to-azul text-4xl font-extrabold text-white">' . esc_html( $inicial ) . '</span>';
					}
					?>
					<li class="flex flex-col items-center rounded-3xl border border-roxo/15 bg-superficie p-6 text-center shadow-lg shadow-roxo/10">
						<?php echo $foto_html; ?>

						<h3 class="mt-4 text-xl font-bold"><?php echo esc_html( $palestrante->post_title ); ?></h3>

						<?php if ( $instituicao ) : ?>
							<p class="text-sm opacity-70"><?php echo esc_html( $instituicao ); ?></p>
						<?php endif; ?>

						<?php if ( $quando ) : ?>
							<p class="mt-3 inline-block rounded-full bg-roxo/10 px-3 py-1 text-xs font-semibold text-roxo">
								<?php echo esc_html( $quando ); ?>
							</p>
						<?php endif; ?>

						<?php if ( $palestra ) : ?>
							<p class="mt-3 font-semibold text-azul"><?php echo esc_html( $palestra ); ?></p>
						<?php endif; ?>

						<?php if ( $bio ) : ?>
							<p class="mt-2 text-sm opacity-80"><?php echo esc_html( $bio ); ?></p>
						<?php endif; ?>

						<?php if ( $url ) : ?>
							<a
								href="<?php echo esc_url( $url ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								class="mt-4 text-sm font-semibold text-azul transition hover:text-roxo"
							>
								<?php cr_e( 'Ver perfil' ); ?> →
							</a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>