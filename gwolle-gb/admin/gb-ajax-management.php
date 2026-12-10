<?php
/*
 * ajax.php
 * Processes AJAX requests on admin pages.
 */


if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


/*
 * Add JavaScript to the admin Footer so we can do Ajax.
 */
add_action( 'admin_footer', 'gwolle_gb_ajax_javascript' );
function gwolle_gb_ajax_javascript() {
	if ( ! current_user_can('gwolle_gb_moderate_comments') ) {
		return;
	}

	// Set Your Nonce
	$ajax_nonce = wp_create_nonce( 'gwolle_gb_ajax' ); ?>

	<script>
	jQuery( document ).ready( function( $ ) {

		// page-entries.php
		jQuery( '#gwolle_gb_entries .gwolle_gb_actions a' ).on( 'click', function(event) {

			// Do not do anything here...
			var parent_class = jQuery(this).parent().hasClass('gwolle_gb_edit');
			if (parent_class) {
				//console.log('gwolle_gb_edit');
				return;
			}
			var parent_class = jQuery(this).parent().hasClass('gwolle_gb_ajax');
			if (parent_class) {
				//console.log('gwolle_gb_ajax');
				return;
			}


			// Set up data to send
			var a_el_id = jQuery(this).attr('id');
			var entry_id = a_el_id;
			entry_id = entry_id.replace(/uncheck_/,'');
			entry_id = entry_id.replace(/check_/,'');
			entry_id = entry_id.replace(/spam_/,'');
			entry_id = entry_id.replace(/trash_/,'');
			var setter = a_el_id.replace(new RegExp( "_" + entry_id, "g"), '');

			var data = {
				action: 'gwolle_gb_ajax',
				security: '<?php echo esc_attr( $ajax_nonce ); ?>',
				id: entry_id,
				setter: setter,
			};


			// Set Ajax icon on visible
			jQuery( 'tr#entry_' + entry_id + ' .gwolle_gb_ajax' ).css('display', 'inline-block');


			// Do the actual request
			jQuery.post( ajaxurl, data, function( response ) {
				response = response.trim();

				// Set classes accordingly
				if ( response == setter ) { // We got what we wanted

					// Countdown counter in admin menu, toolbar and top menu
					var gwolle_gb_menu_counter = jQuery('li#toplevel_page_gwolle-gb-gwolle-gb a.menu-top span.awaiting-mod span').text();
					var old_gwolle_gb_menu_counter = new Number( gwolle_gb_menu_counter );
					var new_gwolle_gb_menu_counter = old_gwolle_gb_menu_counter - 1;

					switch ( response ) {
						// Possible classes: checked visible spam trash unchecked invisible
						case 'uncheck':
							jQuery( 'tr#entry_' + entry_id ).addClass('unchecked invisible').removeClass('checked visible spam trash');
							break;
						case 'check':
							jQuery( 'tr#entry_' + entry_id ).addClass('checked visible').removeClass('unchecked invisible spam trash');
							jQuery( 'li#toplevel_page_gwolle-gb-gwolle-gb span.awaiting-mod span' ).text( new_gwolle_gb_menu_counter );
							jQuery( 'li#wp-admin-bar-gwolle-gb span.awaiting-mod.pending-count' ).text( new_gwolle_gb_menu_counter );
							jQuery( 'ul.subsubsub span.count.gwolle_gb_new' ).text( '(' + new_gwolle_gb_menu_counter + ')' );
							break;
						case 'spam':
							jQuery( 'tr#entry_' + entry_id ).addClass('spam invisible').removeClass('checked visible trash');
							break;
						case 'trash':
							jQuery( 'tr#entry_' + entry_id ).addClass('trash invisible').removeClass('checked visible spam');
							break;
						}

				} else if ( response === 'nochange' ) {
					// do nothing, nothing was changed.
				} else {
					// Error or unexpected answer...
					jQuery( 'tr#entry_' + entry_id + ' .gwolle_gb_ajax a' ).append(' (error)');
				}

				// Hide Ajax icon again
				jQuery( 'tr#entry_' + entry_id + ' .gwolle_gb_ajax' ).css('display', 'none');
			});

			event.preventDefault();
		});


		// page-editor.php
		jQuery( '#gwolle_gb_editor .gwolle_gb_actions a' ).on( 'click', function(event) {

			// Do not do anything here...
			var parent_class = jQuery(this).parent().hasClass('gwolle_gb_ajax');
			if (parent_class) {
				//console.log('gwolle_gb_ajax');
				return;
			}


			// Set up data to send
			var a_el_id = jQuery(this).attr('id');
			var entry_id = a_el_id;
			entry_id = entry_id.replace(/uncheck_/,'');
			entry_id = entry_id.replace(/check_/,'');
			entry_id = entry_id.replace(/spam_/,'');
			entry_id = entry_id.replace(/trash_/,'');
			var setter = a_el_id.replace(new RegExp( "_" + entry_id, "g"), '');

			var data = {
				action: 'gwolle_gb_ajax',
				security: '<?php echo esc_attr( $ajax_nonce ); ?>',
				id: entry_id,
				setter: setter,
			};


			// Set Ajax icon on visible
			jQuery( '.gwolle_gb_ajax' ).css('display', 'inline-block');


			// Do the actual request
			jQuery.post( ajaxurl, data, function( response ) {
				response = response.trim();

				// Set classes accordingly
				if ( response === setter ) { // We got what we wanted

					// Countdown counter in admin menu, toolbar
					var gwolle_gb_menu_counter = jQuery('li#toplevel_page_gwolle-gb-gwolle-gb a.menu-top span.awaiting-mod span').text();
					var old_gwolle_gb_menu_counter = new Number( gwolle_gb_menu_counter );
					var new_gwolle_gb_menu_counter = old_gwolle_gb_menu_counter - 1;

					switch ( response ) {
						case 'check':
							jQuery( 'input[name="gwolle_gb_status"]' ).val('publish');
							jQuery( 'input.gwolle-gb-status-publish' ).prop('checked', true);
							jQuery( 'label.gwolle-gb-remove' ).addClass('gwolle-gb-hide');
							jQuery( '.gwolle-gb-editor-heading .h3-visible' ).css('display', 'block');
							jQuery( '.gwolle-gb-editor-heading .h3-invisible' ).css('display', 'none');
							jQuery( 'li#toplevel_page_gwolle-gb-gwolle-gb span.awaiting-mod span' ).text( new_gwolle_gb_menu_counter );
							jQuery( 'li#wp-admin-bar-gwolle-gb span.awaiting-mod.pending-count' ).text( new_gwolle_gb_menu_counter );
							break;
						case 'uncheck':
							jQuery( 'input[name="gwolle_gb_status"]' ).val('moderate');
							jQuery( 'input.gwolle-gb-status-moderate' ).prop('checked', true);
							jQuery( 'label.gwolle-gb-remove' ).addClass('gwolle-gb-hide');
							jQuery( '.gwolle-gb-editor-heading .h3-visible' ).css('display', 'none');
							jQuery( '.gwolle-gb-editor-heading .h3-invisible' ).css('display', 'block');
							break;
						case 'spam':
							jQuery( 'input[name="gwolle_gb_status"]' ).val('spam');
							jQuery( 'input.gwolle-gb-status-spam' ).prop('checked', true);
							jQuery( 'label.gwolle-gb-remove' ).addClass('gwolle-gb-hide');
							jQuery( '.gwolle-gb-editor-heading .h3-visible' ).css('display', 'none');
							jQuery( '.gwolle-gb-editor-heading .h3-invisible' ).css('display', 'block');
							break;
						case 'trash':
							jQuery( 'input[name="gwolle_gb_status"]' ).val('trash');
							jQuery( 'input.gwolle-gb-status-trash' ).prop('checked', true);
							jQuery( 'label.gwolle-gb-remove' ).removeClass('gwolle-gb-hide');
							jQuery( '.gwolle-gb-editor-heading .h3-visible' ).css('display', 'none');
							jQuery( '.gwolle-gb-editor-heading .h3-invisible' ).css('display', 'block');
							break;
						}

				} else if ( response === 'nochange' ) {
					// do nothing, nothing was changed.
				} else {
					// Error or unexpected answer...
					jQuery( '.gwolle_gb_ajax a' ).append(' (error)');
				}

				// Hide Ajax icon again
				jQuery( '.gwolle_gb_ajax' ).css('display', 'none');
			});

			event.preventDefault();
		});


		// Dashboard Widget
		jQuery( '#gwolle_gb_dashboard .row-actions a' ).on( 'click', function(event) {

			// Do not do anything here...
			var parent_class = jQuery(this).parent().hasClass('gwolle_gb_edit');
			if (parent_class) {
				//console.log('gwolle_gb_edit');
				return;
			}
			var parent_class = jQuery(this).parent().hasClass('gwolle_gb_ajax');
			if (parent_class) {
				//console.log('gwolle_gb_ajax');
				return;
			}


			// Set up data to send
			var a_el_id = jQuery(this).attr('id');
			var entry_id = a_el_id;
			entry_id = entry_id.replace(/check_/,'');
			entry_id = entry_id.replace(/spam_/,'');
			entry_id = entry_id.replace(/trash_/,'');
			var setter = a_el_id.replace(new RegExp( "_" + entry_id, "g"), '');

			var data = {
				action: 'gwolle_gb_ajax',
				security: '<?php echo esc_attr( $ajax_nonce ); ?>',
				id: entry_id,
				setter: setter,
			};


			// Set Ajax icon on visible
			jQuery( '.gwolle-gb-dashboard div#entry_' + entry_id + ' .gwolle_gb_ajax' ).css('display', 'inline-block');


			// Do the actual request
			jQuery.post( ajaxurl, data, function( response ) {
				response = response.trim();

				if ( response === setter ) { // We got what we wanted
					// Remove entry from widget
					jQuery( '.gwolle-gb-dashboard div#entry_' + entry_id ).slideUp();
				} else {
					// Error or unexpected answer...
					jQuery( '.gwolle-gb-dashboard div#entry_' + entry_id + ' .gwolle_gb_ajax a' ).append(' (error)');
				}
			});

			event.preventDefault();
		});

	});
	</script>
	<?php
}


