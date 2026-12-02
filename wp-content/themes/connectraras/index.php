<?php
/**
 * Pagina inicial.
 */

$link_inscricao = cr_config( 'inscricao_url', '#inscricao' );
$logo_id        = get_theme_mod( 'custom_logo' );

get_header();
?>

<main>
	<section id="inicio" class="relative overflow-hidden bg-linear-to-b from-ciano/30 via-fundo to-roxo/20 px-6 pt-28 pb-16 dark:from-azul/30 dark:to-roxo/30">
		<div class="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-ciano/30 blur-3xl dark:bg-azul/30"></div>
		<div class="pointer-events-none absolute -right-24 bottom-0 h-96 w-96 rounded-full bg-rosa/20 blur-3xl"></div>

		<div class="relative mx-auto max-w-4xl text-center">
			<span class="inline-flex items-center gap-2 rounded-full border border-roxo/20 bg-superficie/70 px-4 py-1.5 text-sm font-semibold">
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
							'class' => 'mx-auto h-auto w-full max-w-2xl',
							'alt'   => 'Connect Raras 2027',
						)
					);
					?>
				</h1>
			<?php else : ?>
				<h1 class="mt-6 bg-linear-to-r from-rosa via-roxo to-azul bg-clip-text text-6xl font-extrabold text-transparent md:text-8xl">
					CONNECT RARAS
					<span class="block text-3xl md:text-4xl">2027</span>
				</h1>
			<?php endif; ?>

			<p class="mx-auto mt-6 max-w-2xl text-xl md:text-2xl">
				<?php cr_e( 'Conectando saberes: inovação, pesquisa e cuidado multiprofissional' ); ?>
			</p>

			<div class="mx-auto mt-8 inline-block rounded-2xl border border-roxo/15 bg-superficie/80 px-8 py-4 shadow-lg shadow-roxo/10">
				<p class="text-lg font-bold text-roxo"><?php cr_e( '5, 6 e 7 de abril de 2027' ); ?></p>
				<p class="mt-1 text-sm"><?php cr_e( 'A partir das 19h, ao vivo pelo YouTube' ); ?></p>
			</div>

			<div class="mt-8 flex flex-wrap items-center justify-center gap-4">
				<a href="<?php echo esc_url( $link_inscricao ); ?>" class="rounded-full bg-azul px-7 py-3 font-semibold text-white shadow-lg shadow-azul/30 transition hover:bg-roxo">
					<?php cr_e( 'Inscrição' ); ?>
				</a>
				<a href="#programacao" class="rounded-full border border-azul px-7 py-3 font-semibold text-azul transition hover:bg-azul hover:text-white">
					<?php cr_e( 'Programação' ); ?>
				</a>
			</div>

						<?php get_template_part( 'template-parts/projetos' ); ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/sobre' ); ?>
	<?php get_template_part( 'template-parts/programacao' ); ?>
	<?php get_template_part( 'template-parts/palestrantes' ); ?>
	<?php get_template_part( 'template-parts/parceiros' ); ?>
	
</main>

<?php
get_footer();