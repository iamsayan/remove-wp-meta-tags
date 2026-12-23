<?php
/**
 * Prints the rows of the settings screen.
 *
 * @package EasyHeaderFooter
 */

declare( strict_types=1 );

namespace Ehf\Admin;

use Ehf\Settings\Options;
use Ehf\Settings\Schema;
use Ehf\Support\Permissions;
use Ehf\Support\PhpRunner;

defined( 'ABSPATH' ) || exit;

/**
 * Renders settings rows.
 */
final class Fields {

	/**
	 * Saved settings.
	 *
	 * @var Options
	 */
	private Options $options;

	/**
	 * Set the settings to read.
	 *
	 * @param Options $options Saved settings.
	 */
	public function __construct( Options $options ) {
		$this->options = $options;
	}

	/**
	 * The HTML id of a field.
	 *
	 * @param string $key Option key.
	 */
	public static function id( string $key ): string {
		return 'ehf-' . str_replace( '_', '-', (string) preg_replace( '/^rm_/', '', $key ) );
	}

	/**
	 * Print a row: the label, the field and its help text.
	 *
	 * @param string $key  Option key.
	 * @param array  $text Texts from Layout.
	 * @phpstan-param array{label: string, help?: string, show_if?: string[], condition?: array{0: string, 1: string[]}} $text
	 */
	public function row( string $key, array $text ): void {
		$field = Schema::fields()[ $key ] ?? null;
		if ( null === $field ) {
			return;
		}

		$id   = self::id( $key );
		$help = $text['help'] ?? '';
		?>
		<div class="ehf-field ehf-field--<?php echo esc_attr( $field['type'] ); ?>"
			<?php if ( isset( $text['show_if'] ) ) : ?>
				data-show-if="<?php echo esc_attr( implode( ' ', array_map( array( self::class, 'id' ), $text['show_if'] ) ) ); ?>"
			<?php endif; ?>
			<?php if ( isset( $text['condition'] ) ) : ?>
				data-condition="<?php echo esc_attr( self::id( $text['condition'][0] ) ); ?>" data-values="<?php echo esc_attr( implode( ' ', $text['condition'][1] ) ); ?>"
			<?php endif; ?>
		>
			<div class="ehf-field__label">
				<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $text['label'] ); ?></label>
			</div>
			<div class="ehf-field__control">
				<?php $this->control( $key, $field['type'], $id, '' !== $help ? $id . '-help' : '' ); ?>
				<?php if ( '' !== $help ) : ?>
					<p class="ehf-field__help" id="<?php echo esc_attr( $id ); ?>-help"><?php echo esc_html( $help ); ?></p>
				<?php endif; ?>
				<?php $this->note( $key, $field['type'] ); ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Print the input of a field.
	 *
	 * @param string $key     Option key.
	 * @param string $type    Field type.
	 * @param string $id      HTML id.
	 * @param string $help_id HTML id of the help text, or ''.
	 */
	private function control( string $key, string $type, string $id, string $help_id ): void {
		$name     = Schema::OPTION . '[' . $key . ']';
		$value    = $this->options->get( $key );
		$disabled = ! $this->can_change( $key, $type );

		switch ( $type ) {
			case Schema::TOGGLE:
				$field = Schema::fields()[ $key ];
				if ( '' !== ( $field['off'] ?? '' ) ) {
					printf( '<input type="hidden" name="%s" value="%s" />', esc_attr( $name ), esc_attr( $field['off'] ?? '' ) );
				}
				?>
				<span class="ehf-toggle">
					<input type="checkbox" role="switch" class="ehf-toggle__input" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $field['on'] ?? '1' ); ?>" <?php $this->described_by( $help_id ); ?> <?php checked( $this->options->enabled( $key ) ); ?> <?php disabled( $disabled && ! $this->options->enabled( $key ) ); ?> />
					<span class="ehf-toggle__track" aria-hidden="true"></span>
				</span>
				<?php
				break;

			case Schema::SELECT:
				?>
				<select class="ehf-input" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" <?php $this->described_by( $help_id ); ?>>
					<?php foreach ( Layout::choices( $key ) as $choice => $label ) : ?>
						<option value="<?php echo esc_attr( (string) $choice ); ?>" <?php selected( $value, (string) $choice ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php
				break;

			case Schema::CODE:
			case Schema::CSS:
				?>
				<textarea class="ehf-input ehf-code" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="8" spellcheck="false" data-mode="<?php echo Schema::CSS === $type ? 'css' : 'html'; ?>" <?php $this->described_by( $help_id ); ?> <?php disabled( $disabled ); ?>><?php echo "\n" . esc_textarea( $value ); ?></textarea>
				<?php
				break;

			case Schema::POLICY:
				?>
				<textarea class="ehf-input ehf-input--policy" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="5" spellcheck="false" <?php $this->described_by( $help_id ); ?>><?php echo "\n" . esc_textarea( $value ); ?></textarea>
				<?php
				break;

			case Schema::PRIORITY:
				?>
				<input type="number" class="ehf-input ehf-input--small" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" min="0" max="99999" step="1" placeholder="10" <?php $this->described_by( $help_id ); ?> />
				<?php
				break;

			default:
				?>
				<input type="text" class="ehf-input" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" autocomplete="off" spellcheck="false" <?php $this->described_by( $help_id ); ?> />
				<?php
		}
	}

