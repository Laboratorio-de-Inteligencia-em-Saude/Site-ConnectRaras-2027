<?php
/**
 * Textos fixos do tema e funcoes de traducao.
 *
 * Para criar um texto traduzivel: inclua-o na lista de cr_strings() (em
 * portugues), acrescente a traducao em inc/translations.php e use
 * cr_e( 'o texto' ) no template.
 * O painel (Languages > Translations) tem prioridade sobre o arquivo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lista dos textos fixos do tema, em portugues.
 */
function cr_strings() {
	return array(
		'Conectando saberes: inovação, pesquisa e cuidado multiprofissional',
		'Sozinhos somos raros, juntos somos fortes!',
		'Enviar pôster',
		'Congresso 100% online',
		'5, 6 e 7 de abril de 2027',
		'A partir das 19h, ao vivo pelo YouTube',
		'Inscrição',
		'Programação',
		'Mais de 13 milhões',
		'de brasileiros convivem com doenças raras',
		'Cerca de 70%',
		'das doenças raras afetam crianças',
		'+6.000',
		'doenças raras conhecidas',
		'5 anos',
		'é o tempo médio para o diagnóstico',
		'Alternar tema claro/escuro',
		'Mudar idioma',
		'Laboratório de Inteligência em Saúde',
        '1º',
		'Iniciativa e apoio',
		'Iniciativa',
		'Apoio',
		'Parceiros',
		'Em breve, os parceiros do congresso serão divulgados aqui.',
		'O Connect Raras em três frentes',
		'Ações que se complementam para levar informação sobre doenças raras a toda a comunidade.',
		'Divulgação nas redes',
		'Durante o mês de doenças raras, publicamos reels e conteúdos informativos no Instagram.',
		'Ação presencial',
		'Panfletagem na praça de Ribeirão Preto e cartazes colados em unidades de saúde da cidade e da faculdade.',
		'Congresso online e gratuito',
		'Três dias de congresso ao vivo pelo YouTube, com participação gratuita.',
		'Uma iniciativa de',
		'Apoio e parceiros',
				'Nossas iniciativas',
		'Conhecer',
				'Palestrantes',
		'Em breve, os palestrantes do congresso serão divulgados aqui.',
		'Ver perfil',
				'Em breve, a programação do congresso será divulgada aqui.',
		'A programação deste dia será divulgada em breve.',
		'Horários de Brasília',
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
 * Carrega o arquivo de idiomas do tema (inc/translations.php).
 */
function cr_dictionary() {
	static $dicionario = null;

	if ( null === $dicionario ) {
		$dicionario = require get_theme_file_path( 'inc/translations.php' );
	}

	return $dicionario;
}

/**
 * Devolve o texto no idioma atual.
 * Ordem: traducao do painel > arquivo inc/translations.php > portugues.
 */
function cr_t( $texto ) {
	$traduzido = function_exists( 'pll__' ) ? pll__( $texto ) : $texto;

	if ( $traduzido === $texto && function_exists( 'pll_current_language' ) ) {
		$idioma     = pll_current_language();
		$dicionario = cr_dictionary();
		if ( $idioma && isset( $dicionario[ $idioma ][ $texto ] ) ) {
			return $dicionario[ $idioma ][ $texto ];
		}
	}

	return $traduzido;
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