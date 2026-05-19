/* global eitBlockIaAdmin, jQuery */

( function ( $ ) {
	'use strict';

	$( function () {
		var $btn    = $( '#eit-block-ia-test-btn' );
		var $result = $( '#eit-block-ia-test-result' );

		$btn.on( 'click', function () {
			var apiKey = $( '#eit_block_ia_api_key' ).val();
			var model  = $( '#eit_block_ia_model' ).val();

			$btn.prop( 'disabled', true );
			$result.text( eitBlockIaAdmin.i18n.testing ).css( 'color', '#555' );

			$.ajax( {
				url:    eitBlockIaAdmin.ajaxUrl,
				method: 'POST',
				data:   {
					action:  'eit_block_ia_test_connection',
					nonce:   eitBlockIaAdmin.nonce,
					api_key: apiKey,
					model:   model,
				},
				success: function ( response ) {
					if ( response.success ) {
						$result
							.text( eitBlockIaAdmin.i18n.success )
							.css( 'color', '#00a32a' );
					} else {
						$result
							.text( eitBlockIaAdmin.i18n.error + response.data.message )
							.css( 'color', '#d63638' );
					}
				},
				error: function () {
					$result
						.text( eitBlockIaAdmin.i18n.error + 'Error de red.' )
						.css( 'color', '#d63638' );
				},
				complete: function () {
					$btn.prop( 'disabled', false );
				},
			} );
		} );
	} );
} )( jQuery );
