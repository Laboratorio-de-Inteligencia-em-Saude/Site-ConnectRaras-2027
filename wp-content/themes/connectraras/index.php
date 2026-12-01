<?php
get_header();

$link_inscricao = cr_config( 'inscricao_url', '#inscricao' );
$logo_id = get_theme_mod( 'custom_logo' );

// Cartoes de vidro das laterais (numeros do flyer)
$cartoes_esquerda = array(
	array(
		'valor' => 'Mais de 13 milhões',
		'texto' => 'de brasileiros convivem com doenças raras',
		'cor'   => 'text-roxo',
	),
	array(
		'valor' => 'Cerca de 70%',
		'texto' => 'das doenças raras afetam crianças',
		'cor'   => 'text-rosa',
	),
);

$cartoes_direita = array(
	array(
		'valor' => '+6.000',
		'texto' => 'doenças raras conhecidas',
		'cor'   => 'text-azul',
	),
	array(
		'valor' => '5 anos',
		'texto' => 'é o tempo médio para o diagnóstico',
		'cor'   => 'text-roxo',
	),
);

$desenhar_cartao = static function ( $cartao ) {
	?>
	<div class="rounded-2xl border border-roxo/20 bg-superficie/60 p-5 text-center shadow-lg shadow-roxo/10 backdrop-blur lg:text-left">
		<p class="<?php echo esc_attr( $cartao['cor'] ); ?> text-2xl font-extrabold leading-tight">
			<?php cr_e( $cartao['valor'] ); ?>
		</p>
		<p class="mt-1 text-sm"><?php cr_e( $cartao['texto'] ); ?></p>
	</div>
	<?php
};
?>
<main>
<section id="inicio" class="relative min-h-screen overflow-hidden bg-linear-to-b from-ciano/30 via-fundo to-roxo/20 px-6 pt-28 pb-16 dark:from-azul/30 dark:to-roxo/30">
	<!-- Bolhas decorativas (como no flyer) -->
	<div aria-hidden="true" class="pointer-events-none absolute -top-10 -left-10 h-64 w-64 rounded-full bg-ciano/30 blur-3xl"></div>
	<div aria-hidden="true" class="pointer-events-none absolute top-1/3 -right-16 h-72 w-72 rounded-full bg-rosa/20 blur-3xl"></div>
	<div aria-hidden="true" class="pointer-events-none absolute bottom-0 left-1/4 h-60 w-60 rounded-full bg-roxo/20 blur-3xl"></div>

	<div class="relative mx-auto grid max-w-6xl items-center gap-10 lg:grid-cols-[1fr_1.8fr_1fr]">

		<!-- Cartoes da esquerda -->
		<div class="order-2 grid grid-cols-2 gap-4 lg:order-1 lg:grid-cols-1">
			<?php foreach ( $cartoes_esquerda as $cartao ) : ?>
				<?php $desenhar_cartao( $cartao ); ?>
			<?php endforeach; ?>
		</div>

		<!-- Centro: titulo, data e botoes -->
		<div class="order-1 text-center lg:order-2">
			<span class="inline-flex items-center gap-2 rounded-full border border-roxo/30 bg-superficie/60 px-4 py-1.5 text-xs font-semibold tracking-wide backdrop-blur">
				<span class="h-2 w-2 rounded-full bg-verde"></span>
				<?php cr_e( 'Congresso 100% online' ); ?>
			</span>

			<?php if ( $logo_id ) : ?>
				<h1 class="mt-6">
					<?php
					echo wp_get_attachment_image(
						$logo_id,
						'full',
						false,
						array(
							'class' => 'mx-auto h-auto w-full max-w-xl',
							'alt'   => 'Connect Raras 2027',
						)
					);
					?>
				</h1>
			<?php else : ?>
				<h1 class="mx-auto mt-6 w-fit bg-linear-to-r from-rosa via-roxo to-azul bg-clip-text text-5xl leading-none font-extrabold text-transparent sm:text-6xl xl:text-7xl">
					CONNECT RARAS
				</h1>
				<p class="mt-4 font-light tracking-[0.3em]">2027</p>
			<?php endif; ?>

			<p class="mx-auto mt-6 max-w-xl text-lg">
				<?php cr_e( 'Conectando saberes: inovação, pesquisa e cuidado multiprofissional' ); ?>
			</p>

			<div class="mx-auto mt-6 inline-flex flex-col items-center gap-1 rounded-2xl border border-roxo/20 bg-superficie/60 px-6 py-3 backdrop-blur">
				<span class="font-bold text-roxo"><?php cr_e( '5, 6 e 7 de abril de 2027' ); ?></span>
				<span class="text-sm"><?php cr_e( 'A partir das 19h, ao vivo pelo YouTube' ); ?></span>
			</div>

			<div class="mt-8 flex flex-wrap items-center justify-center gap-4">
				<a
					href="<?php echo esc_url( $link_inscricao ); ?>"
					class="rounded-full bg-azul px-7 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-roxo"
				>
					<?php cr_e( 'Inscrição' ); ?>
				</a>
				<a
					href="#programacao"
					class="rounded-full border border-azul px-7 py-3 text-sm font-semibold text-azul transition hover:bg-azul hover:text-white dark:border-ciano dark:text-ciano dark:hover:bg-ciano dark:hover:text-[#14122b]"
				>
					<?php cr_e( 'Programação' ); ?>
				</a>
			</div>
		</div>

		<!-- Cartoes da direita -->
		<div class="order-3 grid grid-cols-2 gap-4 lg:grid-cols-1">
			<?php foreach ( $cartoes_direita as $cartao ) : ?>
				<?php $desenhar_cartao( $cartao ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/parceiros' ); ?>
</main>

<?php
get_footer();