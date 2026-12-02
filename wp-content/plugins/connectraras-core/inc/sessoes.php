<?php
/**
 * Tipo de conteudo "Sessao" (programacao do congresso).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function crc_tipos_sessao() {
	return array(
		'abertura'     => 'Abertura',
		'palestra'     => 'Palestra',
		'mesa'         => 'Mesa-redonda',
		'intervalo'    => 'Intervalo',
		'encerramento' => 'Encerramento',
	);
}

function crc_register_sessoes() {
	register_post_type(
		'sessao',
		array(
			'labels'        => array(
				'name'               => 'Programação',
				'singular_name'      => 'Sessão',
				'menu_name'          => 'Programação',
				'all_items'          => 'Todas as sessões',
				'add_new'            => 'Adicionar sessão',
				'add_new_item'       => 'Adicionar nova sessão',
				'edit_item'          => 'Editar sessão',
				'new_item'           => 'Nova sessão',
				'view_item'          => 'Ver sessão',
				'search_items'       => 'Buscar sessões',
				'not_found'          => 'Nenhuma sessão encontrada',
				'not_found_in_trash' => 'Nenhuma sessão na lixeira',
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-calendar-alt',
			'menu_position' => 24,
			'supports'      => array( 'title' ),
		)
	);
}
add_action( 'init', 'crc_register_sessoes' );

function crc_sessao_metabox() {
	add_meta_box(
		'crc_sessao_dados',
		'Dados da sessão',
		'crc_sessao_metabox_html',
		'sessao',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'crc_sessao_metabox' );

function crc_sessao_metabox_html( $post ) {
	wp_nonce_field( 'crc_sessao_salvar', 'crc_sessao_nonce' );

	$dia          = get_post_meta( $post->ID, '_crc_dia', true );
	$inicio       = get_post_meta( $post->ID, '_crc_inicio', true );
	$fim          = get_post_meta( $post->ID, '_crc_fim', true );
	$tipo         = get_post_meta( $post->ID, '_crc_tipo', true );
	$titulo_en    = get_post_meta( $post->ID, '_crc_titulo_en', true );
	$selecionados = array_map( 'absint', (array) get_post_meta( $post->ID, '_crc_palestrantes', true ) );
	$texto_livre  = get_post_meta( $post->ID, '_crc_palestrantes_texto', true );

	$palestrantes = get_posts(
		array(
			'post_type'   => 'palestrante',
			'numberposts' => -1,
			'post_status' => array( 'publish', 'draft', 'pending', 'private' ),
			'orderby'     => 'title',
			'order'       => 'ASC',
		)
	);
	?>
	<p>O <strong>título em português</strong> é o título da página, lá em cima.</p>

	<p><label for="crc_titulo_en"><strong>Título (inglês)</strong></label></p>
	<p><input type="text" id="crc_titulo_en" name="crc_titulo_en" value="<?php echo esc_attr( $titulo_en ); ?>" class="widefat"></p>

	<p>
		<label for="crc_dia"><strong>Dia</strong></label>
		<select id="crc_dia" name="crc_dia">
			<option value="">—</option>
			<?php foreach ( array( '5', '6', '7' ) as $opcao ) : ?>
				<option value="<?php echo esc_attr( $opcao ); ?>" <?php selected( $dia, $opcao ); ?>><?php echo esc_html( $opcao ); ?> de abril</option>
			<?php endforeach; ?>
		</select>
		&nbsp;&nbsp;
		<label for="crc_inicio"><strong>Início</strong></label>
		<input type="time" id="crc_inicio" name="crc_inicio" value="<?php echo esc_attr( $inicio ); ?>">
		&nbsp;&nbsp;
		<label for="crc_fim"><strong>Fim</strong></label>
		<input type="time" id="crc_fim" name="crc_fim" value="<?php echo esc_attr( $fim ); ?>">
		&nbsp;&nbsp;
		<label for="crc_tipo"><strong>Tipo</strong></label>
		<select id="crc_tipo" name="crc_tipo">
			<?php foreach ( crc_tipos_sessao() as $valor => $rotulo ) : ?>
				<option value="<?php echo esc_attr( $valor ); ?>" <?php selected( $tipo, $valor ); ?>><?php echo esc_html( $rotulo ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>

	<p><strong>Palestrantes desta sessão</strong> (marque quem já está cadastrado em Palestrantes)</p>
	<?php if ( empty( $palestrantes ) ) : ?>
		<p><em>Nenhum palestrante cadastrado ainda.</em></p>
	<?php else : ?>
		<p>
			<?php foreach ( $palestrantes as $palestrante ) : ?>
				<label style="display:block;margin-bottom:4px;">
					<input type="checkbox" name="crc_palestrantes[]" value="<?php echo esc_attr( $palestrante->ID ); ?>" <?php checked( in_array( $palestrante->ID, $selecionados, true ) ); ?>>
					<?php echo esc_html( $palestrante->post_title ); ?>
				</label>
			<?php endforeach; ?>
		</p>
	<?php endif; ?>

	<p><label for="crc_palestrantes_texto"><strong>Outros nomes</strong> (opcional, para quem não está cadastrado; separe por vírgula)</label></p>
	<p><input type="text" id="crc_palestrantes_texto" name="crc_palestrantes_texto" value="<?php echo esc_attr( $texto_livre ); ?>" class="widefat"></p>
	<?php
}

function crc_sessao_salvar( $post_id ) {
	if (
		! isset( $_POST['crc_sessao_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['crc_sessao_nonce'] ) ), 'crc_sessao_salvar' )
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

	// Guarda a hora no formato HH:MM (ou vazio).
	$hora = function ( $campo ) use ( $texto ) {
		$valor = $texto( $campo );
		return preg_match( '/^(\d{2}):(\d{2})/', $valor, $m ) ? $m[1] . ':' . $m[2] : '';
	};

	$dia = $texto( 'crc_dia' );
	if ( ! in_array( $dia, array( '', '5', '6', '7' ), true ) ) {
		$dia = '';
	}

	$tipo = $texto( 'crc_tipo' );
	if ( ! isset( crc_tipos_sessao()[ $tipo ] ) ) {
		$tipo = 'palestra';
	}

	$ids = isset( $_POST['crc_palestrantes'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['crc_palestrantes'] ) ) : array();
	$ids = array_values(
		array_filter(
			$ids,
			function ( $id ) {
				return $id && 'palestrante' === get_post_type( $id );
			}
		)
	);

	update_post_meta( $post_id, '_crc_dia', $dia );
	update_post_meta( $post_id, '_crc_inicio', $hora( 'crc_inicio' ) );
	update_post_meta( $post_id, '_crc_fim', $hora( 'crc_fim' ) );
	update_post_meta( $post_id, '_crc_tipo', $tipo );
	update_post_meta( $post_id, '_crc_titulo_en', $texto( 'crc_titulo_en' ) );
	update_post_meta( $post_id, '_crc_palestrantes', $ids );
	update_post_meta( $post_id, '_crc_palestrantes_texto', $texto( 'crc_palestrantes_texto' ) );
}
add_action( 'save_post_sessao', 'crc_sessao_salvar' );

/**
 * Colunas Dia, Horario e Tipo na lista de sessoes.
 */
