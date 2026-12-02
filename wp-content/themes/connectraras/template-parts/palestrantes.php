<?php
/**
 * Secao "Palestrantes": perfis cadastrados no painel.
 */

$palestrantes = get_posts(
	array(
		'post_type'   => 'palestrante',
		'numberposts' => -1,
		'orderby'     => 'title',
		'order'       => 'ASC',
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
					$bio         = get_post_meta( $id, $em_ingles ? '_crc_bio_en' : '_crc_bio_pt', true );
					$linkedin    = get_post_meta( $id, '_crc_linkedin', true );
					$lattes      = get_post_meta( $id, '_crc_lattes', true );

					// Se faltar o texto em ingles, usa o portugues.
					if ( ! $bio ) {
						$bio = get_post_meta( $id, '_crc_bio_pt', true );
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

					$links = array(
						'LinkedIn' => $linkedin,
						'Lattes'   => $lattes,
					);
					?>
					<li class="flex flex-col items-center rounded-3xl border border-roxo/15 bg-superficie p-6 text-center shadow-lg shadow-roxo/10">
						<?php echo $foto_html; ?>

						<h3 class="mt-4 text-xl font-bold"><?php echo esc_html( $palestrante->post_title ); ?></h3>

						<?php if ( $instituicao ) : ?>
							<p class="text-sm opacity-70"><?php echo esc_html( $instituicao ); ?></p>
						<?php endif; ?>

						<?php if ( $bio ) : ?>
							<p class="mt-3 text-sm opacity-80"><?php echo esc_html( $bio ); ?></p>
						<?php endif; ?>

						<?php if ( $linkedin || $lattes ) : ?>
							<div class="mt-4 flex flex-wrap justify-center gap-2">
								<?php foreach ( $links as $rotulo => $endereco ) : ?>
									<?php if ( $endereco ) : ?>
										<a
											href="<?php echo esc_url( $endereco ); ?>"
											target="_blank"
											rel="noopener noreferrer"
											class="rounded-full border border-azul/40 px-4 py-1.5 text-xs font-semibold text-azul transition hover:bg-azul hover:text-white"
										>
											<?php echo esc_html( $rotulo ); ?>
										</a>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>