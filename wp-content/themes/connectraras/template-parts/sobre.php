<?php
/**
 * Secao "Sobre": as tres frentes do Connect Raras.
 */

$frentes = array(
	array(
		'numero'    => '1',
		'titulo'    => 'Divulgação nas redes',
		'texto'     => 'Durante o mês de doenças raras, publicamos reels e conteúdos informativos no Instagram.',
		'cor'       => 'text-rosa',
	),
	array(
		'numero'    => '2',
		'titulo'    => 'Ação presencial',
		'texto'     => 'Panfletagem na praça de Ribeirão Preto e cartazes colados em unidades de saúde da cidade e da faculdade.',
		'cor'       => 'text-roxo',
	),
	array(
		'numero'    => '3',
		'titulo'    => 'Congresso online e gratuito',
		'texto'     => 'Três dias de congresso ao vivo pelo YouTube, com participação gratuita.',
		'cor'       => 'text-azul',
	),
);
?>

<section id="sobre" class="scroll-mt-20 bg-roxo/5 px-6 py-20 dark:bg-roxo/10">
	<div class="mx-auto max-w-6xl">
		<div class="text-center">
			<h2 class="text-3xl font-extrabold md:text-4xl"><?php cr_e( 'O Connect Raras em três frentes' ); ?></h2>
			<p class="mx-auto mt-4 max-w-2xl text-lg opacity-80">
				<?php cr_e( 'Ações que se complementam para levar informação sobre doenças raras a toda a comunidade.' ); ?>
			</p>
		</div>

		<ul class="mt-12 grid gap-6 md:grid-cols-3">
			<?php foreach ( $frentes as $frente ) : ?>
				<li class="rounded-3xl border border-roxo/15 bg-superficie/80 p-8 shadow-lg shadow-roxo/10">
					<span class="text-5xl font-extrabold <?php echo esc_attr( $frente['cor'] ); ?>">
						<?php echo esc_html( $frente['numero'] ); ?>
					</span>
					<h3 class="mt-4 text-xl font-bold"><?php cr_e( $frente['titulo'] ); ?></h3>
					<p class="mt-2 opacity-80"><?php cr_e( $frente['texto'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>