function crc_sessao_colunas( $colunas ) {
	$novas = array();

	foreach ( $colunas as $chave => $titulo ) {
		if ( 'date' === $chave ) {
			continue;
		}
		$novas[ $chave ] = $titulo;
		if ( 'title' === $chave ) {
			$novas['crc_dia']  = 'Dia';
			$novas['crc_hora'] = 'Horário';
			$novas['crc_tipo'] = 'Tipo';
		}
	}

	return $novas;
}
add_filter( 'manage_sessao_posts_columns', 'crc_sessao_colunas' );

function crc_sessao_coluna_valor( $coluna, $post_id ) {
	if ( 'crc_dia' === $coluna ) {
		$dia = get_post_meta( $post_id, '_crc_dia', true );
		echo $dia ? esc_html( $dia . ' de abril' ) : '—';
	} elseif ( 'crc_hora' === $coluna ) {
		$inicio = get_post_meta( $post_id, '_crc_inicio', true );
		$fim    = get_post_meta( $post_id, '_crc_fim', true );
		echo $inicio ? esc_html( $inicio . ( $fim ? ' – ' . $fim : '' ) ) : '—';
	} elseif ( 'crc_tipo' === $coluna ) {
		$tipos = crc_tipos_sessao();
		$tipo  = get_post_meta( $post_id, '_crc_tipo', true );
		echo esc_html( isset( $tipos[ $tipo ] ) ? $tipos[ $tipo ] : '—' );
	}
}
add_action( 'manage_sessao_posts_custom_column', 'crc_sessao_coluna_valor', 10, 2 );