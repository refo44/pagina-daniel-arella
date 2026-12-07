// Editor side of the theme's dynamic blocks. Each block is rendered by PHP
// (render_callback). Presentation blocks show the same markup through
// ServerSideRender. The chess blocks have their own fields; the exercise
// keeps its nested diagram as inner blocks.
( function ( wp ) {
	const { registerBlockType, getBlockTypes } = wp.blocks;
	const { createElement: el, Fragment, useEffect } = wp.element;
	const { useBlockProps, InspectorControls, InnerBlocks, MediaUpload, MediaUploadCheck } = wp.blockEditor;
	const { PanelBody, SelectControl, TextControl, TextareaControl, Button, Notice } = wp.components;
	const ServerSideRender = wp.serverSideRender;

	const names = ( window.danielArellaBlocks && window.danielArellaBlocks.names ) || [];
	const registered = new Set( getBlockTypes().map( ( type ) => type.name ) );

	const preview = ( name, attributes ) =>
		el( ServerSideRender, { block: name, attributes, skipBlockSupportAttributes: true } );

	const field = ( Control, label, value, onChange, extra ) =>
		el( Control, Object.assign( { label, value: value || '', onChange, __nextHasNoMarginBottom: true }, extra || {} ) );

	// A diagram with an image and no alt text cannot be saved (docs/04 §7).
	function useAltLock( clientId, blocked ) {
		useEffect( () => {
			const editor = wp.data.dispatch( 'core/editor' );
			if ( ! editor || ! editor.lockPostSaving ) {
				return undefined;
			}
			const key = 'danielarella-chess-alt-' + clientId;
			if ( blocked ) {
				editor.lockPostSaving( key );
			} else {
				editor.unlockPostSaving( key );
			}
			return () => editor.unlockPostSaving( key );
		}, [ clientId, blocked ] );
	}

	const edits = {
		'danielarella/chess-notation': ( { attributes, setAttributes } ) =>
			el(
				'div',
				useBlockProps(),
				field( TextareaControl, 'Notación', attributes.notation, ( notation ) => setAttributes( { notation } ), {
					help: 'Ejemplo: 1. e4 e5 2. Nf3 Nc6',
				} )
			),

		'danielarella/chess-diagram': ( { attributes, setAttributes, clientId } ) => {
			const missingAlt = !! attributes.image && ! ( attributes.alt || '' ).trim();
			useAltLock( clientId, missingAlt );
			return el(
				'div',
				useBlockProps(),
				el(
					MediaUploadCheck,
					null,
					el( MediaUpload, {
						allowedTypes: [ 'image' ],
						onSelect: ( media ) => setAttributes( { image: media.url, alt: attributes.alt || media.alt || '' } ),
						render: ( { open } ) => el( Button, { variant: 'secondary', onClick: open }, attributes.image ? 'Cambiar diagrama' : 'Elegir diagrama' ),
					} )
				),
				attributes.image ? el( 'img', { src: attributes.image, alt: attributes.alt || '', width: 240, height: 240 } ) : null,
				field( TextControl, 'Texto alternativo (obligatorio)', attributes.alt, ( alt ) => setAttributes( { alt } ), {
					help: 'Describe la posición: piezas y casillas.',
				} ),
				missingAlt ? el( Notice, { status: 'warning', isDismissible: false }, 'El diagrama necesita un texto alternativo.' ) : null,
				field( TextControl, 'Pie', attributes.caption, ( caption ) => setAttributes( { caption } ) )
			);
		},

		'danielarella/contact-form': ( { attributes, setAttributes } ) =>
			el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Contacto' },
						field( TextControl, 'Correo destinatario', attributes.email, ( email ) => setAttributes( { email } ), {
							type: 'email',
							help: 'Con una dirección, el formulario se envía por mailto.',
						} )
					)
				),
				el( 'div', useBlockProps(), preview( 'danielarella/contact-form', attributes ) )
			),

		'danielarella/chess-exercise': ( { attributes, setAttributes } ) =>
			el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Ejercicio' },
						el( SelectControl, {
							label: 'Nivel',
							value: attributes.level,
							options: [ 'Principiante', 'Intermedio', 'Avanzado' ].map( ( level ) => ( { label: level, value: level } ) ),
							onChange: ( level ) => setAttributes( { level } ),
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					useBlockProps( { className: 'chess-exercise' } ),
					el( 'p', { className: 'chess-exercise__level' }, 'Nivel: ' + attributes.level ),
					field( TextareaControl, 'Enunciado', attributes.prompt, ( prompt ) => setAttributes( { prompt } ) ),
					el( InnerBlocks, {
						allowedBlocks: [ 'danielarella/chess-diagram' ],
						template: [ [ 'danielarella/chess-diagram' ] ],
					} ),
					field( TextareaControl, 'Solución: notación', attributes.solutionNotation, ( solutionNotation ) => setAttributes( { solutionNotation } ) ),
					field( TextareaControl, 'Solución: explicación', attributes.solutionText, ( solutionText ) => setAttributes( { solutionText } ) )
				)
			),
	};

	const saves = {
		'danielarella/chess-exercise': () => el( InnerBlocks.Content ),
	};

	names.forEach( ( name ) => {
		if ( registered.has( name ) ) {
			return;
		}
		registerBlockType( name, {
			edit:
				edits[ name ] ||
				( ( props ) => el( 'div', useBlockProps(), preview( name, props.attributes ) ) ),
			save: saves[ name ] || ( () => null ),
		} );
	} );
} )( window.wp );
