<?php
get_header();

$cores = array(
	array( 'nome' => 'rosa', 'classe' => 'bg-rosa' ),
	array( 'nome' => 'azul', 'classe' => 'bg-azul' ),
	array( 'nome' => 'ciano', 'classe' => 'bg-ciano' ),
	array( 'nome' => 'verde', 'classe' => 'bg-verde' ),
	array( 'nome' => 'roxo', 'classe' => 'bg-roxo' ),
	array( 'nome' => 'amarelo', 'classe' => 'bg-amarelo' ),
);
?>

<main class="min-h-screen bg-linear-to-b from-ciano/30 via-fundo to-roxo/20 px-6 pt-28 pb-16 dark:from-azul/30 dark:to-roxo/30">
	<div class="mx-auto max-w-3xl text-center">
		<p class="font-light tracking-[0.4em] text-verde"><?php cr_e( 'CONGRESSO' ); ?></p>
		<h1 class="bg-linear-to-r from-rosa via-roxo to-azul bg-clip-text text-6xl font-extrabold text-transparent md:text-8xl">
			CONNECT RARAS
		</h1>
		<p class="mt-4 font-light tracking-[0.3em]">2027</p>
		<p class="mt-6 text-lg">
			<?php cr_e( 'Conectando saberes: inovação, pesquisa e cuidado multiprofissional' ); ?>
		</p>

		<div class="mt-12 grid grid-cols-3 gap-4 md:grid-cols-6">
			<?php foreach ( $cores as $cor ) : ?>
				<div class="text-sm">
					<div class="<?php echo esc_attr( $cor['classe'] ); ?> h-16 rounded-xl"></div>
					<span><?php echo esc_html( $cor['nome'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</main>

<?php
get_footer();