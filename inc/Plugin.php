<?php
/**
 * The plugin: builds its services and registers them.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf;

use Ehf\Settings\Options;
use Ehf\Support\PhpRunner;

defined( 'ABSPATH' ) || exit;

/**
 * Main class.
 */
final class Plugin {

	/**
	 * The only instance.
	 *
	 * @var Plugin|null
	 */
	private static ?Plugin $instance = null;

	/**
	 * Whether boot() ran.
	 *
	 * @var bool
	 */
	private bool $booted = false;

	/**
	 * Saved settings.
	 *
	 * @var Options
	 */
	private Options $options;

	/**
	 * Use instance().
	 */
	private function __construct() {
		$this->options = new Options();
	}

	/**
	 * The plugin instance.
	 */
	public static function instance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * The saved settings.
	 */
	public function options(): Options {
		return $this->options;
	}

	/**
	 * Register every service. Runs once.
	 */
	public function boot(): void {
		if ( $this->booted ) {
			return;
		}
		$this->booted = true;

		foreach ( $this->services() as $service ) {
			$service->register();
		}

		/**
		 * Runs when the plugin has added its hooks.
		 *
		 * @since 4.0.0
		 */
		do_action( 'ehf/loaded' );
	}

	/**
	 * The services this request needs.
	 *
	 * @return Service[]
	 */
	private function services(): array {
		$runner   = new PhpRunner( $this->options );
		$services = array(
			new Frontend\HeadCleanup( $this->options ),
			new Frontend\Features( $this->options ),
			new Frontend\SecurityHeaders( $this->options ),
			new Frontend\UserEnumeration( $this->options ),
			new Frontend\Assets( $this->options ),
			new Frontend\CodeInjector( $this->options, $runner ),
			new Frontend\SnippetPrinter( $this->options, $runner ),
			new Frontend\AmpCode( $this->options, $runner ),
			new Frontend\OutputBuffer( $this->options ),
		);

		if ( is_admin() ) {
			$services[] = new Lifecycle();
			$services[] = new Admin\SettingsPage( $this->options );
			$services[] = new Admin\SnippetsTab();
			$services[] = new Admin\Tools( $this->options );
			$services[] = new Admin\MetaBox();
			$services[] = new Admin\Notices();
			$services[] = new Admin\PluginLinks();
		}

		return $services;
	}
}
