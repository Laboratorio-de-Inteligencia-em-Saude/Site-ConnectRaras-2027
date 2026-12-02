<?php
/**
 * Tipo de conteudo "Palestrante" (perfil: foto, instituicao, bio e links).
 * Dia, horario e titulo da palestra ficam na Programacao (tipo "Sessao").
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function crc_register_palestrantes() {
	register_post_type(
		'palestrante',
		array(
			'labels'        => array(
				'name'                  => 'Palestrantes',
				'singular_name'         => 'Palestrante',
				'menu_name'             => 'Palestrantes',
				'all_items'             => 'Todos os palestrantes',
				'add_new'               => 'Adicionar palestrante',
				'add_new_item'          => 'Adicionar novo palestrante',
				'edit_item'             => 'Editar palestrante',
				'new_item'              => 'Novo palestrante',
				'view_item'             => 'Ver palestrante',
				'search_items'          => 'Buscar palestrantes',
				'not_found'             => 'Nenhum palestrante encontrado',
				'not_found_in_trash'    => 'Nenhum palestrante na lixeira',
				'featured_image'        => 'Foto do palestrante',
				'set_featured_image'    => 'Definir foto',
				'remove_featured_image' => 'Remover foto',
				'use_featured_image'    => 'Usar como foto',
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-megaphone',
			'menu_position' => 23,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'crc_register_palestrantes' );

function crc_palestrante_metabox() {
	add_meta_box(
		'crc_palestrante_dados',
		'Perfil do palestrante',
		'crc_palestrante_metabox_html',
		'palestrante',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'crc_palestrante_metabox' );

function crc_palestrante_metabox_html( $post ) {
	wp_nonce_field( 'crc_palestrante_salvar', 'crc_palestrante_nonce' );

	$instituicao = get_post_meta( $post->ID, '_crc_instituicao', true );
	$bio_pt      = get_post_meta( $post->ID, '_crc_bio_pt', true );
	$bio_en      = get_post_meta( $post->ID, '_crc_bio_en', true );
	$linkedin    = get_post_meta( $post->ID, '_crc_linkedin', true );
	$lattes      = get_post_meta( $post->ID, '_crc_lattes', true );
	?>
	<p><label for="crc_instituicao"><strong>Instituição / cargo</strong></label></p>
	<p><input type="text" id="crc_instituicao" name="crc_instituicao" value="<?php echo esc_attr( $instituicao ); ?>" class="widefat" placeholder="Ex.: Professora, FMRP-USP"></p>

	<p><label for="crc_bio_pt"><strong>Descrição (português)</strong></label></p>
	<p><textarea id="crc_bio_pt" name="crc_bio_pt" rows="4" class="widefat"><?php echo esc_textarea( $bio_pt ); ?></textarea></p>

	<p><label for="crc_bio_en"><strong>Descrição (inglês)</strong></label></p>
	<p><textarea id="crc_bio_en" name="crc_bio_en" rows="4" class="widefat"><?php echo esc_textarea( $bio_en ); ?></textarea></p>

	<p><label for="crc_linkedin"><strong>Link do LinkedIn</strong> (opcional, começa com https://)</label></p>
	<p><input type="url" id="crc_linkedin" name="crc_linkedin" value="<?php echo esc_attr( $linkedin ); ?>" class="widefat" placeholder="https://www.linkedin.com/in/..."></p>

	<p><label for="crc_lattes"><strong>Link do Lattes</strong> (opcional, começa com https://)</label></p>
	<p><input type="url" id="crc_lattes" name="crc_lattes" value="<?php echo esc_attr( $lattes ); ?>" class="widefat" placeholder="http://lattes.cnpq.br/..."></p>
	<?php
}

function crc_palestrante_salvar( $post_id ) {
	if (
		! isset( $_POST['crc_palestrante_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['crc_palestrante_nonce'] ) ), 'crc_palestrante_salvar' )
	) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$texto = function ( $campo ) {
		return isset( $_POST[ $campo ] ) ? sanitize_text_field( wp_unslash( $_POST[ $campo ] ) ) : '';
	};
	$longo = function ( $campo ) {
		return isset( $_POST[ $campo ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $campo ] ) ) : '';
	};
	$link  = function ( $campo ) {
		return isset( $_POST[ $campo ] ) ? esc_url_raw( wp_unslash( $_POST[ $campo ] ) ) : '';
	};

	update_post_meta( $post_id, '_crc_instituicao', $texto( 'crc_instituicao' ) );
	update_post_meta( $post_id, '_crc_bio_pt', $longo( 'crc_bio_pt' ) );
	update_post_meta( $post_id, '_crc_bio_en', $longo( 'crc_bio_en' ) );
	update_post_meta( $post_id, '_crc_linkedin', $link( 'crc_linkedin' ) );
	update_post_meta( $post_id, '_crc_lattes', $link( 'crc_lattes' ) );
}
add_action( 'save_post_palestrante', 'crc_palestrante_salvar' );