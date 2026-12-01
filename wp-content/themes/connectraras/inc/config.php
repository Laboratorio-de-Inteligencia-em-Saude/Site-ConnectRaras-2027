<?php
/**
 * Configuracoes do congresso (links e dados que mudam com o tempo).
 * Quando o Even3 e o YouTube existirem, cole os enderecos abaixo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cr_config( $chave, $padrao = '' ) {
	$config = array(
		// Link da pagina de inscricao no Even3 (ainda nao criado).
		'inscricao_url' => '',
		// Link da transmissao no YouTube (ainda nao criado).
		'youtube_url'   => '',
	);

	return ! empty( $config[ $chave ] ) ? $config[ $chave ] : $padrao;
}