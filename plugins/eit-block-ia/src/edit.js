import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import { TextControl, Placeholder, Icon } from '@wordpress/components';

import './editor.scss';

/**
 * @param {Object}   props               Block props.
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Setter.
 */
export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( { className: 'wp-block-eit-block-ia' } );
	const { placeholder } = attributes;

	return (
		<div { ...blockProps }>
			<Placeholder
				icon={ <Icon icon="format-chat" /> }
				label={ __( 'EIT IA Chat', 'eit-block-ia' ) }
				instructions={ __(
					'El widget de chat flotante aparecerá en la esquina inferior derecha de la página. Requiere API Key y instrucciones configuradas en Ajustes › EIT IA.',
					'eit-block-ia'
				) }
			>
				<TextControl
					label={ __( 'Texto de bienvenida del chat', 'eit-block-ia' ) }
					help={ __(
						'Texto placeholder que verá el usuario al abrir el chat.',
						'eit-block-ia'
					) }
					value={ placeholder }
					onChange={ ( value ) =>
						setAttributes( { placeholder: value } )
					}
					__nextHasNoMarginBottom
				/>
			</Placeholder>
		</div>
	);
}
