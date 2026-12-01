<?php
/**
 * Textos fixos do tema e funcoes de traducao.
 *
 * Para criar um texto traduzivel: inclua-o na lista de cr_strings() (em
 * portugues) e use cr_e( 'o texto' ) no template.
 * Quem traduz: painel do WordPress > Languages > Translations.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lista dos textos fixos do tema, em portugues.
 */
function cr_strings() {
	return array(
		'CONGRESSO',
		'Conectando saberes: inovação, pesquisa e cuidado multiprofissional',
		'Sozinhos somos raros, juntos somos fortes!',
		'Enviar pôster',
		'Alternar tema claro/escuro',
		'Mudar idioma',
		'Laboratório de Inteligência em Saúde',
	);
}

/**
 * Registra os textos no Polylang (aparecem em Languages > Translations).
 */
function cr_register_strings() {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}
	foreach ( cr_strings() as $texto ) {
		pll_register_string( mb_substr( $texto, 0, 40 ), $texto, 'Connect Raras' );
	}
}
add_action( 'init', 'cr_register_strings' );

/**
 * Devolve o texto no idioma atual (ou o proprio portugues se nao houver traducao).
 */
function cr_t( $texto ) {
	return function_exists( 'pll__' ) ? pll__( $texto ) : $texto;
}

/**
 * Imprime o texto traduzido, ja protegido para uso em HTML.
 */
function cr_e( $texto ) {
	echo esc_html( cr_t( $texto ) );
}

/**
 * Dados do "outro" idioma (para o botao flutuante), ou null sem Polylang.
 * Retorna array com 'url' (a mesma pagina no outro idioma, ou a pagina
 * inicial dele se nao houver traducao) e 'slug' (ex.: en).
 */
function cr_other_language() {
	if (
		! function_exists( 'pll_languages_list' ) ||
		! function_exists( 'pll_current_language' ) ||
		! function_exists( 'pll_home_url' )
	) {
		return null;
	}

	$atual   = pll_current_language();
	$idiomas = pll_languages_list( array( 'fields' => 'slug' ) );

	foreach ( $idiomas as $slug ) {
		if ( $slug === $atual ) {
			continue;
		}

		$url = '';

		// Pagina, post ou poster: usa a traducao ligada a ele, se existir.
		if ( is_singular() && function_exists( 'pll_get_post' ) ) {
			$id_traduzido = pll_get_post( get_queried_object_id(), $slug );
			if ( $id_traduzido ) {
				$url = get_permalink( $id_traduzido );
			}
		}

		// Sem traducao (ou pagina de lista): vai para a inicial do outro idioma.
		if ( ! $url ) {
			$url = pll_home_url( $slug );
		}

		return array(
			'slug' => $slug,
			'url'  => $url,
		);
	}

	return null;
}