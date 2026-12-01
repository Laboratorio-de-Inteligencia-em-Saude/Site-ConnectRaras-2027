<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php $link_inscricao = cr_config( 'inscricao_url', '#inscricao' ); ?>
<!-- Faixa fina do topo -->
<div class="bg-[#14122b] px-6 py-2 text-xs text-white/90">
	<div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
		<span><?php cr_e( 'Conectando saberes: inovação, pesquisa e cuidado multiprofissional' ); ?></span>
		<span class="hidden md:inline"><?php cr_e( 'Sozinhos somos raros, juntos somos fortes!' ); ?></span>
	</div>
</div>

<!-- Barra de navegacao flutuante -->
<header class="sticky top-0 z-40 h-0 px-4 in-[.admin-bar]:top-8">
	<div class="relative top-3 mx-auto max-w-6xl rounded-2xl border border-roxo/20 bg-superficie/70 shadow-lg shadow-roxo/10 backdrop-blur-md">
		<div class="flex items-center justify-between gap-4 px-5 py-3">
			<a
				href="<?php echo esc_url( home_url( '/' ) ); ?>"
				class="shrink-0 bg-linear-to-r from-rosa via-roxo to-azul bg-clip-text text-xl font-extrabold tracking-tight text-transparent"
			>
				<?php cr_e( '1º' ); ?> CONNECT RARAS <span class="font-light">2027</span>
			</a>

			<!-- Links no centro (telas largas) -->
			<nav class="hidden flex-1 justify-center md:flex">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'principal',
						'container'      => false,
						'menu_id'        => 'menu-desktop',
						'menu_class'     => 'flex items-center gap-7 text-sm font-semibold',
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</nav>

			<div class="flex items-center gap-3">
				<!-- Botao de acao -->
				<a
					href="<?php echo esc_url( $link_inscricao ); ?>"
					class="hidden rounded-full bg-azul px-5 py-2 text-sm font-semibold text-white shadow transition hover:bg-roxo md:inline-block"
				>
					<?php cr_e( 'Inscrição' ); ?>
				</a>

				<!-- Botao hamburguer (celular) -->
				<button
					type="button"
					data-menu-button
					aria-expanded="false"
					aria-controls="menu-mobile"
					aria-label="Menu"
					title="Menu"
					class="flex h-10 w-10 items-center justify-center rounded-lg ring-1 ring-roxo/30 transition hover:ring-roxo md:hidden"
				>
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-5 w-5" aria-hidden="true">
						<path d="M4 6h16M4 12h16M4 18h16"></path>
					</svg>
				</button>
			</div>
		</div>

		<!-- Painel do menu no celular -->
		<nav id="menu-mobile" data-menu-panel class="hidden border-t border-roxo/20 px-5 py-4 md:hidden">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'principal',
					'container'      => false,
					'menu_id'        => 'menu-mobile-lista',
					'menu_class'     => 'flex flex-col gap-4 text-base font-semibold',
					'fallback_cb'    => false,
					'depth'          => 1,
				)
			);
			?>
			<a
				href="<?php echo esc_url( $link_inscricao ); ?>"
				class="mt-5 block rounded-full bg-azul px-5 py-2.5 text-center text-sm font-semibold text-white shadow transition hover:bg-roxo"
			>
				<?php cr_e( 'Inscrição' ); ?>
			</a>
		</nav>
	</div>
</header>