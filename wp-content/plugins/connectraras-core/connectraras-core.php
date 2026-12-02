<?php
/**
 * Plugin Name: Connect Raras Core
 * Description: Tipos de conteudo do congresso (Parceiros, Projetos, Palestrantes, Programacao e Posteres).
 * Version: 0.7.0
 * Author: Laboratorio de Inteligencia em Saude
 * Text Domain: connectraras
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once plugin_dir_path( __FILE__ ) . 'inc/parceiros.php';
require_once plugin_dir_path( __FILE__ ) . 'inc/projetos.php';
require_once plugin_dir_path( __FILE__ ) . 'inc/palestrantes.php';
require_once plugin_dir_path( __FILE__ ) . 'inc/sessoes.php';
require_once plugin_dir_path( __FILE__ ) . 'inc/ordenar.php';
require_once plugin_dir_path( __FILE__ ) . 'inc/menu-admin.php';