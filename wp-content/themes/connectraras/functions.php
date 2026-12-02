<?php
/**
 * Configuracao do tema Connect Raras 2027.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CR_VERSION', '0.1.0' );

require_once get_theme_file_path( 'inc/i18n.php' );
require_once get_theme_file_path( 'inc/config.php' );

/**
 * Recursos do WordPress que o tema usa.
 */
function cr_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
		add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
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
 * Carrega o CSS (gerado pelo Tailwind) e o JavaScript do tema.
 * O filemtime faz o navegador pegar a versao nova sempre que o arquivo muda.
 */
function cr_enqueue_assets() {
	$css = get_theme_file_path( 'assets/css/app.css' );
	wp_enqueue_style(
		'connectraras',
		get_theme_file_uri( 'assets/css/app.css' ),
		array(),
		file_exists( $css ) ? filemtime( $css ) : CR_VERSION
	);

	$js = get_theme_file_path( 'assets/js/theme.js' );
	wp_enqueue_script(
		'connectraras-theme',
		get_theme_file_uri( 'assets/js/theme.js' ),
		array(),
		file_exists( $js ) ? filemtime( $js ) : CR_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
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

/**
 * Estilo dos links do menu principal (o menu em si e montado no painel).
 */
function cr_nav_link_attrs( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'principal' === $args->theme_location ) {
		$classes = 'block border-b-2 pb-1 transition hover:text-roxo ';
		// Item da pagina atual: sublinhado rosa; os demais, sublinhado invisivel.
		$ativo    = $item->current && false === strpos( $item->url, '#' );
		$classes .= $ativo ? 'border-rosa' : 'border-transparent';
		$atts['class'] = $classes;
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'cr_nav_link_attrs', 10, 3 );

/**
 * Carrega o script que destaca no menu a secao em que a pessoa esta.
 */
function cr_enqueue_menu_ativo() {
	$caminho = get_template_directory() . '/assets/js/menu-ativo.js';

	wp_enqueue_script(
		'cr-menu-ativo',
		get_template_directory_uri() . '/assets/js/menu-ativo.js',
		array(),
		file_exists( $caminho ) ? filemtime( $caminho ) : CR_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'cr_enqueue_menu_ativo' );