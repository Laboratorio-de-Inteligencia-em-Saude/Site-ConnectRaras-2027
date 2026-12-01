<?php
/**
 * Tipo de conteudo "Projeto": iniciativas e trabalhos do grupo (ex.: INRaras).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function crc_register_projetos() {
	register_post_type(
		'projeto',
		array(
			'labels'        => array(
				'name'                  => 'Projetos',
				'singular_name'         => 'Projeto',
				'menu_name'             => 'Projetos',
				'all_items'             => 'Todos os projetos',
				'add_new'               => 'Adicionar projeto',
				'add_new_item'          => 'Adicionar novo projeto',
				'edit_item'             => 'Editar projeto',
				'new_item'              => 'Novo projeto',
				'view_item'             => 'Ver projeto',
				'search_items'          => 'Buscar projetos',
				'not_found'             => 'Nenhum projeto encontrado',
				'not_found_in_trash'    => 'Nenhum projeto na lixeira',
				'featured_image'        => 'Logo do projeto',
				'set_featured_image'    => 'Definir logo',
				'remove_featured_image' => 'Remover logo',
				'use_featured_image'    => 'Usar como logo',
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-lightbulb',
			'menu_position' => 22,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'crc_register_projetos' );

function crc_projeto_metabox() {
	add_meta_box(
		'crc_projeto_dados',
		'Dados do projeto',
		'crc_projeto_metabox_html',
		'projeto',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'crc_projeto_metabox' );

function crc_projeto_metabox_html( $post ) {
	wp_nonce_field( 'crc_projeto_salvar', 'crc_projeto_nonce' );
	$url     = get_post_meta( $post->ID, '_crc_url', true );
	$desc_pt = get_post_meta( $post->ID, '_crc_desc_pt', true );
	$desc_en = get_post_meta( $post->ID, '_crc_desc_en', true );
	?>
	<p><label for="crc_url"><strong>Endereço do site</strong> (começa com https://)</label></p>
	<p><input type="url" id="crc_url" name="crc_url" value="<?php echo esc_attr( $url ); ?>" class="widefat" placeholder="https://"></p>

	<p><label for="crc_desc_pt"><strong>Descrição curta (português)</strong></label></p>
	<p><textarea id="crc_desc_pt" name="crc_desc_pt" rows="3" class="widefat"><?php echo esc_textarea( $desc_pt ); ?></textarea></p>

	<p><label for="crc_desc_en"><strong>Descrição curta (inglês)</strong></label></p>
	<p><textarea id="crc_desc_en" name="crc_desc_en" rows="3" class="widefat"><?php echo esc_textarea( $desc_en ); ?></textarea></p>
	<?php
}

function crc_projeto_salvar( $post_id ) {
	if (
		! isset( $_POST['crc_projeto_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['crc_projeto_nonce'] ) ), 'crc_projeto_salvar' )
	) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$url     = isset( $_POST['crc_url'] ) ? esc_url_raw( wp_unslash( $_POST['crc_url'] ) ) : '';
	$desc_pt = isset( $_POST['crc_desc_pt'] ) ? sanitize_textarea_field( wp_unslash( $_POST['crc_desc_pt'] ) ) : '';
	$desc_en = isset( $_POST['crc_desc_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['crc_desc_en'] ) ) : '';

	update_post_meta( $post_id, '_crc_url', $url );
	update_post_meta( $post_id, '_crc_desc_pt', $desc_pt );
	update_post_meta( $post_id, '_crc_desc_en', $desc_en );
}
add_action( 'save_post_projeto', 'crc_projeto_salvar' );