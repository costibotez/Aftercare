<?php
namespace Aftercare\Admin;

use Aftercare\Core\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Invites administrators to review Aftercare on WordPress.org.
 *
 * Three places carry the invitation:
 * - a "Leave a review" link in the plugin's row on the Plugins screen, there
 *   from the moment the plugin is activated;
 * - a line in the admin footer of Aftercare screens;
 * - a dismissible notice on Aftercare screens once the plugin has been active
 *   for a while and setup is out of the way. "Maybe later" hides it for a
 *   month; "Leave a review" and "I already did" hide it for good.
 */
final class ReviewRequest {

	public const REVIEW_URL = 'https://wordpress.org/support/plugin/aftercare/reviews/#new-post';

	public const ACTIVATED_OPTION = 'aftercare_activated_at';
	public const STATE_OPTION     = 'aftercare_review_request';

	/** Days the plugin must be active before the notice first appears. */
	private const DELAY_DAYS = 14;

	/** Days "Maybe later" hides the notice for. */
	private const SNOOZE_DAYS = 30;

	public function register(): void {
		add_filter( 'plugin_row_meta', array( $this, 'add_row_meta' ), 10, 2 );
		add_filter( 'admin_footer_text', array( $this, 'footer_text' ) );
		add_action( 'admin_notices', array( $this, 'maybe_show_notice' ) );
		add_action( 'admin_post_aftercare_review_request', array( $this, 'handle_action' ) );
	}

	/**
	 * Records when the plugin was first activated. Kept across reactivations
	 * so deactivating and reactivating does not restart the delay.
	 */
	public static function record_activation(): void {
		if ( false === get_option( self::ACTIVATED_OPTION ) ) {
			add_option( self::ACTIVATED_OPTION, time(), '', false );
		}
	}

	/**
	 * @param string[] $links Row meta links.
	 * @param string   $file  Plugin basename of the row being rendered.
	 * @return string[]
	 */
	public function add_row_meta( $links, $file ) {
		if ( plugin_basename( AFTERCARE_FILE ) !== $file || ! is_array( $links ) ) {
			return $links;
		}
		$links[] = sprintf(
			'<a href="%1$s" target="_blank" rel="noopener" aria-label="%2$s">%3$s</a>',
			esc_url( self::REVIEW_URL ),
			esc_attr__( 'Leave a review for Aftercare on WordPress.org (opens in a new tab)', 'aftercare' ),
			esc_html__( 'Leave a review', 'aftercare' ) . ' <span aria-hidden="true" style="color:#ffb900;">&#9733;&#9733;&#9733;&#9733;&#9733;</span>'
		);
		return $links;
	}

	/**
	 * @param string $text Default footer text.
	 * @return string
	 */
	public function footer_text( $text ) {
		if ( ! $this->on_aftercare_screen() ) {
			return $text;
		}
		return wp_kses_post(
			sprintf(
				/* translators: %s: WordPress.org review URL */
				__( 'Enjoying Aftercare? Please <a href="%s" target="_blank" rel="noopener">leave a review on WordPress.org</a>. It helps other site owners find it.', 'aftercare' ),
				esc_url( self::REVIEW_URL )
			)
		);
	}

	public function maybe_show_notice(): void {
		if ( ! current_user_can( Menu::CAP ) || ! $this->on_aftercare_screen() ) {
			return;
		}

		// Sites that had Aftercare before this feature have no activation
		// date: start counting from now.
		$activated = (int) get_option( self::ACTIVATED_OPTION, 0 );
		if ( $activated <= 0 ) {
			self::record_activation();
			return;
		}
		if ( time() - $activated < self::DELAY_DAYS * DAY_IN_SECONDS ) {
			return;
		}

		// Leave the screen to the setup guide while it is still showing.
		if ( '' === (string) Options::get( 'api_key' ) && ! get_option( 'aftercare_onboarding_dismissed' ) ) {
			return;
		}

		$state = get_option( self::STATE_OPTION, array() );
		$state = is_array( $state ) ? $state : array();
		if ( ! empty( $state['done'] ) ) {
			return;
		}
		if ( ! empty( $state['snoozed_until'] ) && time() < (int) $state['snoozed_until'] ) {
			return;
		}

		$review_url = $this->action_url( 'review' );
		$later_url  = $this->action_url( 'later' );
		$done_url   = $this->action_url( 'done' );

		echo '<div class="notice notice-info aftercare-review-request">';
		echo '<p><strong>' . esc_html__( 'Is Aftercare keeping an eye on your site?', 'aftercare' ) . '</strong></p>';
		echo '<p>' . esc_html__( 'You have been using Aftercare for a couple of weeks. If it has helped you, a short review on WordPress.org would mean a lot and helps other site owners find it.', 'aftercare' ) . '</p>';
		echo '<p>';
		echo '<a class="button button-primary" href="' . esc_url( $review_url ) . '" target="_blank" rel="noopener">' . esc_html__( 'Leave a review', 'aftercare' ) . '</a> ';
		echo '<a class="button" href="' . esc_url( $later_url ) . '">' . esc_html__( 'Maybe later', 'aftercare' ) . '</a> ';
		echo '<a href="' . esc_url( $done_url ) . '" style="margin-left:6px;">' . esc_html__( 'I already did', 'aftercare' ) . '</a>';
		echo '</p>';
		echo '</div>';
	}

	public function handle_action(): void {
		if ( ! current_user_can( Menu::CAP ) ) {
			wp_die( esc_html__( 'You do not have permission to do that.', 'aftercare' ) );
		}
		check_admin_referer( 'aftercare_review_request' );

		$choice = isset( $_GET['choice'] ) ? sanitize_key( wp_unslash( $_GET['choice'] ) ) : '';

		if ( 'later' === $choice ) {
			update_option( self::STATE_OPTION, array( 'snoozed_until' => time() + self::SNOOZE_DAYS * DAY_IN_SECONDS ), false );
		} elseif ( 'review' === $choice || 'done' === $choice ) {
			update_option( self::STATE_OPTION, array( 'done' => 1 ), false );
		}

		if ( 'review' === $choice ) {
			// phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- the destination is the fixed WordPress.org review page.
			wp_redirect( self::REVIEW_URL );
			exit;
		}

		$back = wp_get_referer();
		wp_safe_redirect( $back ? $back : admin_url( 'admin.php?page=aftercare' ) );
		exit;
	}

	private function action_url( string $choice ): string {
		return wp_nonce_url(
			admin_url( 'admin-post.php?action=aftercare_review_request&choice=' . $choice ),
			'aftercare_review_request'
		);
	}

	private function on_aftercare_screen(): bool {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		return $screen && str_contains( (string) $screen->id, 'aftercare' );
	}
}
