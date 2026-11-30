<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="sticky top-0 z-40 border-b border-roxo/20 bg-fundo/80 backdrop-blur">
	<div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-6">
		<a
			href="<?php echo esc_url( home_url( '/' ) ); ?>"
			class="bg-linear-to-r from-rosa via-roxo to-azul bg-clip-text text-xl font-extrabold tracking-tight text-transparent"
		>
			CONNECT RARAS <span class="font-light">2027</span>
		</a>
	</div>
</header>