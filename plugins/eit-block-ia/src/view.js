/**
 * Frontend chat widget — viewScript del bloque EIT IA Chat.
 *
 * Lee la configuración del elemento .eit-ia-data que render.php inyecta
 * en la página y construye el widget de chat flotante.
 */

( function () {
	'use strict';

	const dataEl = document.querySelector( '.eit-ia-data' );

	if ( ! dataEl ) {
		return;
	}

	let config;
	try {
		config = JSON.parse( dataEl.dataset.config );
	} catch ( e ) {
		return;
	}

	const { restUrl, nonce, placeholder, i18n } = config;

	// -------------------------------------------------------------------------
	// Helper para crear elementos DOM.
	// -------------------------------------------------------------------------

	/**
	 * @param {string}               tag
	 * @param {Record<string,string>} attrs
	 * @param {HTMLElement[]}         children
	 * @return {HTMLElement}
	 */
	function el( tag, attrs, children ) {
		attrs    = attrs    || {};
		children = children || [];

		const node = document.createElement( tag );

		Object.keys( attrs ).forEach( ( key ) => {
			if ( key === 'className' ) {
				node.className = attrs[ key ];
			} else if ( key === 'textContent' ) {
				node.textContent = attrs[ key ];
			} else {
				node.setAttribute( key, attrs[ key ] );
			}
		} );

		children.forEach( ( child ) => node.appendChild( child ) );

		return node;
	}

	// -------------------------------------------------------------------------
	// Construcción del widget.
	// -------------------------------------------------------------------------

	function buildWidget() {
		// Botón flotante de activación.
		const toggleBtn = el( 'button', {
			className:       'eit-ia-toggle',
			'aria-label':    i18n.closeLabel,
			'aria-expanded': 'false',
			type:            'button',
		} );

		toggleBtn.innerHTML =
			'<svg class="eit-ia-icon-chat" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>' +
			'<svg class="eit-ia-icon-close" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>';

		// Panel principal del chat.
		const panel = el( 'div', {
			className:    'eit-ia-panel',
			role:         'dialog',
			'aria-modal': 'false',
			'aria-label': 'Chat IA',
		} );
		panel.hidden = true;

		// Cabecera del panel.
		const header   = el( 'div', { className: 'eit-ia-header' } );
		const titleEl  = el( 'span', { className: 'eit-ia-title', textContent: 'Asistente IA' } );
		const closeBtn = el( 'button', {
			className:    'eit-ia-close',
			'aria-label': i18n.closeLabel,
			textContent:  '×',
			type:         'button',
		} );
		header.appendChild( titleEl );
		header.appendChild( closeBtn );

		// Área de mensajes.
		const messages = el( 'div', {
			className:       'eit-ia-messages',
			role:            'log',
			'aria-live':     'polite',
			'aria-relevant': 'additions',
		} );

		// Mensaje de bienvenida inicial.
		addMessage( messages, 'assistant', i18n.welcome );

		// Área de entrada de texto.
		const inputArea = el( 'div', { className: 'eit-ia-input-area' } );
		const input     = el( 'input', {
			type:         'text',
			className:    'eit-ia-input',
			placeholder:  placeholder || i18n.inputLabel,
			'aria-label': i18n.inputLabel,
			maxlength:    '500',
		} );
		const sendBtn = el( 'button', {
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

		// Wrapper raíz del widget.
		const wrapper = el( 'div', { className: 'eit-ia-widget' } );
		wrapper.appendChild( panel );
		wrapper.appendChild( toggleBtn );

		document.body.appendChild( wrapper );

		// -----------------------------------------------------------------------
		// Eventos de apertura / cierre.
		// -----------------------------------------------------------------------

		const openPanel = () => {
			panel.hidden = false;
			toggleBtn.setAttribute( 'aria-expanded', 'true' );
			input.focus();
		};

		const closePanel = () => {
			panel.hidden = true;
			toggleBtn.setAttribute( 'aria-expanded', 'false' );
			toggleBtn.focus();
		};

		toggleBtn.addEventListener( 'click', () => {
			if ( toggleBtn.getAttribute( 'aria-expanded' ) === 'true' ) {
				closePanel();
			} else {
				openPanel();
			}
		} );

		closeBtn.addEventListener( 'click', closePanel );

		panel.addEventListener( 'keydown', ( e ) => {
			if ( e.key === 'Escape' ) {
				closePanel();
			}
		} );

		// -----------------------------------------------------------------------
		// Envío de mensajes.
		// -----------------------------------------------------------------------

		const handleSend = async () => {
			const text = input.value.trim();
			if ( ! text ) return;

			input.value      = '';
			input.disabled   = true;
			sendBtn.disabled = true;

			addMessage( messages, 'user', text );
			const thinkingEl = addMessage( messages, 'assistant', i18n.thinking, true );

			try {
				const reply = await callApi( text );
				thinkingEl.remove();
				addMessage( messages, 'assistant', reply );
			} catch ( err ) {
				thinkingEl.remove();
				addMessage( messages, 'error', err.message || i18n.error );
			} finally {
				input.disabled   = false;
				sendBtn.disabled = false;
				input.focus();
			}
		};

		sendBtn.addEventListener( 'click', handleSend );

		input.addEventListener( 'keydown', ( e ) => {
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
	 * @param {string}      role       'user' | 'assistant' | 'error'
	 * @param {string}      text
	 * @param {boolean}     isTemp
	 * @return {HTMLElement}
	 */
	function addMessage( container, role, text, isTemp = false ) {
		const className =
			'eit-ia-msg eit-ia-msg--' + role + ( isTemp ? ' eit-ia-msg--thinking' : '' );

		const msg = el( 'div', { className } );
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
	 * @param {string} message
	 * @return {Promise<string>}
	 */
	async function callApi( message ) {
		const response = await fetch( restUrl, {
			method:  'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce':   nonce,
			},
			body: JSON.stringify( { message } ),
		} );

		const data = await response.json();

		if ( ! response.ok ) {
			throw new Error( data.message || i18n.error );
		}

		return data.response;
	}

	// -------------------------------------------------------------------------
	// Inicialización.
	// -------------------------------------------------------------------------

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', buildWidget );
	} else {
		buildWidget();
	}
} )();
