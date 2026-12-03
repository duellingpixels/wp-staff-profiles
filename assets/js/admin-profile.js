/* WP Staff Profiles — Admin User Profile */
( function( $ ) {
	'use strict';

	$( document ).ready( function() {
		var frame;

		// Photo uploader
		$( '#wsp-upload-photo' ).on( 'click', function( e ) {
			e.preventDefault();

			if ( frame ) {
				frame.open();
				return;
			}

			frame = wp.media( {
				title: 'Select Profile Photo',
				button: { text: 'Use as Profile Photo' },
				multiple: false,
				library: { type: 'image' },
			} );

			frame.on( 'select', function() {
				var attachment = frame.state().get( 'selection' ).first().toJSON();
				var url = attachment.sizes && attachment.sizes.medium
					? attachment.sizes.medium.url
					: attachment.url;

				$( '#wsp-photo-id' ).val( attachment.id );
				$( '#wsp-photo-img' ).attr( 'src', url );
				$( '#wsp-photo-preview' ).show();
				$( '#wsp-remove-photo' ).show();
				$( '#wsp-upload-photo' ).text( 'Change Photo' );
			} );

			frame.open();
		} );

		$( '#wsp-remove-photo' ).on( 'click', function( e ) {
			e.preventDefault();
			$( '#wsp-photo-id' ).val( '' );
			$( '#wsp-photo-img' ).attr( 'src', '' );
			$( '#wsp-photo-preview' ).hide();
			$( this ).hide();
			$( '#wsp-upload-photo' ).text( 'Upload Photo' );
		} );

		// Live character count for bio
		$( '#wsp_bio' ).on( 'input', function() {
			var len = $( this ).val().length;
			var limit = 200;
			var $hint = $( '.wsp-char-count[data-wsp-field="wsp_bio"]' );
			var msg = len + ' characters entered. Gallery cards truncate bio at ' + limit + ' characters. Full bio is shown on single profile cards.';
			$hint.text( msg );
			$hint.toggleClass( 'wsp-over-limit', len > limit );
		} ).trigger( 'input' );

		// Live line count for skills
		$( '#wsp_skills' ).on( 'input', function() {
			var lines = $( this ).val().split( '\n' ).filter( function( l ) { return l.trim() !== ''; } );
			var count = lines.length;
			var limit = 5;
			var $hint = $( '.wsp-line-count[data-wsp-field="wsp_skills"]' );
			var msg = count + ' skills entered. Gallery cards display a maximum of ' + limit + ' skills. All skills are shown on single profile cards.';
			$hint.text( msg );
			$hint.toggleClass( 'wsp-over-limit', count > limit );
		} ).trigger( 'input' );

		// Live line count for experience
		$( '#wsp_experience' ).on( 'input', function() {
			var lines = $( this ).val().split( '\n' ).filter( function( l ) { return l.trim() !== ''; } );
			var count = lines.length;
			var limit = 3;
			var $hint = $( '.wsp-line-count[data-wsp-field="wsp_experience"]' );
			var msg = count + ' items entered. Gallery cards display a maximum of ' + limit + ' experience items. All items are shown on single profile cards.';
			$hint.text( msg );
			$hint.toggleClass( 'wsp-over-limit', count > limit );
		} ).trigger( 'input' );
	} );
} )( jQuery );
