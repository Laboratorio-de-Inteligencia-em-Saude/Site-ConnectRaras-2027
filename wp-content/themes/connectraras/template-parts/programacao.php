<?php
/**
 * Secao "Programacao": sessoes cadastradas no painel, em abas por dia.
 */

$em_ingles = function_exists( 'pll_current_language' ) && 'en' === pll_current_language();

$dias = array(
	'5' => array( 'Segunda-feira', 'Monday' ),
	'6' => array( 'Terça-feira', 'Tuesday' ),
	'7' => array( 'Quarta-feira', 'Wednesday' ),
);

$tipos = array(
	'abertura'     => array( 'Abertura', 'Opening', 'bg-azul/10 text-azul' ),
	'palestra'     => array( 'Palestra', 'Talk', 'bg-roxo/10 text-roxo' ),
	'mesa'         => array( 'Mesa-redonda', 'Panel', 'bg-rosa/10 text-rosa' ),
	'intervalo'    => array( 'Intervalo', 'Break', 'bg-tinta/10 text-tinta' ),
	'encerramento' => array( 'Encerramento', 'Closing', 'bg-verde/20 text-tinta' ),
);

$sessoes_por_dia = array();
$total_sessoes   = 0;

foreach ( array_keys( $dias ) as $numero_dia ) {
	$lista = get_posts(
		array(
			'post_type'   => 'sessao',
			'numberposts' => -1,
			'meta_key'    => '_crc_inicio',
			'orderby'     => array(
				'meta_value' => 'ASC',
				'title'      => 'ASC',
			),
			'meta_query'  => array(
				array(
					'key'   => '_crc_dia',
					'value' => $numero_dia,
				),
			),
		)
	);

	$sessoes_por_dia[ $numero_dia ] = $lista;
	$total_sessoes                 += count( $lista );
}

$classe_aba_ativa   = 'bg-azul text-white';
$classe_aba_inativa = 'bg-superficie text-tinta';
?>

