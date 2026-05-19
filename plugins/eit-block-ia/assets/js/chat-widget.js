/* global eitBlockIaData */

( function () {
	'use strict';

	if ( typeof eitBlockIaData === 'undefined' ) {
		return;
	}

	const { restUrl, nonce, placeholder, i18n } = eitBlockIaData;

	// -------------------------------------------------------------------------
	// Helpers DOM.
	// -------------------------------------------------------------------------

	/**
	 * Crea un elemento DOM con atributos y children opcionales.
	 *
	 * @param {string} tag
	 * @param {Object} attrs
	 * @param {Array}  children
	 * @return {HTMLElement}
	 */
	function el( tag, attrs, children ) {
		attrs    = attrs    || {};
		children = children || [];

		const node = document.createElement( tag );

		Object.keys( attrs ).forEach( function ( key ) {
			if ( 'className' === key ) {
				node.className = attrs[ key ];
			} else if ( 'textContent' === key ) {
				node.textContent = attrs[ key ];
			} else {
				node.setAttribute( key, attrs[ key ] );
			}
		} );

		children.forEach( function ( child ) {
			node.appendChild( child );
		} );

		return node;
	}

	// -------------------------------------------------------------------------
	// Construcción del widget.
	// -------------------------------------------------------------------------

	function buildWidget() {
		// Botón flotante de activación.
		var toggleBtn = el( 'button', {
			className:     'eit-ia-toggle',
			'aria-label':  i18n.closeLabel,
			'aria-expanded': 'false',
			type:          'button',
		} );

		toggleBtn.innerHTML =
			'<svg class="eit-ia-icon-chat" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>' +
			'<svg class="eit-ia-icon-close" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>';

		// Panel del chat.
		var panel = el( 'div', {
			className:    'eit-ia-panel',
			role:         'dialog',
			'aria-modal': 'false',
			'aria-label': 'Chat IA',
		} );
		panel.hidden = true;

		// Cabecera.
		var header   = el( 'div', { className: 'eit-ia-header' } );
		var titleEl  = el( 'span', { className: 'eit-ia-title', textContent: 'Asistente IA' } );
		var closeBtn = el( 'button', {
			className:    'eit-ia-close',
			'aria-label': i18n.closeLabel,
			textContent:  '×',
			type:         'button',
		} );
		header.appendChild( titleEl );
		header.appendChild( closeBtn );

		// Área de mensajes.
		var messages = el( 'div', {
			className:       'eit-ia-messages',
			role:            'log',
			'aria-live':     'polite',
			'aria-relevant': 'additions',
		} );

		// Mensaje de bienvenida.
		addMessage( messages, 'assistant', i18n.welcome );

		// Área de entrada.
		var inputArea = el( 'div', { className: 'eit-ia-input-area' } );
		var input     = el( 'input', {
			type:         'text',
			className:    'eit-ia-input',
			placeholder:  placeholder || i18n.inputLabel,
			'aria-label': i18n.inputLabel,
			maxlength:    '500',
		} );
		var sendBtn = el( 'button', {
			className:    'eit-ia-send',
			'aria-label': i18n.send,
			type:         'button',
		} );
		sendBtn.innerHTML =
			'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>';

		inputArea.appendChild( input );
		inputArea.appendChild( sendBtn );

		panel.appendChild( header );
		panel.appendChild( messages );
		panel.appendChild( inputArea );

		// Wrapper raíz.
		var wrapper = el( 'div', { className: 'eit-ia-widget' } );
		wrapper.appendChild( panel );
		wrapper.appendChild( toggleBtn );

		document.body.appendChild( wrapper );

		// -----------------------------------------------------------------------
		// Lógica de apertura/cierre.
		// -----------------------------------------------------------------------

		function openPanel() {
			panel.hidden = false;
			toggleBtn.setAttribute( 'aria-expanded', 'true' );
			input.focus();
		}

		function closePanel() {
			panel.hidden = true;
			toggleBtn.setAttribute( 'aria-expanded', 'false' );
			toggleBtn.focus();
		}

		toggleBtn.addEventListener( 'click', function () {
			if ( toggleBtn.getAttribute( 'aria-expanded' ) === 'true' ) {
				closePanel();
			} else {
				openPanel();
			}
		} );

		closeBtn.addEventListener( 'click', closePanel );

		panel.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				closePanel();
			}
		} );

		// -----------------------------------------------------------------------
		// Envío de mensajes.
		// -----------------------------------------------------------------------

		function handleSend() {
			var text = input.value.trim();

			if ( ! text ) {
				return;
			}

			input.value      = '';
			input.disabled   = true;
			sendBtn.disabled = true;

			addMessage( messages, 'user', text );

			var thinkingEl = addMessage( messages, 'assistant', i18n.thinking, true );

			callApi( text )
				.then( function ( reply ) {
					thinkingEl.remove();
					addMessage( messages, 'assistant', reply );
				} )
				.catch( function ( err ) {
					thinkingEl.remove();
					addMessage( messages, 'error', err.message || i18n.error );
				} )
				.finally( function () {
					input.disabled   = false;
					sendBtn.disabled = false;
					input.focus();
				} );
		}

		sendBtn.addEventListener( 'click', handleSend );

		input.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Enter' && ! e.shiftKey ) {
				e.preventDefault();
				handleSend();
			}
		} );
	}

	// -------------------------------------------------------------------------
	// Helpers de mensajes.
	// -------------------------------------------------------------------------

	/**
	 * Añade un mensaje al área de chat y devuelve el elemento creado.
	 *
	 * @param {HTMLElement} container
	 * @param {string}      role      'user' | 'assistant' | 'error'
	 * @param {string}      text
	 * @param {boolean}     isTemp    Si true, añade clase de "pensando".
	 * @return {HTMLElement}
	 */
	function addMessage( container, role, text, isTemp ) {
		var className = 'eit-ia-msg eit-ia-msg--' + role;

		if ( isTemp ) {
			className += ' eit-ia-msg--thinking';
		}

		var msg = el( 'div', { className: className } );

		// textContent evita cualquier inyección de HTML desde Claude.
		msg.textContent = text;

		container.appendChild( msg );
		container.scrollTop = container.scrollHeight;

		return msg;
	}

	// -------------------------------------------------------------------------
	// Llamada al endpoint REST.
	// -------------------------------------------------------------------------

	/**
	 * Envía el mensaje al endpoint REST de WordPress y resuelve con la respuesta.
	 *
	 * @param {string} message
	 * @return {Promise<string>}
	 */
	function callApi( message ) {
		return fetch( restUrl, {
			method:  'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce':   nonce,
			},
			body: JSON.stringify( { message: message } ),
		} )
			.then( function ( response ) {
				return response.json().then( function ( data ) {
					if ( ! response.ok ) {
						throw new Error( data.message || i18n.error );
					}

					return data.response;
				} );
			} );
	}

	// -------------------------------------------------------------------------
	// Init.
	// -------------------------------------------------------------------------

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', buildWidget );
	} else {
		buildWidget();
	}
} )();
