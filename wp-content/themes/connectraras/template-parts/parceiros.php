<?php
/**
 * Secao "Iniciativa e apoio": le os parceiros cadastrados no painel.
 */

$grupos = array(
	'iniciativa' => 'Iniciativa',
	'apoio'      => 'Apoio',
	'parceiro'   => 'Parceiros',
);

$parceiros_por_grupo = array();
$total_parceiros     = 0;

foreach ( array_keys( $grupos ) as $slug_grupo ) {
	$lista = get_posts(
		array(
			'post_type'   => 'parceiro',
			'numberposts' => -1,
			'lang'        => '',
			'orderby'     => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'tax_query'   => array(
				array(
					'taxonomy' => 'grupo_parceiro',
					'field'    => 'slug',
					'terms'    => $slug_grupo,
				),
			),
		)
	);

	$parceiros_por_grupo[ $slug_grupo ] = $lista;
	$total_parceiros                   += count( $lista );
}
?>

<section id="parceiros" class="scroll-mt-20 bg-linear-to-b from-fundo to-ciano/20 px-6 py-20 dark:to-azul/20">
	<div class="mx-auto max-w-6xl text-center">
		<h2 class="text-3xl font-extrabold md:text-4xl"><?php cr_e( 'Iniciativa e apoio' ); ?></h2>

		<?php if ( 0 === $total_parceiros ) : ?>
			<p class="mx-auto mt-6 max-w-xl text-lg opacity-80">
				<?php cr_e( 'Em breve, os parceiros do congresso serão divulgados aqui.' ); ?>
			</p>
		<?php else : ?>
			<?php foreach ( $grupos as $slug_grupo => $titulo_grupo ) : ?>
				<?php
				$lista = $parceiros_por_grupo[ $slug_grupo ];
				if ( empty( $lista ) ) {
					continue;
				}
				?>
				<div class="mt-12">
					<h3 class="text-sm font-semibold tracking-[0.3em] text-roxo uppercase">
						<?php cr_e( $titulo_grupo ); ?>
					</h3>
					<ul class="mt-6 flex flex-wrap items-center justify-center gap-6">
						<?php foreach ( $lista as $parceiro ) : ?>
							<?php
							$url_parceiro = get_post_meta( $parceiro->ID, '_crc_url', true );
							$logo_html    = get_the_post_thumbnail(
								$parceiro->ID,
								'medium',
								array(
									'class' => 'h-16 w-auto max-w-44 object-contain',
									'alt'   => $parceiro->post_title,
								)
							);
							if ( ! $logo_html ) {
								$logo_html = '<span class="text-sm font-semibold text-[#2d2a4a]">' . esc_html( $parceiro->post_title ) . '</span>';
							}
							$classe_cartao = 'flex items-center justify-center rounded-2xl bg-white p-4 shadow-lg shadow-roxo/10 ring-1 ring-roxo/10';
							?>
							<li>
								<?php if ( $url_parceiro ) : ?>
									<a
										href="<?php echo esc_url( $url_parceiro ); ?>"
										target="_blank"
										rel="noopener noreferrer"
										title="<?php echo esc_attr( $parceiro->post_title ); ?>"
										class="<?php echo esc_attr( $classe_cartao ); ?> transition hover:-translate-y-1"
									>
										<?php echo $logo_html; ?>
									</a>
								<?php else : ?>
									<div class="<?php echo esc_attr( $classe_cartao ); ?>">
										<?php echo $logo_html; ?>
									</div>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</section>