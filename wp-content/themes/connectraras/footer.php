<?php $outro_idioma = cr_other_language(); ?>

<footer class="border-t border-roxo/20 px-6 py-10 text-center text-sm">
	<p>
		&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> Connect Raras &middot;
		<?php cr_e( 'Laboratório de Inteligência em Saúde' ); ?>
	</p>
</footer>

<!-- Botoes flutuantes (canto inferior direito) -->
<div class="fixed right-4 bottom-4 z-50 flex items-center gap-3">
	<button
		type="button"
		data-theme-toggle
		aria-label="<?php echo esc_attr( cr_t( 'Alternar tema claro/escuro' ) ); ?>"
		title="<?php echo esc_attr( cr_t( 'Alternar tema claro/escuro' ) ); ?>"
		class="flex h-11 w-11 items-center justify-center rounded-full bg-superficie/90 text-tinta shadow-lg ring-1 ring-roxo/30 backdrop-blur transition hover:scale-105 hover:ring-roxo"
	>
		<!-- Lua: aparece no tema claro -->
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 dark:hidden" aria-hidden="true">
			<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
		</svg>
		<!-- Sol: aparece no tema escuro -->
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hidden h-5 w-5 dark:block" aria-hidden="true">
			<circle cx="12" cy="12" r="4"></circle>
			<path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
		</svg>
	</button>

	<?php if ( $outro_idioma ) : ?>
		<a
			href="<?php echo esc_url( $outro_idioma['url'] ); ?>"
			hreflang="<?php echo esc_attr( $outro_idioma['slug'] ); ?>"
			lang="<?php echo esc_attr( $outro_idioma['slug'] ); ?>"
			aria-label="<?php echo esc_attr( cr_t( 'Mudar idioma' ) ); ?>"
			title="<?php echo esc_attr( cr_t( 'Mudar idioma' ) ); ?>"
			class="flex h-11 items-center gap-2 rounded-full bg-superficie/90 px-4 text-sm font-bold text-tinta shadow-lg ring-1 ring-roxo/30 backdrop-blur transition hover:scale-105 hover:ring-roxo"
		>
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
				<circle cx="12" cy="12" r="10"></circle>
				<path d="M2 12h20"></path>
				<path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
			</svg>
			<span><?php echo esc_html( strtoupper( substr( $outro_idioma['slug'], 0, 2 ) ) ); ?></span>
		</a>
	<?php endif; ?>
</div>

<?php wp_footer(); ?>
</body>
</html>