	/**
	 * Connect a field with its help text for screen readers.
	 *
	 * @param string $help_id HTML id of the help text, or ''.
	 */
	private function described_by( string $help_id ): void {
		if ( '' !== $help_id ) {
			echo 'aria-describedby="' . esc_attr( $help_id ) . '"';
		}
	}

	/**
	 * Print why a field cannot be changed, or a warning.
	 *
	 * @param string $key  Option key.
	 * @param string $type Field type.
	 */
	private function note( string $key, string $type ): void {
		$note = '';
		if ( 'rm_allow_php_exec' === $key && PhpRunner::is_blocked() ) {
			$note = __( 'PHP in your code does not run on this site: EHF_DISABLE_PHP in wp-config.php or the security settings of the server block it.', 'remove-wp-meta-tags' );
		} elseif ( ! $this->can_change( $key, $type ) ) {
			$note = Schema::TOGGLE === $type
				? __( 'You cannot turn this on: it needs an administrator who can add unfiltered HTML, and file editing must not be turned off in wp-config.php.', 'remove-wp-meta-tags' )
				: __( 'You cannot change this code. Your user account is not allowed to add unfiltered HTML.', 'remove-wp-meta-tags' );
		} elseif ( is_multisite() && $this->has_unapproved_php( $key, $type ) ) {
			$note = __( 'The PHP in this code is not approved, so it does not run. A super admin can approve it: read the code, turn Run PHP Code off and save, then turn it on and save again.', 'remove-wp-meta-tags' );
		} elseif ( 'rm_enable_hsts_cb' === $key && ! is_ssl() ) {
			$note = __( 'You opened this page without HTTPS, so your site may not be ready for this.', 'remove-wp-meta-tags' );
		}

		if ( '' !== $note ) {
			echo '<p class="ehf-field__note">' . esc_html( $note ) . '</p>';
		}
	}

	/**
	 * Whether a code field holds PHP that is not approved (see PhpRunner).
	 *
	 * @param string $key  Option key.
	 * @param string $type Field type.
	 */
	private function has_unapproved_php( string $key, string $type ): bool {
		$code = $this->options->get( $key );

		return in_array( $type, array( Schema::CODE, Schema::CSS ), true )
			&& $this->options->enabled( 'rm_allow_php_exec' )
			&& PhpRunner::contains_php( $code )
			&& ! in_array( PhpRunner::hash( $code ), $this->options->php_hashes(), true );
	}

	/**
	 * Whether the user may change a field (see Settings\Sanitizer).
	 *
	 * @param string $key  Option key.
	 * @param string $type Field type.
	 */
	private function can_change( string $key, string $type ): bool {
		if ( 'rm_allow_php_exec' === $key ) {
			return Permissions::run_php();
		}

		return Permissions::edit_code() || ! in_array( $type, array( Schema::CODE, Schema::CSS ), true );
	}
}
