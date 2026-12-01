<?php
/**
 * Tipo de conteudo "Parceiro" (iniciativa, apoio e parceiros do congresso).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra o tipo "Parceiro" e a classificacao "Grupo".
 */
function crc_register_parceiros() {
	register_post_type(
		'parceiro',
		array(
			'labels'       => array(
				'name'                  => 'Parceiros',
				'singular_name'         => 'Parceiro',
				'menu_name'             => 'Parceiros',
				'all_items'             => 'Todos os parceiros',
				'add_new'               => 'Adicionar parceiro',
				'add_new_item'          => 'Adicionar novo parceiro',
				'edit_item'             => 'Editar parceiro',
				'new_item'              => 'Novo parceiro',
				'view_item'             => 'Ver parceiro',
				'search_items'          => 'Buscar parceiros',
				'not_found'             => 'Nenhum parceiro encontrado',
				'not_found_in_trash'    => 'Nenhum parceiro na lixeira',
				'featured_image'        => 'Logo do parceiro',
				'set_featured_image'    => 'Definir logo',
				'remove_featured_image' => 'Remover logo',
				'use_featured_image'    => 'Usar como logo',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-groups',
			'menu_position' => 21,
			'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'grupo_parceiro',
		'parceiro',
		array(
			'labels'            => array(
				'name'          => 'Grupos',
				'singular_name' => 'Grupo',
				'menu_name'     => 'Grupos',
				'all_items'     => 'Todos os grupos',
				'add_new_item'  => 'Adicionar novo grupo',
				'edit_item'     => 'Editar grupo',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'crc_register_parceiros' );

/**
 * Cria os tres grupos padrao uma unica vez.
 */
function crc_criar_grupos_padrao() {
	if ( get_option( 'crc_grupos_criados' ) ) {
		return;
	}

	$grupos = array(
		'iniciativa' => 'Iniciativa',
		'apoio'      => 'Apoio',
		'parceiro'   => 'Parceiro',
	);

	foreach ( $grupos as $slug => $nome ) {
		if ( ! term_exists( $slug, 'grupo_parceiro' ) ) {
			wp_insert_term( $nome, 'grupo_parceiro', array( 'slug' => $slug ) );
		}
	}

	update_option( 'crc_grupos_criados', 1 );
}
add_action( 'init', 'crc_criar_grupos_padrao', 20 );

/**
 * Caixa "Link do parceiro" na tela de edicao.
 */
function crc_parceiro_metabox() {
	add_meta_box(
		'crc_parceiro_link',
		'Link do parceiro',
		'crc_parceiro_metabox_html',
		'parceiro',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'crc_parceiro_metabox' );

function crc_parceiro_metabox_html( $post ) {
	wp_nonce_field( 'crc_parceiro_salvar', 'crc_parceiro_nonce' );
	$url = get_post_meta( $post->ID, '_crc_url', true );
	?>
	<p><label for="crc_url"><strong>Endereço do site</strong> (começa com https://)</label></p>
	<p><input type="url" id="crc_url" name="crc_url" value="<?php echo esc_attr( $url ); ?>" class="widefat" placeholder="https://"></p>
	<?php
}

/**
 * Grava o link ao salvar o parceiro.
 */
function crc_parceiro_salvar( $post_id ) {
	if (
		! isset( $_POST['crc_parceiro_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['crc_parceiro_nonce'] ) ), 'crc_parceiro_salvar' )
	) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$url = isset( $_POST['crc_url'] ) ? esc_url_raw( wp_unslash( $_POST['crc_url'] ) ) : '';
	update_post_meta( $post_id, '_crc_url', $url );
}
add_action( 'save_post_parceiro', 'crc_parceiro_salvar' );