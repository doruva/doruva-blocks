<?php
/**
 * Local profile photos: lets an author use an image from the media library
 * instead of an external avatar service. Used by author bios and by
 * structured data plugins that read get_avatar_url().
 *
 * @package Doruva_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Local avatars.
 */
class Doruva_Blocks_Avatars {

	const META = 'doruva_blocks_avatar_id';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_filter( 'pre_get_avatar_data', array( __CLASS__, 'avatar_data' ), 10, 2 );
		add_action( 'show_user_profile', array( __CLASS__, 'field' ) );
		add_action( 'edit_user_profile', array( __CLASS__, 'field' ) );
		add_action( 'personal_options_update', array( __CLASS__, 'save' ) );
		add_action( 'edit_user_profile_update', array( __CLASS__, 'save' ) );
	}

	/**
	 * Resolves a user ID from the avatar argument.
	 *
	 * @param mixed $id_or_email User, ID, email, post or comment.
	 * @return int
	 */
	private static function user_id( $id_or_email ) {
		if ( is_numeric( $id_or_email ) ) {
			return (int) $id_or_email;
		}
		if ( $id_or_email instanceof WP_User ) {
			return (int) $id_or_email->ID;
		}
		if ( $id_or_email instanceof WP_Post ) {
			return (int) $id_or_email->post_author;
		}
		if ( $id_or_email instanceof WP_Comment ) {
			return (int) $id_or_email->user_id;
		}
		if ( is_string( $id_or_email ) && is_email( $id_or_email ) ) {
			$user = get_user_by( 'email', $id_or_email );
			return $user ? (int) $user->ID : 0;
		}
		return 0;
	}

	/**
	 * Uses the local photo when one is set.
	 *
	 * @param array $args        Avatar arguments.
	 * @param mixed $id_or_email Identifier.
	 * @return array
	 */
	public static function avatar_data( $args, $id_or_email ) {
		$user_id = self::user_id( $id_or_email );
		if ( ! $user_id ) {
			return $args;
		}
		$attachment = (int) get_user_meta( $user_id, self::META, true );
		if ( ! $attachment ) {
			return $args;
		}
		$size = isset( $args['size'] ) ? (int) $args['size'] : 96;
		$src  = wp_get_attachment_image_src( $attachment, $size > 150 ? 'medium' : 'thumbnail' );
		if ( $src ) {
			$args['url']          = $src[0];
			$args['found_avatar'] = true;
		}
		return $args;
	}

	/**
	 * Profile field.
	 *
	 * @param WP_User $user User.
	 */
	public static function field( $user ) {
		if ( ! current_user_can( 'edit_user', $user->ID ) ) {
			return;
		}
		$value = (int) get_user_meta( $user->ID, self::META, true );
		wp_nonce_field( 'doruva_blocks_avatar', 'doruva_blocks_avatar_nonce' );
		?>
		<h2><?php esc_html_e( 'Profile photo', 'doruva-blocks' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><label for="doruva-blocks-avatar"><?php esc_html_e( 'Media library image ID', 'doruva-blocks' ); ?></label></th>
				<td>
					<?php
					if ( $value ) {
						echo wp_get_attachment_image( $value, array( 64, 64 ), false, array( 'style' => 'border-radius:50%;vertical-align:middle;margin-right:12px' ) );
					}
					?>
					<input type="number" min="0" class="small-text" id="doruva-blocks-avatar" name="doruva_blocks_avatar" value="<?php echo esc_attr( $value ? $value : '' ); ?>">
					<p class="description"><?php esc_html_e( 'Shown instead of an external avatar in author bios and structured data. Leave empty to use the default avatar.', 'doruva-blocks' ); ?></p>
				</td>
			</tr>
		</table>
		<?php
	}

	/**
	 * Whether the current user may set this image as an avatar.
	 *
	 * @param int $attachment_id Attachment ID.
	 * @param int $user_id       Profile being saved.
	 * @return bool
	 */
	public static function may_use( $attachment_id, $user_id ) {
		// The image that is already set stays allowed, so saving a profile never drops an avatar an administrator chose.
		if ( (int) get_user_meta( $user_id, self::META, true ) === $attachment_id ) {
			return true;
		}
		// Images the current user can edit (their own uploads, or any image for editors and administrators).
		if ( current_user_can( 'edit_post', $attachment_id ) || (int) get_post_field( 'post_author', $attachment_id ) === get_current_user_id() ) {
			return true;
		}
		// Images attached to published content are public anyway.
		$parent = (int) wp_get_post_parent_id( $attachment_id );
		return $parent && 'publish' === get_post_status( $parent ) && is_post_type_viewable( get_post_type( $parent ) );
	}

	/**
	 * Saves the profile field.
	 *
	 * @param int $user_id User ID.
	 */
	public static function save( $user_id ) {
		if ( ! current_user_can( 'edit_user', $user_id ) ) {
			return;
		}
		if ( ! isset( $_POST['doruva_blocks_avatar_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['doruva_blocks_avatar_nonce'] ) ), 'doruva_blocks_avatar' ) ) {
			return;
		}
		$value = isset( $_POST['doruva_blocks_avatar'] ) ? absint( wp_unslash( $_POST['doruva_blocks_avatar'] ) ) : 0;
		if ( $value && wp_attachment_is_image( $value ) && self::may_use( $value, $user_id ) ) {
			update_user_meta( $user_id, self::META, $value );
		} else {
			delete_user_meta( $user_id, self::META );
		}
	}
}
