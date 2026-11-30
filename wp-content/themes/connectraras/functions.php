<?php
/**
 * Configuracao do tema Connect Raras 2027.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CR_VERSION', '0.1.0' );

/**
 * Recursos do WordPress que o tema usa.
 */
function cr_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'principal' => 'Menu principal',
		)
	);
}
add_action( 'after_setup_theme', 'cr_setup' );

/**
 * Carrega o CSS gerado pelo Tailwind.
 * O filemtime faz o navegador pegar a versao nova sempre que o arquivo muda.
 */
function cr_enqueue_assets() {
	$caminho = get_theme_file_path( 'assets/css/app.css' );
	$versao  = file_exists( $caminho ) ? filemtime( $caminho ) : CR_VERSION;

	wp_enqueue_style( 'connectraras', get_theme_file_uri( 'assets/css/app.css' ), array(), $versao );
}
add_action( 'wp_enqueue_scripts', 'cr_enqueue_assets' );

/**
 * Aplica o tema claro/escuro antes da pagina aparecer (evita o "pisca" branco).
 * Usa a escolha salva do visitante; se nao houver, o tema do dispositivo.
 */
function cr_theme_script() {
	?>
	<script>
	(function () {
		try {
			var salvo = localStorage.getItem("tema");
			var escuro = salvo
				? salvo === "dark"
				: window.matchMedia("(prefers-color-scheme: dark)").matches;
			document.documentElement.classList.toggle("dark", escuro);
		} catch (e) {}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'cr_theme_script', 1 );