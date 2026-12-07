/**
 * Daniel Arella Core: block-editor panels for domain and SEO meta.
 *
 * Reads meta from 'core/editor' getEditedPostAttribute and writes it with
 * editPost({ meta }). No metabox, no build step (ADR 0026).
 */
( function ( wp, config ) {
	'use strict';

	if ( ! wp || ! config ) {
		return;
	}

	const el = wp.element.createElement;
	const { registerPlugin } = wp.plugins;
	const { PluginDocumentSettingPanel } = wp.editor;
	const { useSelect, useDispatch } = wp.data;
	const {
		TextControl,
		TextareaControl,
		ToggleControl,
		SelectControl,
		Button,
		Notice,
		BaseControl,
	} = wp.components;
	const { MediaUpload, MediaUploadCheck } = wp.blockEditor;
	const labels = config.labels;

	const EDITION_KEYS = [
		[ 'edition_label', 'text', labels.edition_label ],
		[ 'edition_year', 'text', labels.edition_year ],
		[ 'edition_publisher', 'text', labels.publisher ],
		[ 'edition_isbn', 'text', labels.isbn ],
		[ 'edition_format', 'text', labels.format ],
		[ 'edition_cover', 'media', labels.cover ],
		[ 'edition_pdf', 'media', labels.pdf ],
		[ 'edition_epub', 'media', labels.epub ],
		[ 'edition_rights_note', 'textarea', labels.rights ],
	];
	const LINK_KEYS = [
		[ 'link_label', labels.link_label ],
		[ 'link_url', labels.link_url ],
		[ 'link_source', labels.link_source ],
	];

	function emptyEdition() {
		return {
			edition_label: '',
			edition_year: '',
			edition_publisher: '',
			edition_isbn: '',
			edition_cover: 0,
			edition_format: '',
			edition_buy_links: [],
			edition_pdf: 0,
			edition_epub: 0,
			edition_rights_note: '',
		};
	}

	function MediaField( props ) {
		const id = parseInt( props.value, 10 ) || 0;
		return el(
			BaseControl,
			{ label: props.label, __nextHasNoMarginBottom: true },
			el(
				MediaUploadCheck,
				null,
				el( MediaUpload, {
					value: id,
					onSelect: ( media ) => props.onChange( media.id ),
					render: ( { open } ) =>
						el(
							'div',
							null,
							el(
								Button,
								{ variant: 'secondary', onClick: open },
								id ? '#' + id : labels.choose
							),
							id
								? el(
										Button,
										{
											variant: 'link',
											isDestructive: true,
											onClick: () => props.onChange( 0 ),
										},
										labels.remove
								  )
								: null
						),
				} )
			)
		);
	}

	function BookField( props ) {
		const books = useSelect(
			( select ) =>
				select( 'core' ).getEntityRecords( 'postType', 'book', {
					per_page: -1,
					status: 'publish,draft,future,pending,private',
					orderby: 'title',
					order: 'asc',
					_fields: 'id,title',
				} ),
			[]
		);
		const options = [ { label: labels.none, value: '0' } ].concat(
			( books || [] ).map( ( book ) => ( {
				label: book.title.rendered || '#' + book.id,
				value: String( book.id ),
			} ) )
		);
		return el( SelectControl, {
			label: props.label,
			value: String( props.value || 0 ),
			options,
			onChange: ( value ) => props.onChange( parseInt( value, 10 ) || 0 ),
			__nextHasNoMarginBottom: true,
		} );
	}

	function EditionsField( props ) {
		const editions = Array.isArray( props.value ) ? props.value : [];
		const update = ( index, patch ) =>
			props.onChange(
				editions.map( ( edition, i ) =>
					i === index ? Object.assign( {}, edition, patch ) : edition
				)
			);
		const remove = ( index ) =>
			props.onChange( editions.filter( ( edition, i ) => i !== index ) );

		return el(
			BaseControl,
			{ label: props.label, __nextHasNoMarginBottom: true },
			editions.map( ( edition, index ) => {
				const links = Array.isArray( edition.edition_buy_links )
					? edition.edition_buy_links
					: [];
				const setLinks = ( next ) =>
					update( index, { edition_buy_links: next } );
				return el(
					'fieldset',
					{ key: index, className: 'da-core-edition' },
					el( 'legend', null, labels.edition + ' ' + ( index + 1 ) ),
					EDITION_KEYS.map( ( [ key, input, label ] ) =>
						field( key, input, label, edition[ key ], ( value ) =>
							update( index, { [ key ]: value } )
						)
					),
					links.map( ( link, linkIndex ) =>
						el(
							'div',
							{ key: linkIndex, className: 'da-core-buy-link' },
							LINK_KEYS.map( ( [ key, label ] ) =>
								el( TextControl, {
									key,
									label,
									value: link[ key ] || '',
									onChange: ( value ) =>
										setLinks(
											links.map( ( item, i ) =>
												i === linkIndex
													? Object.assign( {}, item, {
															[ key ]: value,
													  } )
													: item
											)
										),
									__nextHasNoMarginBottom: true,
								} )
							),
							el(
								Button,
								{
									variant: 'link',
									isDestructive: true,
									onClick: () =>
										setLinks(
											links.filter(
												( item, i ) => i !== linkIndex
											)
										),
								},
								labels.remove
							)
						)
					),
					el(
						Button,
						{
							variant: 'secondary',
							onClick: () =>
								setLinks(
									links.concat( [
										{
											link_label: '',
											link_url: '',
											link_source: '',
										},
									] )
								),
						},
						labels.addLink
					),
					el(
						Button,
						{
							variant: 'link',
							isDestructive: true,
							onClick: () => remove( index ),
						},
						labels.remove
					)
				);
			} ),
			el(
				Button,
				{
					variant: 'primary',
					onClick: () =>
						props.onChange( editions.concat( [ emptyEdition() ] ) ),
				},
				labels.addEdition
			)
		);
	}

	function field( key, input, label, value, onChange ) {
		const common = { key, label, __nextHasNoMarginBottom: true };
		switch ( input ) {
			case 'textarea':
				return el(
					TextareaControl,
					Object.assign( common, { value: value || '', onChange } )
				);
			case 'url':
				return el(
					TextControl,
					Object.assign( common, {
						type: 'url',
						value: value || '',
						onChange,
					} )
				);
			case 'date':
				return el(
					TextControl,
					Object.assign( common, {
						type: 'date',
						value: value || '',
						onChange,
					} )
				);
			case 'number':
				return el(
					TextControl,
					Object.assign( common, {
						type: 'number',
						min: 0,
						value: String( value || 0 ),
						onChange: ( next ) => onChange( parseInt( next, 10 ) || 0 ),
					} )
				);
			case 'toggle':
				return el(
					ToggleControl,
					Object.assign( common, { checked: !! value, onChange } )
				);
			case 'book':
				return el( BookField, { key, label, value, onChange } );
			case 'media':
				return el( MediaField, { key, label, value, onChange } );
			case 'editions':
				return el( EditionsField, { key, label, value, onChange } );
			default:
				return el(
					TextControl,
					Object.assign( common, { value: value || '', onChange } )
				);
		}
	}

	function Fields( props ) {
		const { meta, postType, thumbnail } = useSelect( ( select ) => {
			const editor = select( 'core/editor' );
			return {
				meta: editor.getEditedPostAttribute( 'meta' ) || {},
				postType: editor.getCurrentPostType(),
				thumbnail: editor.getEditedPostAttribute( 'featured_media' ),
			};
		}, [] );
		const { editPost } = useDispatch( 'core/editor' );
		const set = ( key ) => ( value ) =>
			editPost( { meta: { [ key ]: value } } );
		const map = props.map( postType );
		if ( ! map ) {
			return null;
		}
		const keys = Object.keys( map );
		return el(
			PluginDocumentSettingPanel,
			{ name: props.name, title: props.title },
			props.notice &&
				config.thumbnailRequired.indexOf( postType ) !== -1 &&
				! thumbnail
				? el(
						Notice,
						{ status: 'warning', isDismissible: false },
						labels.thumbnail
				  )
				: null,
			keys.map( ( key ) =>
				field(
					key,
					map[ key ].input,
					map[ key ].label,
					meta[ key ],
					set( key )
				)
			)
		);
	}

	registerPlugin( 'da-core-domain', {
		render: () =>
			el( Fields, {
				name: 'da-core-domain',
				title: labels.domain,
				notice: true,
				map: ( type ) => config.fields[ type ] || null,
			} ),
	} );

	registerPlugin( 'da-core-seo', {
		render: () =>
			el( Fields, {
				name: 'da-core-seo',
				title: labels.seo,
				notice: false,
				map: () => config.seo,
			} ),
	} );
} )( window.wp, window.daCoreEditor );