/*
 * Callback function for handling the Ajax requests that are generated from the JavaScript above in gwolle_gb_ajax_javascript
 */
add_action( 'wp_ajax_gwolle_gb_ajax', 'gwolle_gb_ajax_callback' );
function gwolle_gb_ajax_callback() {

	if ( ! current_user_can('gwolle_gb_moderate_comments') ) {
		echo 'error';
		die();
	}

	check_ajax_referer( 'gwolle_gb_ajax', 'security' );

	/* Check Nonce */
	$verified = false;
	if ( isset($_POST['security']) ) {
		$verified = wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['security'] ) ), 'gwolle_gb_ajax' );
	}
	if ( $verified === false ) {
		// Nonce is invalid.
		esc_html_e('The Nonce did not validate. Please reload the page and try again.', 'gwolle-gb');
		die();
	}

	if (isset($_POST['id'])) {
		$id = (int) $_POST['id'];
	}
	if (isset($_POST['setter'])) {
		$setter = (string) $_POST['setter'];
	}


	if ( isset($id) && $id > 0 && isset($setter) && strlen($setter) > 0) {
		$entry = new gwolle_gb_entry();
		$result = $entry->load( $id );
		if ( ! $result ) {
			echo 'error, no such entry.';
			die();
		}

		$old_status = $entry->get_status();

		switch ($setter) {
			case 'uncheck':
				if ( $old_status !== 'moderate' ) {
					$entry->set_status( 'moderate' );
					$result = $entry->save();
					if ($result ) {
						$response = 'uncheck';
						gwolle_gb_add_log_entry( $entry->get_id(), 'entry-unchecked' );
					} else {
						$response = 'error';
					}
				} else {
					$response = 'nochange';
				}
				break;

			case 'check':
				if ( $old_status !== 'publish' ) {
					$entry->set_status( 'publish' );
					$user_id = get_current_user_id(); // returns 0 if no current user
					$entry->set_checkedby( $user_id );
					$result = $entry->save();
					if ($result ) {
						$response = 'check';
						gwolle_gb_add_log_entry( $entry->get_id(), 'entry-checked' );
						gwolle_gb_mail_author_on_moderation( $entry );
					} else {
						$response = 'error';
					}
				} else {
					$response = 'nochange';
				}
				break;

			case 'spam':
				if ( $old_status !== 'spam' ) {
					$entry->set_status( 'spam' );
					$result = $entry->save();
					if ($result ) {
						$response = 'spam';
						gwolle_gb_add_log_entry( $entry->get_id(), 'marked-as-spam' );
						gwolle_gb_akismet( $entry, 'submit-spam' );
					} else {
						$response = 'error';
					}
				} else {
					$response = 'nochange';
				}
				break;

			case 'trash':
				if ( $old_status !== 'trash' ) {
					$entry->set_status( 'trash' );
					$result = $entry->save();
					if ($result ) {
						$response = 'trash';
						gwolle_gb_add_log_entry( $entry->get_id(), 'entry-trashed' );
					} else {
						$response = 'error';
					}
				} else {
					$response = 'nochange';
				}
				break;

			default:
				$response = 'nochange';
				break;
		}

		do_action( 'gwolle_gb_save_entry_admin', $entry );

	} else {
		$response = 'error';
	}

	echo $response;
	die(); // this is required to return a proper result

}