<section id="programacao" class="scroll-mt-20 bg-roxo/5 px-6 py-20 dark:bg-roxo/10">
	<div class="mx-auto max-w-4xl">
		<h2 class="text-center text-3xl font-extrabold md:text-4xl"><?php cr_e( 'Programação' ); ?></h2>

		<?php if ( 0 === $total_sessoes ) : ?>
			<p class="mx-auto mt-6 max-w-xl text-center text-lg opacity-80">
				<?php cr_e( 'Em breve, a programação do congresso será divulgada aqui.' ); ?>
			</p>
		<?php else : ?>
			<p class="mt-3 text-center text-sm opacity-70"><?php cr_e( 'Horários de Brasília' ); ?></p>

			<div class="mt-8 flex flex-wrap justify-center gap-3" role="tablist">
				<?php $primeiro = true; ?>
				<?php foreach ( $dias as $numero_dia => $nome_dia ) : ?>
					<button
						type="button"
						role="tab"
						data-dia-tab="<?php echo esc_attr( $numero_dia ); ?>"
						aria-selected="<?php echo $primeiro ? 'true' : 'false'; ?>"
						class="rounded-2xl border border-roxo/20 px-6 py-3 text-center font-semibold shadow-md shadow-roxo/10 transition <?php echo esc_attr( $primeiro ? $classe_aba_ativa : $classe_aba_inativa ); ?>"
					>
						<span class="block text-lg">
							<?php echo esc_html( $em_ingles ? 'April ' . $numero_dia : $numero_dia . ' de abril' ); ?>
						</span>
						<span class="block text-xs font-normal opacity-80">
							<?php echo esc_html( $em_ingles ? $nome_dia[1] : $nome_dia[0] ); ?>
						</span>
					</button>
					<?php $primeiro = false; ?>
				<?php endforeach; ?>
			</div>

			<?php $primeiro = true; ?>
			<?php foreach ( $dias as $numero_dia => $nome_dia ) : ?>
				<div data-dia-painel="<?php echo esc_attr( $numero_dia ); ?>" class="mt-10" <?php echo $primeiro ? '' : 'hidden'; ?>>
					<?php if ( empty( $sessoes_por_dia[ $numero_dia ] ) ) : ?>
						<p class="text-center opacity-80"><?php cr_e( 'A programação deste dia será divulgada em breve.' ); ?></p>
					<?php else : ?>
						<ol class="space-y-4">
							<?php foreach ( $sessoes_por_dia[ $numero_dia ] as $sessao ) : ?>
								<?php
								$id        = $sessao->ID;
								$inicio    = get_post_meta( $id, '_crc_inicio', true );
								$fim       = get_post_meta( $id, '_crc_fim', true );
								$tipo      = get_post_meta( $id, '_crc_tipo', true );
								$titulo_en = get_post_meta( $id, '_crc_titulo_en', true );
								$ids_pal   = array_map( 'absint', (array) get_post_meta( $id, '_crc_palestrantes', true ) );
								$texto_pal = get_post_meta( $id, '_crc_palestrantes_texto', true );

								if ( ! isset( $tipos[ $tipo ] ) ) {
									$tipo = 'palestra';
								}
								$rotulo_tipo  = $em_ingles ? $tipos[ $tipo ][1] : $tipos[ $tipo ][0];
								$classe_tipo  = $tipos[ $tipo ][2];
								$titulo       = ( $em_ingles && $titulo_en ) ? $titulo_en : $sessao->post_title;
								$horario      = $inicio ? $inicio . ( $fim ? ' – ' . $fim : '' ) : '';
								$eh_intervalo = ( 'intervalo' === $tipo );

								$convidados = array();
								foreach ( $ids_pal as $id_pal ) {
									$post_pal = get_post( $id_pal );
									if ( ! $post_pal || 'publish' !== $post_pal->post_status ) {
										continue;
									}
									$convidados[] = array(
										'nome' => $post_pal->post_title,
										'foto' => get_the_post_thumbnail(
											$id_pal,
											'thumbnail',
											array(
												'class' => 'h-9 w-9 rounded-full object-cover',
												'alt'   => '',
											)
										),
									);
								}
								if ( $texto_pal ) {
									foreach ( array_filter( array_map( 'trim', explode( ',', $texto_pal ) ) ) as $nome_livre ) {
										$convidados[] = array(
											'nome' => $nome_livre,
											'foto' => '',
										);
									}
								}
								?>
								<li class="grid gap-2 sm:grid-cols-[9rem_1fr] sm:gap-6 <?php echo $eh_intervalo ? 'opacity-70' : ''; ?>">
									<p class="font-bold text-roxo sm:pt-5 sm:text-right"><?php echo esc_html( $horario ); ?></p>

									<div class="<?php echo $eh_intervalo ? 'rounded-2xl border border-dashed border-roxo/20 px-5 py-3' : 'rounded-2xl border border-roxo/15 bg-superficie p-5 shadow-lg shadow-roxo/10'; ?>">
										<span class="inline-block rounded-full px-3 py-1 text-xs font-semibold <?php echo esc_attr( $classe_tipo ); ?>">
											<?php echo esc_html( $rotulo_tipo ); ?>
										</span>

										<h3 class="mt-2 text-lg font-bold"><?php echo esc_html( $titulo ); ?></h3>

										<?php if ( ! empty( $convidados ) ) : ?>
											<ul class="mt-3 flex flex-wrap gap-x-5 gap-y-2">
												<?php foreach ( $convidados as $convidado ) : ?>
													<li class="flex items-center gap-2 text-sm font-semibold">
														<?php echo $convidado['foto']; ?>
														<span><?php echo esc_html( $convidado['nome'] ); ?></span>
													</li>
												<?php endforeach; ?>
											</ul>
										<?php endif; ?>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>
				</div>
				<?php $primeiro = false; ?>
			<?php endforeach; ?>

			<script>
				document.querySelectorAll('[data-dia-tab]').forEach(function (botao) {
					botao.addEventListener('click', function () {
						var alvo = botao.getAttribute('data-dia-tab');

						document.querySelectorAll('[data-dia-tab]').forEach(function (aba) {
							var ativa = aba === botao;
							aba.setAttribute('aria-selected', ativa ? 'true' : 'false');
							aba.classList.toggle('bg-azul', ativa);
							aba.classList.toggle('text-white', ativa);
							aba.classList.toggle('bg-superficie', !ativa);
							aba.classList.toggle('text-tinta', !ativa);
						});

						document.querySelectorAll('[data-dia-painel]').forEach(function (painel) {
							painel.hidden = painel.getAttribute('data-dia-painel') !== alvo;
						});
					});
				});
			</script>
		<?php endif; ?>
	</div>
</section>