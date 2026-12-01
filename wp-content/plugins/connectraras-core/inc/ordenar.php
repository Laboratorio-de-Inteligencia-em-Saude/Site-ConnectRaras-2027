<?php
/**
 * Tela "Ordenar" (arrastar e soltar) para Parceiros, Projetos e Palestrantes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipos que tem a tela "Ordenar" (slug => nome no plural).
 */
function crc_tipos_ordenaveis() {
	return array(
		'parceiro'    => 'parceiros',
		'projeto'     => 'projetos',
		'palestrante' => 'palestrantes',
	);
}

/**
 * Cria o submenu "Ordenar" em cada tipo.
 */
function crc_ordenar_menus() {
	foreach ( crc_tipos_ordenaveis() as $tipo => $plural ) {
		add_submenu_page(
			'edit.php?post_type=' . $tipo,
			'Ordenar ' . $plural,
			'Ordenar',
			'edit_others_posts',
			'crc-ordenar-' . $tipo,
			'crc_ordenar_pagina'
		);
	}
}
add_action( 'admin_menu', 'crc_ordenar_menus' );

/**
 * Carrega o arrastar e soltar so nas telas "Ordenar".
 */
function crc_ordenar_scripts( $hook ) {
	if ( false === strpos( $hook, 'crc-ordenar' ) ) {
		return;
	}

	wp_enqueue_script( 'jquery-ui-sortable' );

	$js = "
	jQuery(function ($) {
		var caixa = $('#crc-ordenar');
		var status = $('#crc-status');

		$('.crc-lista').sortable({
			placeholder: 'crc-espaco',
			update: function () {
				var ids = [];
				$('.crc-lista li').each(function () {
					ids.push($(this).data('id'));
				});

				status.text('Salvando...');

				$.post(ajaxurl, {
					action: 'crc_salvar_ordem',
					nonce: caixa.data('nonce'),
					tipo: caixa.data('tipo'),
					ids: ids
				}).done(function (resposta) {
					status.text(resposta && resposta.success ? 'Ordem salva.' : 'Erro ao salvar.');
				}).fail(function () {
					status.text('Erro ao salvar.');
				});
			}
		});
	});
	";

	wp_add_inline_script( 'jquery-ui-sortable', $js );
}
add_action( 'admin_enqueue_scripts', 'crc_ordenar_scripts' );

/**
 * Desenha a tela.
 */
function crc_ordenar_pagina() {
	$pagina  = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
	$tipo    = str_replace( 'crc-ordenar-', '', $pagina );
	$tipos   = crc_tipos_ordenaveis();

	if ( ! isset( $tipos[ $tipo ] ) ) {
		return;
	}

	$titulo = 'Ordenar ' . $tipos[ $tipo ];

	if ( 'parceiro' === $tipo ) {
		$listas = array(
			'iniciativa' => 'Iniciativa',
			'apoio'      => 'Apoio',
			'parceiro'   => 'Parceiros',
		);
	} else {
		$listas = array( '' => $tipos[ $tipo ] );
	}
	?>
	<style>
		.crc-lista { max-width: 560px; margin: 0 0 24px; padding: 0; }
		.crc-lista li { display: flex; align-items: center; gap: 12px; margin: 0 0 6px; padding: 8px 12px; background: #fff; border: 1px solid #c3c4c7; border-radius: 6px; cursor: move; }
		.crc-lista li img { width: 48px; height: 32px; object-fit: contain; }
		.crc-espaco { height: 48px; margin: 0 0 6px; background: #f0f0f1; border: 1px dashed #8c8f94; border-radius: 6px; }
		#crc-status { margin-left: 8px; font-weight: 600; }
	</style>

	<div class="wrap" id="crc-ordenar" data-tipo="<?php echo esc_attr( $tipo ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'crc_ordenar' ) ); ?>">
		<h1><?php echo esc_html( $titulo ); ?> <span id="crc-status"></span></h1>
		<p>Arraste os itens para cima ou para baixo. A ordem é salva automaticamente e vale no site.</p>

		<?php foreach ( $listas as $slug => $nome_lista ) : ?>
			<?php
			$args = array(
				'post_type'   => $tipo,
				'post_status' => array( 'publish', 'draft', 'pending', 'private' ),
				'numberposts' => -1,
				'lang'        => '',
				'orderby'     => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
			);

			if ( $slug ) {
				$args['tax_query'] = array(
					array(
						'taxonomy' => 'grupo_parceiro',
						'field'    => 'slug',
						'terms'    => $slug,
					),
				);
			}

			$itens = get_posts( $args );
			?>

			<?php if ( 'parceiro' === $tipo ) : ?>
				<h2><?php echo esc_html( $nome_lista ); ?></h2>
			<?php endif; ?>

			<?php if ( empty( $itens ) ) : ?>
				<p><em>Nenhum item aqui ainda.</em></p>
			<?php else : ?>
				<ul class="crc-lista">
					<?php foreach ( $itens as $item ) : ?>
						<li data-id="<?php echo esc_attr( $item->ID ); ?>">
							<?php echo get_the_post_thumbnail( $item->ID, array( 48, 32 ) ); ?>
							<span><?php echo esc_html( $item->post_title ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Grava a nova ordem (chamado pelo arrastar e soltar).
 */
function crc_salvar_ordem() {
	check_ajax_referer( 'crc_ordenar', 'nonce' );

	$tipo = isset( $_POST['tipo'] ) ? sanitize_key( wp_unslash( $_POST['tipo'] ) ) : '';

	if ( ! isset( crc_tipos_ordenaveis()[ $tipo ] ) || ! current_user_can( 'edit_others_posts' ) ) {
		wp_send_json_error( null, 403 );
	}

	$ids = isset( $_POST['ids'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['ids'] ) ) : array();

	global $wpdb;

	foreach ( $ids as $posicao => $id ) {
		if ( $id && get_post_type( $id ) === $tipo ) {
			$wpdb->update( $wpdb->posts, array( 'menu_order' => $posicao + 1 ), array( 'ID' => $id ) );
			clean_post_cache( $id );
		}
	}

	wp_send_json_success();
}
add_action( 'wp_ajax_crc_salvar_ordem', 'crc_salvar_ordem' );   