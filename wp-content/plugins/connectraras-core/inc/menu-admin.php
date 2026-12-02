<?php
/**
 * Reordena o menu lateral do painel: primeiro o que e do congresso,
 * depois os itens padrao do WordPress (do mais para o menos usado).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'custom_menu_order', '__return_true' );

function crc_ordem_menu_painel( $menu_atual ) {
	$prioridade = array(
		'index.php',                          // Painel.
		'separator1',

		// Personalizacoes do congresso.
		'edit.php?post_type=parceiro',
		'edit.php?post_type=projeto',
		'edit.php?post_type=palestrante',
		'edit.php?post_type=sessao',
		'edit.php?post_type=poster',
		'separator2',

		// Padrao do WordPress, do mais para o menos usado.
		'upload.php',                         // Midia.
		'edit.php?post_type=page',            // Paginas.
		'themes.php',                         // Aparencia.
		'mlang',                              // Idiomas (Polylang).
		'users.php',                          // Usuarios.
		'plugins.php',                        // Plugins.
		'tools.php',                          // Ferramentas.
		'options-general.php',                // Configuracoes.
		'edit.php',                           // Posts.
		'edit-comments.php',                  // Comentarios.
	);

	$nova_ordem = array();

	foreach ( $prioridade as $slug ) {
		if ( in_array( $slug, $menu_atual, true ) ) {
			$nova_ordem[] = $slug;
		}
	}

	// O que nao esta na lista (ex.: itens de outros plugins) vai para o fim.
	foreach ( $menu_atual as $slug ) {
		if ( ! in_array( $slug, $nova_ordem, true ) ) {
			$nova_ordem[] = $slug;
		}
	}

	return $nova_ordem;
}
add_filter( 'menu_order', 'crc_ordem_menu_painel' );