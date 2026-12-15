<?php

namespace Chisel\Timber;

use Timber\Timber;
use Twig\Cache\FilesystemCache;
use Twig\Environment;

/**
 * Compiled Twig templates cache.
 *
 * @package Chisel
 */
final class TwigCache extends FilesystemCache {

	/**
	 * Cache keys already worked out in this request. Timber builds a Twig environment for every render.
	 *
	 * @var array<string, string>
	 */
	private static array $keys = array();

	/**
	 * Class constructor.
	 *
	 * @param string      $directory The folder for the compiled templates.
	 * @param Environment $twig      The Twig environment.
	 */
	public function __construct( string $directory, private Environment $twig ) {
		parent::__construct( $directory, self::FORCE_BYTECODE_INVALIDATION );
	}

	/**
	 * Key the compiled file by the template content. Deploys can keep the original file dates (e.g. rsync -a),
	 * so dates can't tell if a template has changed.
	 *
	 * The Twig classes and the Timber version are part of the key, because the compiled code depends on how
	 * the functions and filters are registered there.
	 *
	 * @param string $name       The template name.
	 * @param string $class_name The compiled template class name.
	 *
	 * @return string
	 */
	public function generateKey( string $name, string $class_name ): string { // phpcs:ignore WordPress.NamingConventions.ValidFunctionName.MethodNameInvalid -- Twig method name.
		static $functions_hash = null;

		if ( null === $functions_hash ) {
			$functions_hash = Timber::$version;

			foreach ( array( '/core/WP/Twig.php', '/custom/app/WP/Twig.php' ) as $file ) {
				$path            = get_template_directory() . $file;
				$functions_hash .= is_file( $path ) ? md5_file( $path ) : '';
			}
		}

		if ( ! isset( self::$keys[ $class_name ] ) ) {
			$code = $this->twig->getLoader()->getSourceContext( $name )->getCode();

			self::$keys[ $class_name ] = parent::generateKey( $name, $class_name . md5( $code ) . $functions_hash );
		}

		return self::$keys[ $class_name ];
	}

	/**
	 * Write the compiled file. If that fails, Twig runs the compiled code from memory instead of breaking the page.
	 *
	 * @param string $key     The compiled file path.
	 * @param string $content The compiled code.
	 *
	 * @return void
	 */
	public function write( string $key, string $content ): void {
		try {
			parent::write( $key, $content );
		} catch ( \RuntimeException $e ) {
			return;
		}
	}
}
