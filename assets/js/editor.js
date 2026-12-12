/**
 * Doruva Blocks – editor UI.
 *
 * Every block is dynamic (rendered by PHP). The editor shows a live server
 * preview and all content is edited in the block sidebar, so a block can never
 * end up with "unexpected or invalid content". The hero block keeps its
 * heading, text and buttons as normal inner blocks for inline editing.
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var sprintf = wp.i18n.sprintf;
	var be = wp.blockEditor;
	var c = wp.components;
	var useSelect = wp.data.useSelect;
	var ServerSideRender = wp.serverSideRender;
	var palette = ( window.doruvaBlocks && window.doruvaBlocks.palette ) || [];

	/* ------------------------------------------------------------------ */
	/* Field controls                                                     */
	/* ------------------------------------------------------------------ */

	function ImageField( props ) {
		var media = useSelect( function ( select ) {
			return props.value ? select( 'core' ).getMedia( props.value ) : null;
		}, [ props.value ] );
		var thumb = media && media.media_details && media.media_details.sizes && ( media.media_details.sizes.thumbnail || media.media_details.sizes.medium );
		var src = thumb ? thumb.source_url : ( media ? media.source_url : '' );

		return el( c.BaseControl, { label: props.label, className: 'doruva-blocks-image-field', __nextHasNoMarginBottom: true },
			el( 'div', { className: 'doruva-blocks-image-field__row' },
				src ? el( 'img', { src: src, alt: '', className: 'doruva-blocks-image-field__thumb' } ) : null,
				el( be.MediaUploadCheck, null,
					el( be.MediaUpload, {
						allowedTypes: [ 'image' ],
						value: props.value,
						onSelect: function ( m ) {
							props.onChange( m.id );
						},
						render: function ( o ) {
							return el( c.Button, { variant: 'secondary', onClick: o.open }, props.value ? __( 'Replace image', 'doruva-blocks' ) : __( 'Choose image', 'doruva-blocks' ) );
						}
					} )
				),
				props.value ? el( c.Button, { variant: 'link', isDestructive: true, onClick: function () {
					props.onChange( 0 );
				} }, __( 'Remove', 'doruva-blocks' ) ) : null
			)
		);
	}

	function VideoField( props ) {
		var media = useSelect( function ( select ) {
			return props.value ? select( 'core' ).getMedia( props.value ) : null;
		}, [ props.value ] );
		var name = media ? ( media.title && media.title.rendered ? media.title.rendered : media.source_url ) : '';

		return el( c.BaseControl, { label: props.label, className: 'doruva-blocks-image-field', __nextHasNoMarginBottom: true },
			el( 'div', { className: 'doruva-blocks-image-field__row' },
				name ? el( 'span', { className: 'doruva-blocks-video-field__name' }, String( name ).replace( /<[^>]+>/g, '' ) ) : null,
				el( be.MediaUploadCheck, null,
					el( be.MediaUpload, {
						allowedTypes: [ 'video' ],
						value: props.value,
						onSelect: function ( m ) {
							props.onChange( m.id );
						},
						render: function ( o ) {
							return el( c.Button, { variant: 'secondary', onClick: o.open }, props.value ? __( 'Replace video', 'doruva-blocks' ) : __( 'Choose video', 'doruva-blocks' ) );
						}
					} )
				),
				props.value ? el( c.Button, { variant: 'link', isDestructive: true, onClick: function () {
					props.onChange( 0 );
				} }, __( 'Remove', 'doruva-blocks' ) ) : null
			)
		);
	}

	function Field( props ) {
		var f = props.field;
		var value = props.value;
		var onChange = props.onChange;
		switch ( f.type ) {
			case 'textarea':
			case 'svg':
				return el( c.TextareaControl, {
					label: f.label,
					help: f.help,
					value: value || '',
					rows: f.type === 'svg' ? 6 : ( f.rows || 3 ),
					className: f.type === 'svg' ? 'doruva-blocks-code' : undefined,
					onChange: onChange,
					__nextHasNoMarginBottom: true
				} );
			case 'number':
				return el( c.TextControl, {
					label: f.label,
					help: f.help,
					type: 'number',
					step: f.step || 'any',
					value: value === undefined || value === null ? '' : value,
					onChange: function ( v ) {
						onChange( v === '' ? '' : Number( v ) );
					},
					__nextHasNoMarginBottom: true
				} );
			case 'toggle':
				return el( c.ToggleControl, { label: f.label, checked: !! value, onChange: onChange, __nextHasNoMarginBottom: true } );
			case 'select':
				return el( c.SelectControl, { label: f.label, help: f.help, value: value || '', options: f.options, onChange: onChange, __nextHasNoMarginBottom: true } );
			case 'image':
				return el( ImageField, { label: f.label, value: value, onChange: onChange } );
			case 'video':
				return el( VideoField, { label: f.label, value: value, onChange: onChange } );
			case 'url':
				return el( c.TextControl, { label: f.label, help: f.help, type: 'url', value: value || '', onChange: onChange, __nextHasNoMarginBottom: true } );
			default:
				return el( c.TextControl, { label: f.label, help: f.help, value: value || '', onChange: onChange, __nextHasNoMarginBottom: true } );
		}
	}

	/* ------------------------------------------------------------------ */
	/* Repeater                                                           */
	/* ------------------------------------------------------------------ */

	function Repeater( props ) {
		var items = Array.isArray( props.items ) ? props.items : [];
		var update = function ( index, key, value ) {
			var next = items.map( function ( item, i ) {
				if ( i !== index ) {
					return item;
				}
				var copy = Object.assign( {}, item );
				copy[ key ] = value;
				return copy;
			} );
			props.onChange( next );
		};
		var move = function ( index, dir ) {
			var next = items.slice();
			var target = index + dir;
			if ( target < 0 || target >= next.length ) {
				return;
			}
			var tmp = next[ target ];
			next[ target ] = next[ index ];
			next[ index ] = tmp;
			props.onChange( next );
		};
		var remove = function ( index ) {
			props.onChange( items.filter( function ( item, i ) {
				return i !== index;
			} ) );
		};
		var add = function () {
			props.onChange( items.concat( [ {} ] ) );
		};

		return el( Fragment, null,
			items.map( function ( item, index ) {
				var title = item[ props.titleKey ] ? String( item[ props.titleKey ] ).replace( /<[^>]+>/g, '' ) : sprintf( /* translators: %d: item number. */ __( 'Item %d', 'doruva-blocks' ), index + 1 );
				return el( c.PanelBody, { key: index, title: ( index + 1 ) + '. ' + title, initialOpen: false, className: 'doruva-blocks-item' },
					props.fields.map( function ( f ) {
						return el( 'div', { key: f.key, className: 'doruva-blocks-field' },
							el( Field, { field: f, value: item[ f.key ], onChange: function ( v ) {
								update( index, f.key, v );
							} } )
						);
					} ),
					el( 'div', { className: 'doruva-blocks-item__actions' },
						el( c.Button, { size: 'small', variant: 'tertiary', icon: 'arrow-up-alt2', label: __( 'Move up', 'doruva-blocks' ), disabled: index === 0, onClick: function () {
							move( index, -1 );
						} } ),
						el( c.Button, { size: 'small', variant: 'tertiary', icon: 'arrow-down-alt2', label: __( 'Move down', 'doruva-blocks' ), disabled: index === items.length - 1, onClick: function () {
							move( index, 1 );
						} } ),
						el( c.Button, { size: 'small', variant: 'tertiary', isDestructive: true, onClick: function () {
							remove( index );
						} }, __( 'Remove', 'doruva-blocks' ) )
					)
				);
			} ),
			el( c.PanelBody, { className: 'doruva-blocks-add', opened: true },
				el( c.Button, { variant: 'secondary', icon: 'plus', onClick: add }, props.addLabel || __( 'Add item', 'doruva-blocks' ) )
			)
		);
	}

	/* ------------------------------------------------------------------ */
	/* Shared edit for server-rendered blocks                             */
	/* ------------------------------------------------------------------ */

	function colorOptions() {
		var opts = palette.map( function ( p ) {
			return { label: p.name, value: p.slug };
		} );
		if ( ! opts.length ) {
			opts = [ { label: 'base', value: 'base' }, { label: 'contrast', value: 'contrast' } ];
		}
		return opts;
	}

	function settingControls( settings, attributes, setAttributes ) {
		return settings.map( function ( s ) {
			var value = attributes[ s.key ];
			var set = function ( v ) {
				var o = {};
				o[ s.key ] = v;
				setAttributes( o );
			};
			if ( s.type === 'select' ) {
				return el( c.SelectControl, { key: s.key, label: s.label, value: value, options: s.options, onChange: set, __nextHasNoMarginBottom: true } );
			}
			if ( s.type === 'color' ) {
				return el( c.SelectControl, { key: s.key, label: s.label, value: value, options: colorOptions(), onChange: set, __nextHasNoMarginBottom: true } );
			}
			if ( s.type === 'range' ) {
				return el( c.RangeControl, { key: s.key, label: s.label, value: value, min: s.min, max: s.max, step: s.step || 1, onChange: set, __nextHasNoMarginBottom: true } );
			}
			return el( 'div', { key: s.key, className: 'doruva-blocks-field' }, el( Field, { field: s, value: value, onChange: set } ) );
		} );
	}

	function makeEdit( name, config ) {
		return function ( props ) {
			var a = props.attributes;
			var blockProps = be.useBlockProps( { className: 'doruva-blocks-preview' } );
			var panels = [];
			if ( config.settings && config.settings.length ) {
				panels.push( el( c.PanelBody, { key: 'settings', title: __( 'Settings', 'doruva-blocks' ), initialOpen: ! ( config.repeater || config.repeaters ) }, settingControls( config.settings, a, props.setAttributes ) ) );
			}
			( config.repeaters || ( config.repeater ? [ config.repeater ] : [] ) ).forEach( function ( rep, ri ) {
				panels.push( el( c.PanelBody, { key: 'items-' + rep.attr, title: rep.title, initialOpen: ri === 0, className: 'doruva-blocks-items' },
					rep.help ? el( 'p', { className: 'doruva-blocks-help' }, rep.help ) : null,
					el( Repeater, {
						items: a[ rep.attr ],
						fields: rep.fields,
						titleKey: rep.titleKey,
						addLabel: rep.addLabel,
						onChange: function ( v ) {
							var o = {};
							o[ rep.attr ] = v;
							props.setAttributes( o );
						}
					} )
				) );
			} );
			return el( Fragment, null,
				el( be.InspectorControls, null, panels ),
				el( 'div', blockProps,
					el( ServerSideRender, { block: name, attributes: a, httpMethod: 'POST', skipBlockSupportAttributes: true } )
				)
			);
		};
	}

	/* ------------------------------------------------------------------ */
	/* Block definitions                                                  */
	/* ------------------------------------------------------------------ */

	var L = {
		title: __( 'Title', 'doruva-blocks' ),
		text: __( 'Text', 'doruva-blocks' ),
		image: __( 'Image', 'doruva-blocks' ),
		link: __( 'Link URL', 'doruva-blocks' ),
		linkText: __( 'Link text', 'doruva-blocks' )
	};

	var configs = {
		'doruva-blocks/logo-wall': {
			settings: [
				{ key: 'label', label: __( 'Label above the logos', 'doruva-blocks' ), type: 'text' },
				{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Marquee', 'doruva-blocks' ), value: 'marquee' }, { label: __( 'Grid', 'doruva-blocks' ), value: 'grid' } ] },
				{ key: 'tone', label: __( 'Tone', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Muted', 'doruva-blocks' ), value: 'muted' }, { label: __( 'Full contrast', 'doruva-blocks' ), value: 'contrast' } ] },
				{ key: 'speed', label: __( 'Seconds per loop', 'doruva-blocks' ), type: 'range', min: 10, max: 120 }
			],
			repeater: { attr: 'logos', title: __( 'Logos', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add logo', 'doruva-blocks' ), fields: [
				{ key: 'name', label: __( 'Company name (used as accessible label)', 'doruva-blocks' ) },
				{ key: 'svg', label: __( 'SVG code', 'doruva-blocks' ), type: 'svg', help: __( 'Paste an SVG that uses currentColor. Scripts and external references are removed.', 'doruva-blocks' ) },
				{ key: 'url', label: L.link, type: 'url' }
			] }
		},
		'doruva-blocks/stats': {
			settings: [
				{ key: 'tone', label: __( 'Tone', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'On light background', 'doruva-blocks' ), value: 'light' }, { label: __( 'On dark background', 'doruva-blocks' ), value: 'dark' } ] },
				{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 1, max: 4 }
			],
			repeater: { attr: 'items', title: __( 'Figures', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add figure', 'doruva-blocks' ), fields: [
				{ key: 'value', label: __( 'Number', 'doruva-blocks' ), type: 'number' },
				{ key: 'decimals', label: __( 'Decimals', 'doruva-blocks' ), type: 'number', step: 1 },
				{ key: 'prefix', label: __( 'Before the number (e.g. %)', 'doruva-blocks' ) },
				{ key: 'suffix', label: __( 'After the number (e.g. +, pts)', 'doruva-blocks' ) },
				{ key: 'label', label: __( 'Label', 'doruva-blocks' ) },
				{ key: 'note', label: __( 'Context / source', 'doruva-blocks' ), type: 'textarea', rows: 2 }
			] }
		},
		'doruva-blocks/tabs': {
			settings: [
				{ key: 'label', label: __( 'Accessible name of the tab list', 'doruva-blocks' ), type: 'text' }
			],
			repeater: { attr: 'items', title: __( 'Tabs', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add tab', 'doruva-blocks' ), fields: [
				{ key: 'label', label: __( 'Tab label', 'doruva-blocks' ) },
				{ key: 'title', label: L.title },
				{ key: 'text', label: L.text, type: 'textarea' },
				{ key: 'points', label: __( 'Points (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 4 },
				{ key: 'mediaId', label: L.image, type: 'image' },
				{ key: 'linkText', label: L.linkText },
				{ key: 'linkUrl', label: L.link, type: 'url' }
			] }
		},
		'doruva-blocks/testimonials': {
			settings: [
				{ key: 'tone', label: __( 'Tone', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'On light background', 'doruva-blocks' ), value: 'light' }, { label: __( 'On dark background', 'doruva-blocks' ), value: 'dark' } ] }
			],
			repeater: { attr: 'items', title: __( 'Quotes', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add quote', 'doruva-blocks' ), fields: [
				{ key: 'quote', label: __( 'Quote', 'doruva-blocks' ), type: 'textarea', rows: 5 },
				{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
				{ key: 'role', label: __( 'Role', 'doruva-blocks' ) },
				{ key: 'company', label: __( 'Company', 'doruva-blocks' ) },
				{ key: 'mediaId', label: __( 'Photo', 'doruva-blocks' ), type: 'image' }
			] }
		},
		'doruva-blocks/case-cards': {
			settings: [
				{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Grid', 'doruva-blocks' ), value: 'grid' }, { label: __( 'Large list', 'doruva-blocks' ), value: 'list' } ] }
			],
			repeater: { attr: 'items', title: __( 'Case studies', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add case study', 'doruva-blocks' ), fields: [
				{ key: 'title', label: L.title },
				{ key: 'client', label: __( 'Client', 'doruva-blocks' ) },
				{ key: 'sector', label: __( 'Sector', 'doruva-blocks' ) },
				{ key: 'metric', label: __( 'Headline result (e.g. +4.4 pts)', 'doruva-blocks' ) },
				{ key: 'metricLabel', label: __( 'What the result measures', 'doruva-blocks' ) },
				{ key: 'mediaId', label: L.image, type: 'image' },
				{ key: 'url', label: L.link, type: 'url' },
				{ key: 'linkText', label: L.linkText }
			] }
		},
		'doruva-blocks/process': {
			settings: [
				{ key: 'variant', label: __( 'Style', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Numbered steps', 'doruva-blocks' ), value: 'steps' }, { label: __( 'Timeline (label = year)', 'doruva-blocks' ), value: 'timeline' } ] }
			],
			repeater: { attr: 'steps', title: __( 'Steps', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add step', 'doruva-blocks' ), fields: [
				{ key: 'label', label: __( 'Label (duration or year)', 'doruva-blocks' ) },
				{ key: 'title', label: L.title },
				{ key: 'text', label: L.text, type: 'textarea' }
			] }
		},
		'doruva-blocks/pricing': {
			settings: [
				{ key: 'toggle', label: __( 'Show a switch between two price sets', 'doruva-blocks' ), type: 'toggle' },
				{ key: 'labelA', label: __( 'First set label', 'doruva-blocks' ), type: 'text' },
				{ key: 'labelB', label: __( 'Second set label', 'doruva-blocks' ), type: 'text' }
			],
			repeater: { attr: 'plans', title: __( 'Plans', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add plan', 'doruva-blocks' ), fields: [
				{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
				{ key: 'badge', label: __( 'Badge', 'doruva-blocks' ) },
				{ key: 'description', label: __( 'Description', 'doruva-blocks' ), type: 'textarea' },
				{ key: 'price', label: __( 'Price', 'doruva-blocks' ) },
				{ key: 'period', label: __( 'Price note (period, terms)', 'doruva-blocks' ) },
				{ key: 'priceAlt', label: __( 'Price (second set)', 'doruva-blocks' ) },
				{ key: 'periodAlt', label: __( 'Price note (second set)', 'doruva-blocks' ) },
				{ key: 'features', label: __( 'Included (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 5 },
				{ key: 'ctaText', label: __( 'Button text', 'doruva-blocks' ) },
				{ key: 'ctaUrl', label: __( 'Button URL', 'doruva-blocks' ), type: 'url' },
				{ key: 'featured', label: __( 'Highlight this plan', 'doruva-blocks' ), type: 'toggle' }
			] }
		},
		'doruva-blocks/team': {
			settings: [
				{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 2, max: 4 }
			],
			repeater: { attr: 'people', title: __( 'People', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add person', 'doruva-blocks' ), fields: [
				{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
				{ key: 'role', label: __( 'Role', 'doruva-blocks' ) },
				{ key: 'bio', label: __( 'Short bio', 'doruva-blocks' ), type: 'textarea' },
				{ key: 'mediaId', label: __( 'Portrait', 'doruva-blocks' ), type: 'image' },
				{ key: 'url', label: __( 'Profile URL', 'doruva-blocks' ), type: 'url' },
				{ key: 'linkLabel', label: L.linkText }
			] }
		},
		'doruva-blocks/facts': {
			settings: [
				{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 1, max: 4 }
			],
			repeater: { attr: 'items', title: __( 'Facts', 'doruva-blocks' ), titleKey: 'term', addLabel: __( 'Add fact', 'doruva-blocks' ), fields: [
				{ key: 'term', label: __( 'Term', 'doruva-blocks' ) },
				{ key: 'value', label: __( 'Value', 'doruva-blocks' ), type: 'textarea', rows: 2 }
			] }
		},
		'doruva-blocks/location': {
			settings: [
				{ key: 'title', label: L.title },
				{ key: 'pinLabel', label: __( 'Label next to the map pin', 'doruva-blocks' ) },
				{ key: 'address', label: __( 'Address (one line per row)', 'doruva-blocks' ), type: 'textarea' },
				{ key: 'hours', label: __( 'Hours (one line per row)', 'doruva-blocks' ), type: 'textarea' },
				{ key: 'phone', label: __( 'Phone', 'doruva-blocks' ) },
				{ key: 'email', label: __( 'Email', 'doruva-blocks' ) },
				{ key: 'mapUrl', label: __( 'Map link (opens in a new tab)', 'doruva-blocks' ), type: 'url' },
				{ key: 'mapLabel', label: __( 'Map link text', 'doruva-blocks' ) },
				{ key: 'note', label: __( 'Note', 'doruva-blocks' ), type: 'textarea', rows: 2 }
			]
		},
		'doruva-blocks/divider': {
			settings: [
				{ key: 'shape', label: __( 'Shape', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Contour lines', 'doruva-blocks' ), value: 'contour' }, { label: __( 'Wave', 'doruva-blocks' ), value: 'wave' }, { label: __( 'Slant', 'doruva-blocks' ), value: 'slant' }, { label: __( 'Soft arc', 'doruva-blocks' ), value: 'arc' }, { label: __( 'Dovetail joint', 'doruva-blocks' ), value: 'dovetail' } ] },
				{ key: 'from', label: __( 'Colour above', 'doruva-blocks' ), type: 'color' },
				{ key: 'to', label: __( 'Colour below', 'doruva-blocks' ), type: 'color' },
				{ key: 'height', label: __( 'Height (px)', 'doruva-blocks' ), type: 'range', min: 24, max: 320 },
				{ key: 'flip', label: __( 'Flip horizontally', 'doruva-blocks' ), type: 'toggle' }
			]
		},
		'doruva-blocks/doctors': {
			settings: [
				{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Cards', 'doruva-blocks' ), value: 'cards' }, { label: __( 'Full profiles', 'doruva-blocks' ), value: 'profiles' } ] },
				{ key: 'columns', label: __( 'Columns (cards)', 'doruva-blocks' ), type: 'range', min: 2, max: 4 },
				{ key: 'ctaText', label: __( 'Appointment button text (profiles)', 'doruva-blocks' ), type: 'text' },
				{ key: 'ctaUrl', label: __( 'Appointment link (tel:, WhatsApp or a page)', 'doruva-blocks' ), type: 'url' }
			],
			repeater: { attr: 'doctors', title: __( 'Doctors', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add doctor', 'doruva-blocks' ), fields: [
				{ key: 'title', label: __( 'Title (e.g. Assoc. Prof. Dr.)', 'doruva-blocks' ) },
				{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
				{ key: 'specialty', label: __( 'Specialty', 'doruva-blocks' ) },
				{ key: 'mediaId', label: __( 'Portrait', 'doruva-blocks' ), type: 'image' },
				{ key: 'bio', label: __( 'Short bio', 'doruva-blocks' ), type: 'textarea', rows: 4 },
				{ key: 'focus', label: __( 'Areas of focus (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 4 },
				{ key: 'education', label: __( 'Education and experience (one per line, "Year · Text")', 'doruva-blocks' ), type: 'textarea', rows: 5 },
				{ key: 'days', label: __( 'Clinic days', 'doruva-blocks' ) },
				{ key: 'languages', label: __( 'Languages', 'doruva-blocks' ) },
				{ key: 'anchor', label: __( 'Profile anchor (for links to #name)', 'doruva-blocks' ) },
				{ key: 'url', label: __( 'Profile URL', 'doruva-blocks' ), type: 'url' },
				{ key: 'linkLabel', label: L.linkText },
				{ key: 'ctaText', label: __( 'Own appointment button text', 'doruva-blocks' ) },
				{ key: 'ctaUrl', label: __( 'Own appointment link', 'doruva-blocks' ), type: 'url' }
			] }
		},
		'doruva-blocks/departments': {
			settings: [
				{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 2, max: 4 }
			],
			repeater: { attr: 'items', title: __( 'Departments', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add department', 'doruva-blocks' ), fields: [
				{ key: 'icon', label: __( 'Icon', 'doruva-blocks' ), type: 'select', options: [
					{ label: __( 'None', 'doruva-blocks' ), value: '' },
					{ label: __( 'Heart', 'doruva-blocks' ), value: 'heart' },
					{ label: __( 'Stethoscope', 'doruva-blocks' ), value: 'stethoscope' },
					{ label: __( 'Movement', 'doruva-blocks' ), value: 'motion' },
					{ label: __( 'Skin check', 'doruva-blocks' ), value: 'skin' },
					{ label: __( 'Leaf', 'doruva-blocks' ), value: 'leaf' },
					{ label: __( 'Check-up', 'doruva-blocks' ), value: 'checkup' },
					{ label: __( 'Laboratory', 'doruva-blocks' ), value: 'lab' },
					{ label: __( 'Calendar', 'doruva-blocks' ), value: 'calendar' }
				] },
				{ key: 'title', label: L.title },
				{ key: 'summary', label: __( 'Summary', 'doruva-blocks' ), type: 'textarea' },
				{ key: 'conditions', label: __( 'Common reasons to visit (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 4 },
				{ key: 'url', label: L.link, type: 'url' },
				{ key: 'linkText', label: L.linkText }
			] }
		},
		'doruva-blocks/hours': {
			settings: [
				{ key: 'title', label: L.title },
				{ key: 'phone', label: __( 'Appointment phone', 'doruva-blocks' ) },
				{ key: 'whatsapp', label: __( 'WhatsApp number', 'doruva-blocks' ) },
				{ key: 'whatsappText', label: __( 'Pre-filled WhatsApp message', 'doruva-blocks' ), type: 'textarea', rows: 2 },
				{ key: 'note', label: __( 'Note', 'doruva-blocks' ), type: 'textarea', rows: 2 }
			],
			repeater: { attr: 'rows', title: __( 'Hours', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add row', 'doruva-blocks' ), fields: [
				{ key: 'label', label: __( 'Days as shown (e.g. Monday to Friday)', 'doruva-blocks' ) },
				{ key: 'days', label: __( 'Day numbers for the "today" mark (1 = Monday, 7 = Sunday; comma separated)', 'doruva-blocks' ) },
				{ key: 'hours', label: __( 'Hours', 'doruva-blocks' ) },
				{ key: 'note', label: __( 'Note', 'doruva-blocks' ) },
				{ key: 'closed', label: __( 'Closed', 'doruva-blocks' ), type: 'toggle' }
			] }
		},
		'doruva-blocks/packages': {
			settings: [
				{ key: 'caption', label: __( 'Table caption', 'doruva-blocks' ) },
				{ key: 'note', label: __( 'Note under the table', 'doruva-blocks' ), type: 'textarea', rows: 2 }
			],
			repeaters: [
				{ attr: 'packages', title: __( 'Packages', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add package', 'doruva-blocks' ), fields: [
					{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
					{ key: 'badge', label: __( 'Badge', 'doruva-blocks' ) },
					{ key: 'description', label: __( 'Description', 'doruva-blocks' ), type: 'textarea' },
					{ key: 'price', label: __( 'Price', 'doruva-blocks' ) },
					{ key: 'priceNote', label: __( 'Price note (e.g. VAT included)', 'doruva-blocks' ) },
					{ key: 'duration', label: __( 'Duration', 'doruva-blocks' ) },
					{ key: 'ctaText', label: __( 'Button text', 'doruva-blocks' ) },
					{ key: 'ctaUrl', label: __( 'Button URL', 'doruva-blocks' ), type: 'url' },
					{ key: 'featured', label: __( 'Highlight this package', 'doruva-blocks' ), type: 'toggle' }
				] },
				{ attr: 'rows', title: __( 'Comparison rows', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add row', 'doruva-blocks' ), help: __( 'One value per package, separated by |. Use yes or no for a tick or a dash; any other text is shown as it is.', 'doruva-blocks' ), fields: [
					{ key: 'group', label: __( 'Group heading', 'doruva-blocks' ) },
					{ key: 'label', label: __( 'Examination or test', 'doruva-blocks' ) },
					{ key: 'detail', label: __( 'Short explanation', 'doruva-blocks' ) },
					{ key: 'cells', label: __( 'Values (e.g. yes|yes|no)', 'doruva-blocks' ) }
				] }
			]
		},
		'doruva-blocks/products': {
			settings: [
				{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Grid', 'doruva-blocks' ), value: 'grid' }, { label: __( 'Horizontal rail (lookbook)', 'doruva-blocks' ), value: 'rail' } ] },
				{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 2, max: 4 },
				{ key: 'headingLevel', label: __( 'Heading level of product names', 'doruva-blocks' ), type: 'range', min: 2, max: 4 },
				{ key: 'label', label: __( 'Accessible name of the rail', 'doruva-blocks' ), type: 'text' }
			],
			repeater: { attr: 'items', title: __( 'Products', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add product', 'doruva-blocks' ), fields: [
				{ key: 'title', label: __( 'Product name', 'doruva-blocks' ) },
				{ key: 'collection', label: __( 'Collection', 'doruva-blocks' ) },
				{ key: 'material', label: __( 'Material line', 'doruva-blocks' ) },
				{ key: 'priceNote', label: __( 'Before the price (e.g. from)', 'doruva-blocks' ) },
				{ key: 'price', label: __( 'Price', 'doruva-blocks' ) },
				{ key: 'badge', label: __( 'Badge', 'doruva-blocks' ) },
				{ key: 'mediaId', label: __( 'Main photo', 'doruva-blocks' ), type: 'image' },
				{ key: 'mediaAltId', label: __( 'Second photo (shown on hover and focus)', 'doruva-blocks' ), type: 'image' },
				{ key: 'swatches', label: __( 'Finishes (one per line: Name|#hex)', 'doruva-blocks' ), type: 'textarea', rows: 3 },
				{ key: 'url', label: L.link, type: 'url' }
			] }
		},
		'doruva-blocks/swatches': {
			settings: [
				{ key: 'label', label: __( 'Group label', 'doruva-blocks' ), type: 'text' },
				{ key: 'size', label: __( 'Swatch size', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Small', 'doruva-blocks' ), value: 'small' }, { label: __( 'Medium', 'doruva-blocks' ), value: 'medium' }, { label: __( 'Large', 'doruva-blocks' ), value: 'large' } ] },
				{ key: 'note', label: __( 'Note under the swatches', 'doruva-blocks' ), type: 'textarea', rows: 2 }
			],
			repeater: { attr: 'items', title: __( 'Swatches', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add swatch', 'doruva-blocks' ), fields: [
				{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
				{ key: 'tag', label: __( 'Short tag (e.g. price difference)', 'doruva-blocks' ) },
				{ key: 'color', label: __( 'Colour (#hex, used when there is no photo)', 'doruva-blocks' ) },
				{ key: 'mediaId', label: __( 'Sample photo', 'doruva-blocks' ), type: 'image' },
				{ key: 'note', label: __( 'Description', 'doruva-blocks' ), type: 'textarea', rows: 3 }
			] }
		},
		'doruva-blocks/spec-sheet': {
			settings: [
				{ key: 'title', label: L.title, type: 'text' },
				{ key: 'shape', label: __( 'Drawing', 'doruva-blocks' ), type: 'select', options: [
					{ label: __( 'Table', 'doruva-blocks' ), value: 'table' },
					{ label: __( 'Round table', 'doruva-blocks' ), value: 'table-round' },
					{ label: __( 'Coffee table', 'doruva-blocks' ), value: 'coffee-table' },
					{ label: __( 'Chair', 'doruva-blocks' ), value: 'chair' },
					{ label: __( 'Sofa', 'doruva-blocks' ), value: 'sofa' },
					{ label: __( 'Bed', 'doruva-blocks' ), value: 'bed' },
					{ label: __( 'Lounger', 'doruva-blocks' ), value: 'lounger' },
					{ label: __( 'Cabinet', 'doruva-blocks' ), value: 'cabinet' }
				] },
				{ key: 'width', label: __( 'Width (or diameter)', 'doruva-blocks' ), type: 'number' },
				{ key: 'depth', label: __( 'Depth', 'doruva-blocks' ), type: 'number' },
				{ key: 'height', label: __( 'Height', 'doruva-blocks' ), type: 'number' },
				{ key: 'seatHeight', label: __( 'Seat height (0 = none)', 'doruva-blocks' ), type: 'number' },
				{ key: 'unit', label: __( 'Unit', 'doruva-blocks' ), type: 'text' },
				{ key: 'note', label: __( 'Note under the table', 'doruva-blocks' ), type: 'textarea', rows: 2 }
			],
			repeater: { attr: 'rows', title: __( 'Specification rows', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add row', 'doruva-blocks' ), fields: [
				{ key: 'label', label: __( 'Label', 'doruva-blocks' ) },
				{ key: 'value', label: __( 'Value', 'doruva-blocks' ), type: 'textarea', rows: 2 }
			] }
		},
		'doruva-blocks/hotspots': {
			settings: [
				{ key: 'mediaId', label: __( 'Room photo', 'doruva-blocks' ), type: 'image' },
				{ key: 'title', label: __( 'Title above the list', 'doruva-blocks' ), type: 'text' },
				{ key: 'caption', label: __( 'Caption', 'doruva-blocks' ), type: 'textarea', rows: 2 }
			],
			repeater: { attr: 'points', title: __( 'Points', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add point', 'doruva-blocks' ), help: __( 'Position each point in per cent from the left and from the top of the photo.', 'doruva-blocks' ), fields: [
				{ key: 'title', label: __( 'Piece', 'doruva-blocks' ) },
				{ key: 'x', label: __( 'From the left (%)', 'doruva-blocks' ), type: 'number' },
				{ key: 'y', label: __( 'From the top (%)', 'doruva-blocks' ), type: 'number' },
				{ key: 'text', label: L.text, type: 'textarea', rows: 2 },
				{ key: 'price', label: __( 'Price', 'doruva-blocks' ) },
				{ key: 'url', label: L.link, type: 'url' }
			] }
		}
	};

	configs[ 'doruva-blocks/data-sheet' ] = {
		settings: [
			{ key: 'title', label: L.title, type: 'text' },
			{ key: 'code', label: __( 'Reference code (e.g. project number)', 'doruva-blocks' ), type: 'text' },
			{ key: 'note', label: __( 'Note under the table', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		],
		repeater: { attr: 'rows', title: __( 'Rows', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add row', 'doruva-blocks' ), help: __( 'Give a row a group name to start a new group of rows under that heading.', 'doruva-blocks' ), fields: [
			{ key: 'group', label: __( 'Starts a group (group heading)', 'doruva-blocks' ) },
			{ key: 'label', label: __( 'Label', 'doruva-blocks' ) },
			{ key: 'value', label: __( 'Value', 'doruva-blocks' ) },
			{ key: 'unit', label: __( 'Unit', 'doruva-blocks' ) }
		] }
	};
	configs[ 'doruva-blocks/project-grid' ] = {
		settings: [
			{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 2, max: 4 },
			{ key: 'showFilters', label: __( 'Show sector and country filters', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'sectorLabel', label: __( 'Sector filter label', 'doruva-blocks' ), type: 'text' },
			{ key: 'countryLabel', label: __( 'Country filter label', 'doruva-blocks' ), type: 'text' },
			{ key: 'allLabel', label: __( '"All" label', 'doruva-blocks' ), type: 'text' }
		],
		repeater: { attr: 'items', title: __( 'Projects', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add project', 'doruva-blocks' ), fields: [
			{ key: 'title', label: L.title },
			{ key: 'client', label: __( 'Client', 'doruva-blocks' ) },
			{ key: 'sector', label: __( 'Sector (used as a filter)', 'doruva-blocks' ) },
			{ key: 'country', label: __( 'Country (used as a filter)', 'doruva-blocks' ) },
			{ key: 'city', label: __( 'City or region', 'doruva-blocks' ) },
			{ key: 'year', label: __( 'Year', 'doruva-blocks' ) },
			{ key: 'status', label: __( 'Status badge (e.g. Ongoing)', 'doruva-blocks' ) },
			{ key: 'metric', label: __( 'Key figure', 'doruva-blocks' ) },
			{ key: 'metricLabel', label: __( 'What the figure measures', 'doruva-blocks' ) },
			{ key: 'mediaId', label: L.image, type: 'image' },
			{ key: 'url', label: L.link, type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/certifications' ] = {
		settings: [
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Row', 'doruva-blocks' ), value: 'row' }, { label: __( 'Grid with details', 'doruva-blocks' ), value: 'grid' } ] },
			{ key: 'note', label: __( 'Note under the certificates', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		],
		repeater: { attr: 'items', title: __( 'Certificates', 'doruva-blocks' ), titleKey: 'number', addLabel: __( 'Add certificate', 'doruva-blocks' ), fields: [
			{ key: 'family', label: __( 'Standard family (e.g. ISO, EN)', 'doruva-blocks' ) },
			{ key: 'number', label: __( 'Standard number (e.g. 9001)', 'doruva-blocks' ) },
			{ key: 'edition', label: __( 'Edition (e.g. 2015)', 'doruva-blocks' ) },
			{ key: 'title', label: L.title },
			{ key: 'scope', label: __( 'Scope', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'certNo', label: __( 'Certificate number', 'doruva-blocks' ) },
			{ key: 'validUntil', label: __( 'Valid until (as shown)', 'doruva-blocks' ) }
		] }
	};
	configs[ 'doruva-blocks/hse-stats' ] = {
		settings: [
			{ key: 'sinceDate', label: __( 'Count days since (YYYY-MM-DD)', 'doruva-blocks' ), type: 'text' },
			{ key: 'sinceLabel', label: __( 'Label of the day count', 'doruva-blocks' ), type: 'text' },
			{ key: 'sinceNote', label: __( 'Note next to the day count', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'tone', label: __( 'Tone', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'On light background', 'doruva-blocks' ), value: 'light' }, { label: __( 'On dark background', 'doruva-blocks' ), value: 'dark' } ] }
		],
		repeater: { attr: 'items', title: __( 'Indicators', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add indicator', 'doruva-blocks' ), fields: [
			{ key: 'label', label: __( 'Label', 'doruva-blocks' ) },
			{ key: 'value', label: __( 'Current value', 'doruva-blocks' ), type: 'number' },
			{ key: 'decimals', label: __( 'Decimals', 'doruva-blocks' ), type: 'number', step: 1 },
			{ key: 'unit', label: __( 'Unit', 'doruva-blocks' ) },
			{ key: 'trend', label: __( 'Trend values, oldest first, separated by ;', 'doruva-blocks' ) },
			{ key: 'trendLabels', label: __( 'Trend labels, separated by commas (e.g. 2021, 2022)', 'doruva-blocks' ) },
			{ key: 'target', label: __( 'Target', 'doruva-blocks' ) },
			{ key: 'lowerIsBetter', label: __( 'Lower is better', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'note', label: __( 'Definition or source', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		] }
	};
	configs[ 'doruva-blocks/jobs' ] = {
		settings: [
			{ key: 'applyEmail', label: __( 'Application email (used when a position has no link)', 'doruva-blocks' ), type: 'text' },
			{ key: 'note', label: __( 'Note under the list', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		],
		repeater: { attr: 'items', title: __( 'Positions', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add position', 'doruva-blocks' ), fields: [
			{ key: 'ref', label: __( 'Reference code', 'doruva-blocks' ) },
			{ key: 'title', label: __( 'Job title', 'doruva-blocks' ) },
			{ key: 'department', label: __( 'Department', 'doruva-blocks' ) },
			{ key: 'location', label: __( 'Location', 'doruva-blocks' ) },
			{ key: 'type', label: __( 'Contract type', 'doruva-blocks' ) },
			{ key: 'experience', label: __( 'Experience', 'doruva-blocks' ) },
			{ key: 'validThrough', label: __( 'Closing date (YYYY-MM-DD)', 'doruva-blocks' ) },
			{ key: 'summary', label: __( 'Summary', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'duties', label: __( 'Responsibilities (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 5 },
			{ key: 'requirements', label: __( 'Requirements (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 5 },
			{ key: 'applyUrl', label: __( 'Application link', 'doruva-blocks' ), type: 'url' },
			{ key: 'applyText', label: __( 'Button text', 'doruva-blocks' ) }
		] }
	};
	configs[ 'doruva-blocks/offices' ] = {
		settings: [
			{ key: 'title', label: __( 'Title above the list', 'doruva-blocks' ), type: 'text' },
			{ key: 'region', label: __( 'Map background', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Türkiye, Black Sea and Caspian (drawn coastline)', 'doruva-blocks' ), value: 'tr-region' }, { label: __( 'Coordinate grid only', 'doruva-blocks' ), value: 'none' } ] },
			{ key: 'markers', label: __( 'Extra map markers (one per line: Label|latitude|longitude)', 'doruva-blocks' ), type: 'textarea', rows: 4 },
			{ key: 'mapCaption', label: __( 'Map caption', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		],
		repeater: { attr: 'items', title: __( 'Offices', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add office', 'doruva-blocks' ), fields: [
			{ key: 'type', label: __( 'Type (e.g. Head office, Plant)', 'doruva-blocks' ) },
			{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
			{ key: 'short', label: __( 'Short name on the map', 'doruva-blocks' ) },
			{ key: 'address', label: __( 'Address (one line per row)', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'phone', label: __( 'Phone', 'doruva-blocks' ) },
			{ key: 'email', label: __( 'Email', 'doruva-blocks' ) },
			{ key: 'hours', label: __( 'Hours', 'doruva-blocks' ) },
			{ key: 'note', label: __( 'Note', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'lat', label: __( 'Latitude', 'doruva-blocks' ), type: 'number' },
			{ key: 'lng', label: __( 'Longitude', 'doruva-blocks' ), type: 'number' },
			{ key: 'primary', label: __( 'Main office (routes start here)', 'doruva-blocks' ), type: 'toggle' }
		] }
	};
	configs[ 'doruva-blocks/story-grid' ] = {
		settings: [
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Front: lead story and smaller stories', 'doruva-blocks' ), value: 'front' }, { label: __( 'Row of equal cards', 'doruva-blocks' ), value: 'row' }, { label: __( 'Numbered list', 'doruva-blocks' ), value: 'list' }, { label: __( 'Text index (no photos)', 'doruva-blocks' ), value: 'index' } ] },
			{ key: 'count', label: __( 'Number of stories', 'doruva-blocks' ), type: 'range', min: 1, max: 12 },
			{ key: 'offset', label: __( 'Skip the newest (offset)', 'doruva-blocks' ), type: 'range', min: 0, max: 12 },
			{ key: 'category', label: __( 'Only this section (category slug)', 'doruva-blocks' ), type: 'text' },
			{ key: 'tag', label: __( 'Only this tag (tag slug, e.g. an issue)', 'doruva-blocks' ), type: 'text' },
			{ key: 'posts', label: __( 'Only these stories (post slugs, comma separated, in this order)', 'doruva-blocks' ), type: 'text' },
			{ key: 'headingLevel', label: __( 'Heading level of story titles', 'doruva-blocks' ), type: 'range', min: 2, max: 4 },
			{ key: 'showExcerpt', label: __( 'Show the standfirst (excerpt)', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'showAuthor', label: __( 'Show the author', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'excludeCurrent', label: __( 'Leave out the story being read', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'priority', label: __( 'Load the lead photo first (use at the top of a page)', 'doruva-blocks' ), type: 'toggle' }
		]
	};
	configs[ 'doruva-blocks/issue-toc' ] = {
		settings: [
			{ key: 'number', label: __( 'Issue number (e.g. Issue 112)', 'doruva-blocks' ), type: 'text' },
			{ key: 'theme', label: __( 'Theme of the issue', 'doruva-blocks' ), type: 'text' },
			{ key: 'date', label: __( 'Date (as shown)', 'doruva-blocks' ), type: 'text' },
			{ key: 'intro', label: __( 'Introduction', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'tag', label: __( 'List the posts of this tag (tag slug)', 'doruva-blocks' ), type: 'text' },
			{ key: 'linkText', label: L.linkText, type: 'text' },
			{ key: 'linkUrl', label: L.link, type: 'url' }
		],
		repeater: { attr: 'items', title: __( 'Stories added by hand', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add story', 'doruva-blocks' ), fields: [
			{ key: 'section', label: __( 'Section', 'doruva-blocks' ) },
			{ key: 'title', label: L.title },
			{ key: 'author', label: __( 'Author', 'doruva-blocks' ) },
			{ key: 'minutes', label: __( 'Reading time (minutes)', 'doruva-blocks' ), type: 'number', step: 1 },
			{ key: 'url', label: L.link, type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/sidenote' ] = {
		settings: [
			{ key: 'number', label: __( 'Note number or mark (e.g. 1 or *)', 'doruva-blocks' ), type: 'text' },
			{ key: 'label', label: __( 'Label (optional)', 'doruva-blocks' ), type: 'text' },
			{ key: 'text', label: __( 'Note', 'doruva-blocks' ), type: 'textarea', rows: 5 }
		]
	};
	configs[ 'doruva-blocks/author-cards' ] = {
		settings: [
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Grid', 'doruva-blocks' ), value: 'grid' }, { label: __( 'List', 'doruva-blocks' ), value: 'list' } ] },
			{ key: 'showCount', label: __( 'Show the number of articles', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'showLatest', label: __( 'Show the latest article', 'doruva-blocks' ), type: 'toggle' }
		],
		repeater: { attr: 'items', title: __( 'Authors', 'doruva-blocks' ), titleKey: 'login', addLabel: __( 'Add author', 'doruva-blocks' ), fields: [
			{ key: 'login', label: __( 'Username', 'doruva-blocks' ) },
			{ key: 'name', label: __( 'Name (for people without a user account)', 'doruva-blocks' ) },
			{ key: 'role', label: __( 'Role', 'doruva-blocks' ) },
			{ key: 'note', label: __( 'Short biography (replaces the profile biography)', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'mediaId', label: __( 'Photo (for people without a user account)', 'doruva-blocks' ), type: 'image' }
		] }
	};
	configs[ 'doruva-blocks/issue-covers' ] = {
		settings: [
			{ key: 'masthead', label: __( 'Masthead on the covers', 'doruva-blocks' ), type: 'text' },
			{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 2, max: 6 },
			{ key: 'currentLabel', label: __( 'Badge of the current issue', 'doruva-blocks' ), type: 'text' }
		],
		repeater: { attr: 'items', title: __( 'Issues', 'doruva-blocks' ), titleKey: 'theme', addLabel: __( 'Add issue', 'doruva-blocks' ), fields: [
			{ key: 'number', label: __( 'Issue number', 'doruva-blocks' ) },
			{ key: 'date', label: __( 'Date (as shown)', 'doruva-blocks' ) },
			{ key: 'theme', label: __( 'Theme', 'doruva-blocks' ) },
			{ key: 'lines', label: __( 'Cover lines (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'mediaId', label: __( 'Cover photo', 'doruva-blocks' ), type: 'image' },
			{ key: 'url', label: L.link, type: 'url' },
			{ key: 'current', label: __( 'Current issue', 'doruva-blocks' ), type: 'toggle' }
		] }
	};
	configs[ 'doruva-blocks/newsletter' ] = {
		settings: [
			{ key: 'title', label: L.title, type: 'text' },
			{ key: 'text', label: L.text, type: 'textarea', rows: 3 },
			{ key: 'points', label: __( 'What subscribers get (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 4 },
			{ key: 'placeholder', label: __( 'Placeholder in the email field', 'doruva-blocks' ), type: 'text' },
			{ key: 'buttonText', label: __( 'Button text', 'doruva-blocks' ), type: 'text' },
			{ key: 'note', label: __( 'Note under the field (privacy, frequency)', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'action', label: __( 'Form address of your mailing service (empty = preview only)', 'doruva-blocks' ), type: 'url' },
			{ key: 'demoMessage', label: __( 'Message shown in preview mode', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'tone', label: __( 'Tone', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'On light background', 'doruva-blocks' ), value: 'light' }, { label: __( 'On dark background', 'doruva-blocks' ), value: 'dark' } ] }
		]
	};
	configs[ 'doruva-blocks/now-list' ] = {
		settings: [
			{ key: 'updated', label: __( 'Last updated (as shown)', 'doruva-blocks' ), type: 'text' },
			{ key: 'place', label: __( 'Place', 'doruva-blocks' ), type: 'text' },
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'List', 'doruva-blocks' ), value: 'list' }, { label: __( 'Cards', 'doruva-blocks' ), value: 'cards' }, { label: __( 'Compact', 'doruva-blocks' ), value: 'compact' } ] },
			{ key: 'headingLevel', label: __( 'Heading level of the labels (cards)', 'doruva-blocks' ), type: 'range', min: 2, max: 4 }
		],
		repeater: { attr: 'items', title: __( 'Now', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add line', 'doruva-blocks' ), fields: [
			{ key: 'label', label: __( 'Label (e.g. Reading, Cooking)', 'doruva-blocks' ) },
			{ key: 'text', label: L.text, type: 'textarea', rows: 3 },
			{ key: 'note', label: __( 'Small note', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		] }
	};
	configs[ 'doruva-blocks/reading-list' ] = {
		settings: [
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Shelf of covers', 'doruva-blocks' ), value: 'shelf' }, { label: __( 'List', 'doruva-blocks' ), value: 'list' } ] },
			{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 2, max: 6 },
			{ key: 'showStatus', label: __( 'Show the status', 'doruva-blocks' ), type: 'toggle' }
		],
		repeater: { attr: 'items', title: __( 'Books', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add book', 'doruva-blocks' ), fields: [
			{ key: 'title', label: L.title },
			{ key: 'author', label: __( 'Author or artist', 'doruva-blocks' ) },
			{ key: 'year', label: __( 'Year', 'doruva-blocks' ) },
			{ key: 'kind', label: __( 'Kind', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Book', 'doruva-blocks' ), value: 'book' }, { label: __( 'Record', 'doruva-blocks' ), value: 'album' }, { label: __( 'Podcast', 'doruva-blocks' ), value: 'podcast' } ] },
			{ key: 'status', label: __( 'Status', 'doruva-blocks' ), type: 'select', options: [ { label: '—', value: '' }, { label: __( 'Reading now', 'doruva-blocks' ), value: 'reading' }, { label: __( 'Read', 'doruva-blocks' ), value: 'read' }, { label: __( 'Up next', 'doruva-blocks' ), value: 'next' }, { label: __( 'Set aside', 'doruva-blocks' ), value: 'paused' }, { label: __( 'Rereading', 'doruva-blocks' ), value: 'reread' } ] },
			{ key: 'rating', label: __( 'Rating (0–5)', 'doruva-blocks' ), type: 'number', step: 1 },
			{ key: 'tone', label: __( 'Cover colour', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Automatic', 'doruva-blocks' ), value: '' }, { label: __( 'Indigo', 'doruva-blocks' ), value: 'indigo' }, { label: __( 'Red', 'doruva-blocks' ), value: 'red' }, { label: __( 'Olive', 'doruva-blocks' ), value: 'olive' }, { label: __( 'Sea', 'doruva-blocks' ), value: 'sea' }, { label: __( 'Ochre', 'doruva-blocks' ), value: 'ochre' }, { label: __( 'Ink', 'doruva-blocks' ), value: 'ink' }, { label: __( 'Paper', 'doruva-blocks' ), value: 'paper' } ] },
			{ key: 'note', label: __( 'Short note', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'url', label: L.link, type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/year-archive' ] = {
		settings: [
			{ key: 'category', label: __( 'Only these categories (slugs, comma separated; empty = all)', 'doruva-blocks' ), type: 'text' },
			{ key: 'limit', label: __( 'Number of years (0 = all)', 'doruva-blocks' ), type: 'range', min: 0, max: 20 },
			{ key: 'headingLevel', label: __( 'Heading level of the years', 'doruva-blocks' ), type: 'range', min: 2, max: 4 },
			{ key: 'showCounts', label: __( 'Show the number of posts', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'showSection', label: __( 'Show the category', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'milestoneLabel', label: __( 'Label of the milestones', 'doruva-blocks' ), type: 'text' }
		],
		repeater: { attr: 'milestones', title: __( 'Milestones', 'doruva-blocks' ), titleKey: 'text', addLabel: __( 'Add milestone', 'doruva-blocks' ), help: __( 'Moments that are not posts, placed in their year: a move, a first post, a book.', 'doruva-blocks' ), fields: [
			{ key: 'year', label: __( 'Year', 'doruva-blocks' ) },
			{ key: 'date', label: __( 'Date (as shown, e.g. March)', 'doruva-blocks' ) },
			{ key: 'text', label: L.text, type: 'textarea', rows: 2 }
		] }
	};
	configs[ 'doruva-blocks/photo-diary' ] = {
		settings: [
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Scattered prints', 'doruva-blocks' ), value: 'scatter' }, { label: __( 'Even grid', 'doruva-blocks' ), value: 'grid' }, { label: __( 'Strip', 'doruva-blocks' ), value: 'strip' } ] },
			{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 2, max: 5 }
		],
		repeater: { attr: 'items', title: __( 'Photos', 'doruva-blocks' ), titleKey: 'caption', addLabel: __( 'Add photo', 'doruva-blocks' ), fields: [
			{ key: 'mediaId', label: L.image, type: 'image' },
			{ key: 'date', label: __( 'Date (as shown)', 'doruva-blocks' ) },
			{ key: 'place', label: __( 'Place', 'doruva-blocks' ) },
			{ key: 'caption', label: __( 'Caption', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		] }
	};
	configs[ 'doruva-blocks/divider' ].settings[ 0 ].options.push( { label: __( 'Truss girder', 'doruva-blocks' ), value: 'truss' } );

	configs[ 'doruva-blocks/work-grid' ] = {
		settings: [
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Mosaic of large tiles', 'doruva-blocks' ), value: 'mosaic' }, { label: __( 'Index list with a hover preview', 'doruva-blocks' ), value: 'index' } ] },
			{ key: 'showFilters', label: __( 'Show discipline filters', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'filterLabel', label: __( 'Name of the filter list (for screen readers)', 'doruva-blocks' ), type: 'text' },
			{ key: 'allLabel', label: __( 'Label of the “all” filter', 'doruva-blocks' ), type: 'text' },
			{ key: 'cursorLabel', label: __( 'Label that follows the pointer', 'doruva-blocks' ), type: 'text' },
			{ key: 'limit', label: __( 'Show only the first projects (0 = all)', 'doruva-blocks' ), type: 'range', min: 0, max: 24 },
			{ key: 'headingLevel', label: __( 'Heading level of the titles', 'doruva-blocks' ), type: 'range', min: 2, max: 4 }
		],
		repeater: { attr: 'items', title: __( 'Projects', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add project', 'doruva-blocks' ), fields: [
			{ key: 'title', label: L.title },
			{ key: 'client', label: __( 'Client', 'doruva-blocks' ) },
			{ key: 'year', label: __( 'Year', 'doruva-blocks' ) },
			{ key: 'disciplines', label: __( 'Disciplines (comma separated; used as filters)', 'doruva-blocks' ) },
			{ key: 'summary', label: __( 'One-line summary', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'metric', label: __( 'Key result (e.g. +212%)', 'doruva-blocks' ) },
			{ key: 'metricLabel', label: __( 'What the result measures', 'doruva-blocks' ) },
			{ key: 'mediaId', label: __( 'Cover image', 'doruva-blocks' ), type: 'image' },
			{ key: 'hoverMediaId', label: __( 'Second frame shown on hover', 'doruva-blocks' ), type: 'image' },
			{ key: 'size', label: __( 'Tile size', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Normal', 'doruva-blocks' ), value: 'normal' }, { label: __( 'Wide', 'doruva-blocks' ), value: 'wide' }, { label: __( 'Tall', 'doruva-blocks' ), value: 'tall' }, { label: __( 'Full width', 'doruva-blocks' ), value: 'full' } ] },
			{ key: 'url', label: L.link, type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/kinetic' ] = {
		settings: [
			{ key: 'before', label: __( 'Text before the changing word', 'doruva-blocks' ), type: 'text' },
			{ key: 'words', label: __( 'Changing words (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 4 },
			{ key: 'after', label: __( 'Text after the changing word', 'doruva-blocks' ), type: 'text' },
			{ key: 'srText', label: __( 'Optional sentence for screen readers (replaces the words for them)', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'level', label: __( 'Heading level', 'doruva-blocks' ), type: 'range', min: 1, max: 3 },
			{ key: 'size', label: __( 'Size', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Large', 'doruva-blocks' ), value: 'large' }, { label: __( 'Display', 'doruva-blocks' ), value: 'display' }, { label: __( 'Oversized', 'doruva-blocks' ), value: 'mega' } ] },
			{ key: 'interval', label: __( 'Seconds per word', 'doruva-blocks' ), type: 'range', min: 1.2, max: 8, step: 0.2 }
		]
	};
	configs[ 'doruva-blocks/marquee' ] = {
		settings: [
			{ key: 'words', label: __( 'Words (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 5 },
			{ key: 'label', label: __( 'Short description for screen readers', 'doruva-blocks' ), type: 'text' },
			{ key: 'separator', label: __( 'Separator', 'doruva-blocks' ), type: 'select', options: [ { label: '/', value: 'slash' }, { label: '✱', value: 'star' }, { label: '●', value: 'dot' }, { label: '—', value: 'dash' } ] },
			{ key: 'size', label: __( 'Size', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Medium', 'doruva-blocks' ), value: 'medium' }, { label: __( 'Large', 'doruva-blocks' ), value: 'large' }, { label: __( 'Huge', 'doruva-blocks' ), value: 'huge' } ] },
			{ key: 'style', label: __( 'Letter style', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Solid', 'doruva-blocks' ), value: 'solid' }, { label: __( 'Outline', 'doruva-blocks' ), value: 'outline' }, { label: __( 'Alternating', 'doruva-blocks' ), value: 'mixed' } ] },
			{ key: 'direction', label: __( 'Direction', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'To the left', 'doruva-blocks' ), value: 'left' }, { label: __( 'To the right', 'doruva-blocks' ), value: 'right' } ] },
			{ key: 'speed', label: __( 'Seconds per loop', 'doruva-blocks' ), type: 'range', min: 8, max: 120 }
		]
	};
	configs[ 'doruva-blocks/reel' ] = {
		settings: [
			{ key: 'label', label: __( 'Label (e.g. Reel 2026)', 'doruva-blocks' ), type: 'text' },
			{ key: 'aspect', label: __( 'Frame shape', 'doruva-blocks' ), type: 'select', options: [ { label: '16:10', value: '16/10' }, { label: '16:9', value: '16/9' }, { label: '21:9', value: '21/9' }, { label: '3:2', value: '3/2' }, { label: '4:5', value: '4/5' }, { label: '1:1', value: '1/1' } ] },
			{ key: 'interval', label: __( 'Seconds per frame', 'doruva-blocks' ), type: 'range', min: 1.2, max: 10, step: 0.2 },
			{ key: 'priority', label: __( 'Load the first frame first (use for the top section of a page)', 'doruva-blocks' ), type: 'toggle' }
		],
		repeater: { attr: 'frames', title: __( 'Frames', 'doruva-blocks' ), titleKey: 'caption', addLabel: __( 'Add frame', 'doruva-blocks' ), fields: [
			{ key: 'mediaId', label: L.image, type: 'image' },
			{ key: 'caption', label: __( 'Caption', 'doruva-blocks' ) }
		] }
	};
	configs[ 'doruva-blocks/credits' ] = {
		settings: [
			{ key: 'title', label: L.title, type: 'text' },
			{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 1, max: 4 }
		],
		repeater: { attr: 'groups', title: __( 'Groups', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add group', 'doruva-blocks' ), fields: [
			{ key: 'label', label: __( 'Group (e.g. Studio, Client, Partners)', 'doruva-blocks' ) },
			{ key: 'lines', label: __( 'Lines: Role — Name (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 6 }
		] }
	};
	configs[ 'doruva-blocks/awards' ] = {
		settings: [
			{ key: 'showSummary', label: __( 'Show the summary line', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'showMarks', label: __( 'Show the programme marks', 'doruva-blocks' ), type: 'toggle' }
		],
		repeater: { attr: 'items', title: __( 'Awards', 'doruva-blocks' ), titleKey: 'project', addLabel: __( 'Add award', 'doruva-blocks' ), fields: [
			{ key: 'year', label: __( 'Year', 'doruva-blocks' ) },
			{ key: 'award', label: __( 'Award programme', 'doruva-blocks' ) },
			{ key: 'category', label: __( 'Category', 'doruva-blocks' ) },
			{ key: 'project', label: __( 'Project', 'doruva-blocks' ) },
			{ key: 'level', label: __( 'Level (e.g. Gold, Shortlist)', 'doruva-blocks' ) },
			{ key: 'url', label: L.link, type: 'url' },
			{ key: 'svg', label: __( 'Mark of the programme (SVG)', 'doruva-blocks' ), type: 'svg', help: __( 'Paste an SVG that uses currentColor. Scripts and external references are removed.', 'doruva-blocks' ) }
		] }
	};
	configs[ 'doruva-blocks/project-index' ] = {
		settings: [
			{ key: 'view', label: __( 'View shown first', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Index table', 'doruva-blocks' ), value: 'table' }, { label: __( 'Grid of images', 'doruva-blocks' ), value: 'grid' } ] },
			{ key: 'allowSwitch', label: __( 'Let visitors switch between table and images', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'showFilters', label: __( 'Show typology filters', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'showTotal', label: __( 'Show the count and total area', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'caption', label: __( 'Table caption', 'doruva-blocks' ), type: 'text' },
			{ key: 'allLabel', label: __( 'Label of the “all” filter', 'doruva-blocks' ), type: 'text' },
			{ key: 'limit', label: __( 'Show only the first projects (0 = all)', 'doruva-blocks' ), type: 'range', min: 0, max: 40 }
		],
		repeater: { attr: 'items', title: __( 'Projects', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add project', 'doruva-blocks' ), fields: [
			{ key: 'title', label: L.title },
			{ key: 'year', label: __( 'Year', 'doruva-blocks' ) },
			{ key: 'location', label: __( 'Location', 'doruva-blocks' ) },
			{ key: 'typology', label: __( 'Typology (used as filter)', 'doruva-blocks' ) },
			{ key: 'stage', label: __( 'Stage', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Completed', 'doruva-blocks' ), value: 'built' }, { label: __( 'Under construction', 'doruva-blocks' ), value: 'construction' }, { label: __( 'In design', 'doruva-blocks' ), value: 'design' }, { label: __( 'Competition', 'doruva-blocks' ), value: 'competition' } ] },
			{ key: 'status', label: __( 'Status text (optional, e.g. 1st prize)', 'doruva-blocks' ) },
			{ key: 'area', label: __( 'Area in m²', 'doruva-blocks' ), type: 'number' },
			{ key: 'mediaId', label: L.image, type: 'image' },
			{ key: 'url', label: L.link, type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/drawings' ] = {
		settings: [
			{ key: 'title', label: __( 'Sheet title', 'doruva-blocks' ), type: 'text' },
			{ key: 'sheet', label: __( 'Sheet number (e.g. A-101)', 'doruva-blocks' ), type: 'text' },
			{ key: 'label', label: __( 'Name of the tab list (for screen readers)', 'doruva-blocks' ), type: 'text' }
		],
		repeater: { attr: 'items', title: __( 'Drawings', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add drawing', 'doruva-blocks' ), fields: [
			{ key: 'label', label: __( 'Name (e.g. Ground floor plan)', 'doruva-blocks' ) },
			{ key: 'svg', label: __( 'Drawing (SVG code)', 'doruva-blocks' ), type: 'svg', help: __( 'Paste an SVG line drawing. Scripts, text and external references are removed.', 'doruva-blocks' ) },
			{ key: 'alt', label: __( 'Description for screen readers', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'caption', label: __( 'Caption', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'scale', label: __( 'Scale (e.g. 1:200)', 'doruva-blocks' ) },
			{ key: 'barMeters', label: __( 'Scale bar length in metres', 'doruva-blocks' ), type: 'number' },
			{ key: 'widthMeters', label: __( 'Real width of the whole drawing in metres', 'doruva-blocks' ), type: 'number' },
			{ key: 'north', label: __( 'Show a north arrow', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'northAngle', label: __( 'North arrow angle (degrees)', 'doruva-blocks' ), type: 'number' }
		] }
	};
	configs[ 'doruva-blocks/materials' ] = {
		settings: [
			{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 2, max: 6 },
			{ key: 'shape', label: __( 'Sample shape', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Square', 'doruva-blocks' ), value: 'square' }, { label: __( 'Tall', 'doruva-blocks' ), value: 'tall' }, { label: __( 'Arch', 'doruva-blocks' ), value: 'arch' } ] }
		],
		repeater: { attr: 'items', title: __( 'Materials', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add material', 'doruva-blocks' ), fields: [
			{ key: 'name', label: __( 'Material', 'doruva-blocks' ) },
			{ key: 'mediaId', label: __( 'Sample photo', 'doruva-blocks' ), type: 'image' },
			{ key: 'origin', label: __( 'Origin', 'doruva-blocks' ) },
			{ key: 'finish', label: __( 'Finish', 'doruva-blocks' ) },
			{ key: 'use', label: __( 'Used for', 'doruva-blocks' ) }
		] }
	};
	configs[ 'doruva-blocks/project-data' ] = {
		settings: [
			{ key: 'title', label: L.title, type: 'text' },
			{ key: 'figures', label: __( 'Large figures: value | label (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'rows', label: __( 'Rows: label | value (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 8 },
			{ key: 'note', label: __( 'Note', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		]
	};
	configs[ 'doruva-blocks/menu' ] = {
		settings: [
			{ key: 'title', label: __( 'Menu name (e.g. Dinner)', 'doruva-blocks' ), type: 'text' },
			{ key: 'intro', label: __( 'Introduction', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 1, max: 2 },
			{ key: 'showLegend', label: __( 'Show the legend of markers and allergens', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'note', label: __( 'Note under the menu (prices, service, allergies)', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'schema', label: __( 'Add Menu structured data for search engines', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'schemaId', label: __( 'Structured data ID (optional, e.g. dinner)', 'doruva-blocks' ), type: 'text' },
			{ key: 'currency', label: __( 'Currency code for structured data (e.g. TRY, EUR)', 'doruva-blocks' ), type: 'text' }
		],
		repeaters: [
			{ attr: 'sections', title: __( 'Sections', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add section', 'doruva-blocks' ), help: __( 'Dishes are grouped under the section with the same name, in this order.', 'doruva-blocks' ), fields: [
				{ key: 'name', label: __( 'Section name', 'doruva-blocks' ) },
				{ key: 'note', label: __( 'Section note', 'doruva-blocks' ), type: 'textarea', rows: 2 }
			] },
			{ attr: 'items', title: __( 'Dishes', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add dish', 'doruva-blocks' ), fields: [
				{ key: 'section', label: __( 'Section name', 'doruva-blocks' ) },
				{ key: 'name', label: __( 'Dish', 'doruva-blocks' ) },
				{ key: 'description', label: __( 'Description', 'doruva-blocks' ), type: 'textarea', rows: 2 },
				{ key: 'price', label: __( 'Price as shown (e.g. 640)', 'doruva-blocks' ) },
				{ key: 'diet', label: __( 'Markers: vg (vegan), v (vegetarian), gf (gluten-free), spicy; comma separated', 'doruva-blocks' ) },
				{ key: 'allergens', label: __( 'Allergen numbers (1 gluten, 2 crustaceans, 3 eggs, 4 fish, 5 peanuts, 6 soy, 7 milk, 8 tree nuts, 9 celery, 10 mustard, 11 sesame, 12 sulphites, 13 lupin, 14 molluscs)', 'doruva-blocks' ) },
				{ key: 'tag', label: __( 'Seasonal tag (e.g. November only)', 'doruva-blocks' ) },
				{ key: 'signature', label: __( 'Chef’s signature dish', 'doruva-blocks' ), type: 'toggle' }
			] }
		]
	};
	configs[ 'doruva-blocks/reservation' ] = {
		settings: [
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Band with buttons', 'doruva-blocks' ), value: 'band' }, { label: __( 'Request form (writes a WhatsApp message)', 'doruva-blocks' ), value: 'form' }, { label: __( 'Sticky bar on phones', 'doruva-blocks' ), value: 'bar' } ] },
			{ key: 'title', label: L.title, type: 'text' },
			{ key: 'text', label: L.text, type: 'textarea', rows: 3 },
			{ key: 'bookUrl', label: __( 'Booking page URL', 'doruva-blocks' ), type: 'url' },
			{ key: 'bookLabel', label: __( 'Booking button text', 'doruva-blocks' ), type: 'text' },
			{ key: 'phone', label: __( 'Phone', 'doruva-blocks' ), type: 'text' },
			{ key: 'whatsapp', label: __( 'WhatsApp number', 'doruva-blocks' ), type: 'text' },
			{ key: 'whatsappText', label: __( 'Pre-filled WhatsApp message', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'schedule', label: __( 'Opening times for the live “open now” line, one per line: days | opens | closes (1 = Monday), e.g. 2,3,4 | 18:00 | 00:00', 'doruva-blocks' ), type: 'textarea', rows: 4 },
			{ key: 'hoursText', label: __( 'Opening hours in words (shown without JavaScript)', 'doruva-blocks' ), type: 'text' },
			{ key: 'times', label: __( 'Form: times to offer, comma separated', 'doruva-blocks' ), type: 'text' },
			{ key: 'partyMax', label: __( 'Form: largest party in the list', 'doruva-blocks' ), type: 'number' },
			{ key: 'occasions', label: __( 'Form: occasions, one per line (optional)', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'notesLabel', label: __( 'Form: label of the requests field (optional)', 'doruva-blocks' ), type: 'text' },
			{ key: 'note', label: __( 'Note', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		]
	};
	configs[ 'doruva-blocks/events' ] = {
		settings: [
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'List', 'doruva-blocks' ), value: 'list' }, { label: __( 'Cards with images', 'doruva-blocks' ), value: 'cards' } ] },
			{ key: 'limit', label: __( 'Show only the next events (0 = all)', 'doruva-blocks' ), type: 'range', min: 0, max: 12 },
			{ key: 'showPast', label: __( 'Also show past events', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'empty', label: __( 'Text when no event is coming up', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'schema', label: __( 'Add Event structured data for search engines', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'locationName', label: __( 'Venue name (structured data)', 'doruva-blocks' ), type: 'text' },
			{ key: 'locationAddress', label: __( 'Venue address (structured data)', 'doruva-blocks' ), type: 'text' },
			{ key: 'organizer', label: __( 'Organiser (structured data)', 'doruva-blocks' ), type: 'text' },
			{ key: 'currency', label: __( 'Currency code for structured data (e.g. TRY, EUR)', 'doruva-blocks' ), type: 'text' }
		],
		repeater: { attr: 'items', title: __( 'Events', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add event', 'doruva-blocks' ), fields: [
			{ key: 'title', label: L.title },
			{ key: 'kind', label: __( 'Kind (e.g. Tasting night)', 'doruva-blocks' ) },
			{ key: 'date', label: __( 'Date (YYYY-MM-DD)', 'doruva-blocks' ) },
			{ key: 'time', label: __( 'Start time (e.g. 19:30)', 'doruva-blocks' ) },
			{ key: 'duration', label: __( 'Duration in minutes', 'doruva-blocks' ), type: 'number' },
			{ key: 'text', label: L.text, type: 'textarea', rows: 3 },
			{ key: 'price', label: __( 'Price as shown', 'doruva-blocks' ) },
			{ key: 'seats', label: __( 'Seats (e.g. 16 seats at one table)', 'doruva-blocks' ) },
			{ key: 'status', label: __( 'Availability', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Seats available', 'doruva-blocks' ), value: 'available' }, { label: __( 'Last seats', 'doruva-blocks' ), value: 'few' }, { label: __( 'Sold out', 'doruva-blocks' ), value: 'soldout' } ] },
			{ key: 'mediaId', label: L.image, type: 'image' },
			{ key: 'url', label: __( 'Booking link', 'doruva-blocks' ), type: 'url' },
			{ key: 'linkText', label: L.linkText }
		] }
	};
	configs[ 'doruva-blocks/lookbook' ] = {
		settings: [
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Rail: a scrollable sequence with a counter', 'doruva-blocks' ), value: 'rail' }, { label: __( 'Stack: alternating editorial frames', 'doruva-blocks' ), value: 'stack' } ] },
			{ key: 'label', label: __( 'Accessible name (e.g. Spring–Summer 2027 lookbook)', 'doruva-blocks' ), type: 'text' },
			{ key: 'linkText', label: __( 'Text of the shop-the-look link', 'doruva-blocks' ), type: 'text' },
			{ key: 'priority', label: __( 'Load the first photo first (use when the lookbook opens the page)', 'doruva-blocks' ), type: 'toggle' }
		],
		repeater: { attr: 'items', title: __( 'Looks', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add look', 'doruva-blocks' ), fields: [
			{ key: 'mediaId', label: L.image, type: 'image' },
			{ key: 'number', label: __( 'Look number (empty = automatic)', 'doruva-blocks' ) },
			{ key: 'title', label: L.title },
			{ key: 'pieces', label: __( 'Pieces, one per line: name | price | link', 'doruva-blocks' ), type: 'textarea', rows: 4 },
			{ key: 'note', label: __( 'Note (fabric, styling)', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'url', label: __( 'Shop-the-look link', 'doruva-blocks' ), type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/size-guide' ] = {
		settings: [
			{ key: 'title', label: L.title, type: 'text' },
			{ key: 'caption', label: __( 'Table caption (read by screen readers)', 'doruva-blocks' ), type: 'text' },
			{ key: 'headers', label: __( 'Column headings, one per line (the first is the size column)', 'doruva-blocks' ), type: 'textarea', rows: 5 },
			{ key: 'highlight', label: __( 'Highlight this size (e.g. the size the model wears)', 'doruva-blocks' ), type: 'text' },
			{ key: 'highlightNote', label: __( 'Label on the highlighted size', 'doruva-blocks' ), type: 'text' },
			{ key: 'toggle', label: __( 'Show the cm / inch switch', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'measure', label: __( 'How to measure, one per line: measurement | how', 'doruva-blocks' ), type: 'textarea', rows: 4 },
			{ key: 'note', label: __( 'Note under the chart', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		],
		repeater: { attr: 'rows', title: __( 'Sizes', 'doruva-blocks' ), titleKey: 'size', addLabel: __( 'Add size', 'doruva-blocks' ), fields: [
			{ key: 'size', label: __( 'Size', 'doruva-blocks' ) },
			{ key: 'alt', label: __( 'Other system (e.g. EU 36 · UK 8)', 'doruva-blocks' ) },
			{ key: 'values', label: __( 'Measurements in cm, separated by | (e.g. 84 | 66 | 92 or 84–86)', 'doruva-blocks' ) }
		] }
	};
	configs[ 'doruva-blocks/trace' ] = {
		settings: [
			{ key: 'product', label: __( 'Product or fabric', 'doruva-blocks' ), type: 'text' },
			{ key: 'title', label: L.title, type: 'text' },
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Row (a column on phones)', 'doruva-blocks' ), value: 'row' }, { label: __( 'Column', 'doruva-blocks' ), value: 'column' } ] },
			{ key: 'unit', label: __( 'Distance unit', 'doruva-blocks' ), type: 'text' },
			{ key: 'total', label: __( 'Add up the distance travelled', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'note', label: __( 'Note', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		],
		repeater: { attr: 'items', title: __( 'Stages', 'doruva-blocks' ), titleKey: 'stage', addLabel: __( 'Add stage', 'doruva-blocks' ), fields: [
			{ key: 'stage', label: __( 'Stage (e.g. Fibre, Weaving, Sewing)', 'doruva-blocks' ) },
			{ key: 'partner', label: __( 'Partner', 'doruva-blocks' ) },
			{ key: 'place', label: __( 'Place', 'doruva-blocks' ) },
			{ key: 'detail', label: L.text, type: 'textarea', rows: 2 },
			{ key: 'distance', label: __( 'Distance to the next stage (number)', 'doruva-blocks' ) }
		] }
	};
	configs[ 'doruva-blocks/stockists' ] = {
		settings: [
			{ key: 'filter', label: __( 'Show the city filter', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'label', label: __( 'Accessible name of the filter', 'doruva-blocks' ), type: 'text' },
			{ key: 'mapText', label: __( 'Map link text', 'doruva-blocks' ), type: 'text' }
		],
		repeater: { attr: 'items', title: __( 'Shops', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add shop', 'doruva-blocks' ), fields: [
			{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
			{ key: 'kind', label: __( 'Kind', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Own showroom', 'doruva-blocks' ), value: 'own' }, { label: __( 'Stockist', 'doruva-blocks' ), value: 'stockist' }, { label: __( 'By appointment', 'doruva-blocks' ), value: 'appointment' }, { label: __( 'Online', 'doruva-blocks' ), value: 'online' } ] },
			{ key: 'city', label: __( 'City', 'doruva-blocks' ) },
			{ key: 'address', label: __( 'Address', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'carries', label: __( 'What they carry', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'hours', label: __( 'Hours', 'doruva-blocks' ) },
			{ key: 'phone', label: __( 'Phone', 'doruva-blocks' ) },
			{ key: 'url', label: __( 'Website', 'doruva-blocks' ), type: 'url' },
			{ key: 'mapUrl', label: __( 'Map link', 'doruva-blocks' ), type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/price-table' ] = {
		settings: [
			{ key: 'labelA', label: __( 'First price set label (e.g. Monthly)', 'doruva-blocks' ), type: 'text' },
			{ key: 'labelB', label: __( 'Second price set label (e.g. Yearly); empty = no switch', 'doruva-blocks' ), type: 'text' },
			{ key: 'saving', label: __( 'Badge on the second label (e.g. 2 months free)', 'doruva-blocks' ), type: 'text' },
			{ key: 'start', label: __( 'Selected first', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'First price set', 'doruva-blocks' ), value: 'a' }, { label: __( 'Second price set', 'doruva-blocks' ), value: 'b' } ] },
			{ key: 'footnote', label: __( 'Footnote (taxes, billing)', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		],
		repeater: { attr: 'plans', title: __( 'Plans', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add plan', 'doruva-blocks' ), fields: [
			{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
			{ key: 'badge', label: __( 'Badge (e.g. Most chosen)', 'doruva-blocks' ) },
			{ key: 'description', label: __( 'Who it is for', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'price', label: __( 'Price, first set', 'doruva-blocks' ) },
			{ key: 'unit', label: __( 'Unit, first set (e.g. TL / user / month)', 'doruva-blocks' ) },
			{ key: 'note', label: __( 'Note, first set', 'doruva-blocks' ) },
			{ key: 'priceAlt', label: __( 'Price, second set', 'doruva-blocks' ) },
			{ key: 'unitAlt', label: __( 'Unit, second set (empty = same)', 'doruva-blocks' ) },
			{ key: 'noteAlt', label: __( 'Note, second set', 'doruva-blocks' ) },
			{ key: 'features', label: __( 'Features (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 6 },
			{ key: 'ctaText', label: __( 'Button text', 'doruva-blocks' ) },
			{ key: 'ctaUrl', label: __( 'Button link', 'doruva-blocks' ), type: 'url' },
			{ key: 'featured', label: __( 'Highlight this plan', 'doruva-blocks' ), type: 'toggle' }
		] }
	};
	configs[ 'doruva-blocks/compare' ] = {
		settings: [
			{ key: 'plans', label: __( 'Column names, separated by | (e.g. Basic | Team | Enterprise)', 'doruva-blocks' ), type: 'text' },
			{ key: 'highlight', label: __( 'Highlighted column (1 = first, 0 = none)', 'doruva-blocks' ), type: 'range', min: 0, max: 6 },
			{ key: 'caption', label: __( 'Table caption', 'doruva-blocks' ), type: 'text' }
		],
		repeater: { attr: 'rows', title: __( 'Rows', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add row', 'doruva-blocks' ), help: __( 'Values per column separated by |. Write yes or no for a check mark or a dash, anything else is shown as text.', 'doruva-blocks' ), fields: [
			{ key: 'group', label: __( 'Start a new group with this heading (optional)', 'doruva-blocks' ) },
			{ key: 'label', label: __( 'Feature', 'doruva-blocks' ) },
			{ key: 'hint', label: __( 'Short explanation', 'doruva-blocks' ) },
			{ key: 'values', label: __( 'Values (e.g. yes | yes | no)', 'doruva-blocks' ) }
		] }
	};
	configs[ 'doruva-blocks/tour' ] = {
		settings: [
			{ key: 'label', label: __( 'Accessible name of the tab list', 'doruva-blocks' ), type: 'text' },
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Text beside the screen', 'doruva-blocks' ), value: 'side' }, { label: __( 'Text above a wide screen', 'doruva-blocks' ), value: 'stacked' } ] }
		],
		repeater: { attr: 'items', title: __( 'Screens', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add screen', 'doruva-blocks' ), help: __( 'One screen shows a single framed screen without tabs.', 'doruva-blocks' ), fields: [
			{ key: 'label', label: __( 'Tab label', 'doruva-blocks' ) },
			{ key: 'title', label: L.title },
			{ key: 'text', label: L.text, type: 'textarea' },
			{ key: 'points', label: __( 'Points (one per line)', 'doruva-blocks' ), type: 'textarea', rows: 4 },
			{ key: 'frame', label: __( 'Frame', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Browser window', 'doruva-blocks' ), value: 'browser' }, { label: __( 'Phone', 'doruva-blocks' ), value: 'phone' }, { label: __( 'No frame', 'doruva-blocks' ), value: 'none' } ] },
			{ key: 'address', label: __( 'Address bar text', 'doruva-blocks' ) },
			{ key: 'svg', label: __( 'Screen as SVG code', 'doruva-blocks' ), type: 'svg', help: __( 'Drawn interface screen. Scripts, links and styles are removed.', 'doruva-blocks' ) },
			{ key: 'mediaId', label: __( 'Or a screenshot image', 'doruva-blocks' ), type: 'image' },
			{ key: 'alt', label: __( 'Description of the screen (for screen readers)', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'svg2', label: __( 'Phone screen over the corner, SVG code (optional)', 'doruva-blocks' ), type: 'svg' },
			{ key: 'alt2', label: __( 'Description of the phone screen', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'caption', label: __( 'Caption', 'doruva-blocks' ) },
			{ key: 'linkText', label: L.linkText },
			{ key: 'linkUrl', label: L.link, type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/changelog' ] = {
		settings: [
			{ key: 'limit', label: __( 'Show only the latest releases (0 = all)', 'doruva-blocks' ), type: 'range', min: 0, max: 12 },
			{ key: 'linkText', label: L.linkText, type: 'text' },
			{ key: 'linkUrl', label: L.link, type: 'url' }
		],
		repeater: { attr: 'items', title: __( 'Releases', 'doruva-blocks' ), titleKey: 'version', addLabel: __( 'Add release', 'doruva-blocks' ), fields: [
			{ key: 'version', label: __( 'Version', 'doruva-blocks' ) },
			{ key: 'date', label: __( 'Date (YYYY-MM-DD)', 'doruva-blocks' ) },
			{ key: 'title', label: L.title },
			{ key: 'summary', label: __( 'Summary', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'changes', label: __( 'Changes, one per line: new | text, improved | text, fixed | text or security | text', 'doruva-blocks' ), type: 'textarea', rows: 6 }
		] }
	};
	configs[ 'doruva-blocks/status' ] = {
		settings: [
			{ key: 'state', label: __( 'Overall state', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'All systems operational', 'doruva-blocks' ), value: 'ok' }, { label: __( 'Partial disruption', 'doruva-blocks' ), value: 'degraded' }, { label: __( 'Service outage', 'doruva-blocks' ), value: 'outage' }, { label: __( 'Scheduled maintenance', 'doruva-blocks' ), value: 'maint' } ] },
			{ key: 'title', label: __( 'Headline (empty = the state)', 'doruva-blocks' ), type: 'text' },
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Full panel', 'doruva-blocks' ), value: 'full' }, { label: __( 'One-line strip', 'doruva-blocks' ), value: 'strip' } ] },
			{ key: 'period', label: __( 'Period label (e.g. Last 90 days · 99.97 % uptime)', 'doruva-blocks' ), type: 'text' },
			{ key: 'note', label: __( 'Note under the panel', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'linkText', label: L.linkText, type: 'text' },
			{ key: 'linkUrl', label: L.link, type: 'url' }
		],
		repeater: { attr: 'items', title: __( 'Components', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add component', 'doruva-blocks' ), fields: [
			{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
			{ key: 'uptime', label: __( 'Uptime as shown (e.g. 99.98 %)', 'doruva-blocks' ) },
			{ key: 'days', label: __( 'Days, oldest first: o up, d degraded, x outage, - no data', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'note', label: __( 'Note (e.g. the last incident)', 'doruva-blocks' ) }
		] }
	};
	configs[ 'doruva-blocks/integrations' ] = {
		settings: [
			{ key: 'filter', label: __( 'Show the category filter', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'label', label: __( 'Accessible name of the filter', 'doruva-blocks' ), type: 'text' }
		],
		repeater: { attr: 'items', title: __( 'Integrations', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add integration', 'doruva-blocks' ), fields: [
			{ key: 'name', label: __( 'Name', 'doruva-blocks' ) },
			{ key: 'category', label: __( 'Category', 'doruva-blocks' ) },
			{ key: 'status', label: __( 'Status label (e.g. Built in, Beta, API)', 'doruva-blocks' ) },
			{ key: 'text', label: L.text, type: 'textarea', rows: 2 },
			{ key: 'svg', label: __( 'Icon as SVG code', 'doruva-blocks' ), type: 'svg', help: __( 'Paste an SVG that uses currentColor. Scripts and external references are removed.', 'doruva-blocks' ) },
			{ key: 'url', label: L.link, type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/request-form' ] = {
		settings: [
			{ key: 'title', label: L.title, type: 'text' },
			{ key: 'text', label: L.text, type: 'textarea', rows: 3 },
			{ key: 'whatsapp', label: __( 'WhatsApp number (the message goes here)', 'doruva-blocks' ), type: 'text' },
			{ key: 'email', label: __( 'Or an email address (used when there is no WhatsApp number)', 'doruva-blocks' ), type: 'text' },
			{ key: 'subject', label: __( 'Email subject', 'doruva-blocks' ), type: 'text' },
			{ key: 'intro', label: __( 'First line of the message', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'buttonText', label: __( 'Button text', 'doruva-blocks' ), type: 'text' },
			{ key: 'phone', label: __( 'Phone shown next to the button', 'doruva-blocks' ), type: 'text' },
			{ key: 'note', label: __( 'Note', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		],
		repeater: { attr: 'fields', title: __( 'Fields', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add field', 'doruva-blocks' ), fields: [
			{ key: 'label', label: __( 'Label', 'doruva-blocks' ) },
			{ key: 'type', label: __( 'Type', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Text', 'doruva-blocks' ), value: 'text' }, { label: __( 'Email', 'doruva-blocks' ), value: 'email' }, { label: __( 'Phone', 'doruva-blocks' ), value: 'tel' }, { label: __( 'Number', 'doruva-blocks' ), value: 'number' }, { label: __( 'Choice list', 'doruva-blocks' ), value: 'select' }, { label: __( 'Long text', 'doruva-blocks' ), value: 'textarea' } ] },
			{ key: 'options', label: __( 'Choices, one per line (choice list only)', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'placeholder', label: __( 'Example text inside the field', 'doruva-blocks' ) },
			{ key: 'required', label: __( 'Required', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'wide', label: __( 'Full width', 'doruva-blocks' ), type: 'toggle' }
		] }
	};
	configs[ 'doruva-blocks/series' ] = {
		settings: [
			{ key: 'label', label: __( 'Series name (accessible name of the sequence)', 'doruva-blocks' ), type: 'text' },
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Sequence down the page', 'doruva-blocks' ), value: 'sequence' }, { label: __( 'Horizontal strip', 'doruva-blocks' ), value: 'rail' } ] },
			{ key: 'allowSheet', label: __( 'Offer a contact-sheet view', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'view', label: __( 'Shown first', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Sequence', 'doruva-blocks' ), value: 'sequence' }, { label: __( 'Contact sheet', 'doruva-blocks' ), value: 'sheet' } ] },
			{ key: 'viewer', label: __( 'Open frames in a full-screen viewer', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'credit', label: __( 'Line next to the frame count (e.g. 2019–2023 · Tuz Gölü)', 'doruva-blocks' ), type: 'text' },
			{ key: 'priority', label: __( 'First frame is the main image of the page (load it first)', 'doruva-blocks' ), type: 'toggle' }
		],
		repeater: { attr: 'items', title: __( 'Frames', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add frame', 'doruva-blocks' ), help: __( 'The image description (alt text) comes from the media library.', 'doruva-blocks' ), fields: [
			{ key: 'mediaId', label: L.image, type: 'image' },
			{ key: 'title', label: L.title },
			{ key: 'place', label: __( 'Place', 'doruva-blocks' ) },
			{ key: 'date', label: __( 'Date (as shown, e.g. May 2022)', 'doruva-blocks' ) },
			{ key: 'camera', label: __( 'Camera and lens (optional)', 'doruva-blocks' ) },
			{ key: 'note', label: __( 'Note (optional)', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		] }
	};
	configs[ 'doruva-blocks/contact-sheet' ] = {
		settings: [
			{ key: 'edge', label: __( 'Edge print (e.g. PUS · TUZ · ROLL 07)', 'doruva-blocks' ), type: 'text' },
			{ key: 'columns', label: __( 'Frames per row', 'doruva-blocks' ), type: 'range', min: 3, max: 8 },
			{ key: 'tone', label: __( 'Sheet', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Dark (film)', 'doruva-blocks' ), value: 'dark' }, { label: __( 'Light (paper)', 'doruva-blocks' ), value: 'light' } ] },
			{ key: 'showLegend', label: __( 'Show the legend with counts', 'doruva-blocks' ), type: 'toggle' },
			{ key: 'showNotes', label: __( 'Show notes under the frames', 'doruva-blocks' ), type: 'toggle' }
		],
		repeater: { attr: 'items', title: __( 'Frames', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add frame', 'doruva-blocks' ), fields: [
			{ key: 'mediaId', label: L.image, type: 'image' },
			{ key: 'label', label: __( 'Frame number (e.g. 12A)', 'doruva-blocks' ) },
			{ key: 'mark', label: __( 'Grease-pencil mark', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'None', 'doruva-blocks' ), value: '' }, { label: __( 'Chosen (circle)', 'doruva-blocks' ), value: 'select' }, { label: __( 'Maybe (dot)', 'doruva-blocks' ), value: 'maybe' }, { label: __( 'Rejected (stroke)', 'doruva-blocks' ), value: 'reject' } ] },
			{ key: 'title', label: __( 'What the frame shows (for screen readers)', 'doruva-blocks' ) },
			{ key: 'note', label: __( 'Note', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'url', label: L.link, type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/editions' ] = {
		settings: [
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Rows: image beside the table', 'doruva-blocks' ), value: 'rows' }, { label: __( 'Cards in a grid', 'doruva-blocks' ), value: 'cards' } ] },
			{ key: 'headingLevel', label: __( 'Heading level of the print titles', 'doruva-blocks' ), type: 'range', min: 2, max: 4 },
			{ key: 'whatsapp', label: __( 'WhatsApp number for enquiries', 'doruva-blocks' ), type: 'text' },
			{ key: 'email', label: __( 'Or an email address (used when there is no WhatsApp number)', 'doruva-blocks' ), type: 'text' },
			{ key: 'message', label: /* translators: %s is written as is: it stands for the print title in the message. */ __( 'Enquiry message; %s is replaced by the print title', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'buttonText', label: __( 'Button text', 'doruva-blocks' ), type: 'text' },
			{ key: 'footnote', label: __( 'Footnote (taxes, framing, shipping)', 'doruva-blocks' ), type: 'textarea', rows: 3 }
		],
		repeater: { attr: 'items', title: __( 'Prints', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add print', 'doruva-blocks' ), fields: [
			{ key: 'mediaId', label: L.image, type: 'image' },
			{ key: 'code', label: __( 'Catalogue number (optional)', 'doruva-blocks' ) },
			{ key: 'title', label: L.title },
			{ key: 'series', label: __( 'Series', 'doruva-blocks' ) },
			{ key: 'year', label: __( 'Year', 'doruva-blocks' ) },
			{ key: 'paper', label: __( 'Paper and process', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'sizes', label: __( 'Sizes, one per line: size | edition | price | available (0 = sold out)', 'doruva-blocks' ), type: 'textarea', rows: 4 },
			{ key: 'note', label: __( 'Note', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		] }
	};
	/* Creator blocks (1.12) ------------------------------------------------ */
	var glyphs = [
		{ label: __( 'Photo', 'doruva-blocks' ), value: 'photo' },
		{ label: __( 'Video', 'doruva-blocks' ), value: 'video' },
		{ label: __( 'Short video', 'doruva-blocks' ), value: 'short' },
		{ label: __( 'Email', 'doruva-blocks' ), value: 'mail' },
		{ label: __( 'Chat', 'doruva-blocks' ), value: 'chat' },
		{ label: __( 'Pin board', 'doruva-blocks' ), value: 'pin' },
		{ label: __( 'Music', 'doruva-blocks' ), value: 'music' },
		{ label: __( 'Link', 'doruva-blocks' ), value: 'link' },
		{ label: __( 'Shopping bag', 'doruva-blocks' ), value: 'bag' },
		{ label: __( 'Tag', 'doruva-blocks' ), value: 'tag' },
		{ label: __( 'Gift', 'doruva-blocks' ), value: 'gift' },
		{ label: __( 'Plane', 'doruva-blocks' ), value: 'plane' },
		{ label: __( 'Pot', 'doruva-blocks' ), value: 'pot' },
		{ label: __( 'Home', 'doruva-blocks' ), value: 'home' },
		{ label: __( 'Broom', 'doruva-blocks' ), value: 'broom' },
		{ label: __( 'Sparkle', 'doruva-blocks' ), value: 'sparkle' },
		{ label: __( 'Heart', 'doruva-blocks' ), value: 'like' },
		{ label: __( 'Download', 'doruva-blocks' ), value: 'download' }
	];
	var glyphOptions = [ { label: __( 'None', 'doruva-blocks' ), value: '' } ].concat( glyphs );
	var colorField = function ( key, label ) {
		return { key: key, label: label, type: 'select', options: [ { label: __( 'Default', 'doruva-blocks' ), value: '' } ].concat( colorOptions() ) };
	};
	configs[ 'doruva-blocks/link-bio' ] = {
		settings: [
			{ key: 'mediaId', label: __( 'Profile photo', 'doruva-blocks' ), type: 'image' },
			{ key: 'name', label: __( 'Name', 'doruva-blocks' ), type: 'text' },
			{ key: 'handle', label: __( 'Handle (e.g. @name)', 'doruva-blocks' ), type: 'text' },
			{ key: 'location', label: __( 'Location', 'doruva-blocks' ), type: 'text' },
			{ key: 'bio', label: __( 'Short bio', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'stats', label: __( 'Figures, one per line: value | label', 'doruva-blocks' ), type: 'textarea', rows: 3 },
			{ key: 'sticker', label: __( 'Sticker text (optional)', 'doruva-blocks' ), type: 'text' },
			{ key: 'headingLevel', label: __( 'Heading level of the name (1 on a home page)', 'doruva-blocks' ), type: 'range', min: 1, max: 3 },
			{ key: 'priority', label: __( 'Load the photo first (use for the top section of a page)', 'doruva-blocks' ), type: 'toggle' }
		],
		repeaters: [
			{ attr: 'links', title: __( 'Link buttons', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add link', 'doruva-blocks' ), fields: [
				{ key: 'label', label: __( 'Label', 'doruva-blocks' ) },
				{ key: 'sub', label: __( 'Small line under the label', 'doruva-blocks' ) },
				{ key: 'url', label: L.link, type: 'url' },
				{ key: 'icon', label: __( 'Icon', 'doruva-blocks' ), type: 'select', options: glyphOptions },
				colorField( 'color', __( 'Button colour', 'doruva-blocks' ) ),
				{ key: 'featured', label: __( 'Highlight this link', 'doruva-blocks' ), type: 'toggle' }
			] },
			{ attr: 'socials', title: __( 'Social links', 'doruva-blocks' ), titleKey: 'label', addLabel: __( 'Add social link', 'doruva-blocks' ), help: __( 'Icons are simple generic drawings, not platform logos.', 'doruva-blocks' ), fields: [
				{ key: 'label', label: __( 'Accessible name (e.g. the platform)', 'doruva-blocks' ) },
				{ key: 'url', label: L.link, type: 'url' },
				{ key: 'icon', label: __( 'Icon', 'doruva-blocks' ), type: 'select', options: glyphs }
			] }
		]
	};
	configs[ 'doruva-blocks/reels' ] = {
		settings: [
			{ key: 'label', label: __( 'Accessible name of the list', 'doruva-blocks' ), type: 'text' },
			{ key: 'layout', label: __( 'Layout', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Rail that scrolls sideways', 'doruva-blocks' ), value: 'rail' }, { label: __( 'Grid', 'doruva-blocks' ), value: 'grid' } ] },
			{ key: 'headingLevel', label: __( 'Heading level of the video titles', 'doruva-blocks' ), type: 'range', min: 2, max: 4 }
		],
		repeater: { attr: 'items', title: __( 'Videos', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add video', 'doruva-blocks' ), help: __( 'Use short, small vertical clips (9:16, under 1 MB). The poster is shown until the clip plays.', 'doruva-blocks' ), fields: [
			{ key: 'videoId', label: __( 'Video file (MP4 or WebM)', 'doruva-blocks' ), type: 'video' },
			{ key: 'posterId', label: __( 'Poster image', 'doruva-blocks' ), type: 'image' },
			{ key: 'title', label: L.title },
			{ key: 'series', label: __( 'Series or category', 'doruva-blocks' ) },
			{ key: 'text', label: L.text, type: 'textarea', rows: 2 },
			{ key: 'duration', label: __( 'Length (e.g. 0:08)', 'doruva-blocks' ) },
			{ key: 'views', label: __( 'Views (e.g. 182K views)', 'doruva-blocks' ) },
			{ key: 'url', label: __( 'Link (post or page about the video)', 'doruva-blocks' ), type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/feed-grid' ] = {
		settings: [
			{ key: 'label', label: __( 'Accessible name of the grid', 'doruva-blocks' ), type: 'text' },
			{ key: 'columns', label: __( 'Columns', 'doruva-blocks' ), type: 'range', min: 2, max: 5 },
			{ key: 'handle', label: __( 'Handle shown above the grid', 'doruva-blocks' ), type: 'text' },
			{ key: 'buttonText', label: __( 'Button text', 'doruva-blocks' ), type: 'text' },
			{ key: 'buttonUrl', label: __( 'Button link', 'doruva-blocks' ), type: 'url' }
		],
		repeater: { attr: 'items', title: __( 'Photos', 'doruva-blocks' ), titleKey: 'caption', addLabel: __( 'Add photo', 'doruva-blocks' ), fields: [
			{ key: 'mediaId', label: L.image, type: 'image' },
			{ key: 'caption', label: __( 'Caption', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'type', label: __( 'Post type badge', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'Photo (no badge)', 'doruva-blocks' ), value: '' }, { label: __( 'Video', 'doruva-blocks' ), value: 'reel' }, { label: __( 'Several photos', 'doruva-blocks' ), value: 'carousel' } ] },
			{ key: 'likes', label: __( 'Likes (e.g. 12,4K)', 'doruva-blocks' ) },
			{ key: 'comments', label: __( 'Comments', 'doruva-blocks' ) },
			{ key: 'url', label: __( 'Link instead of the lightbox (optional)', 'doruva-blocks' ), type: 'url' }
		] }
	};
	configs[ 'doruva-blocks/promo-codes' ] = {
		settings: [
			{ key: 'copyText', label: __( 'Copy button text', 'doruva-blocks' ), type: 'text' },
			{ key: 'copiedText', label: __( 'Text after copying', 'doruva-blocks' ), type: 'text' },
			{ key: 'disclosure', label: __( 'Disclosure (advertising / affiliate note)', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'headingLevel', label: __( 'Heading level of the brand names', 'doruva-blocks' ), type: 'range', min: 2, max: 4 }
		],
		repeater: { attr: 'items', title: __( 'Codes', 'doruva-blocks' ), titleKey: 'brand', addLabel: __( 'Add code', 'doruva-blocks' ), fields: [
			{ key: 'brand', label: __( 'Brand', 'doruva-blocks' ) },
			{ key: 'logo', label: __( 'Brand logo (SVG, optional)', 'doruva-blocks' ), type: 'svg' },
			{ key: 'label', label: __( 'Small label (e.g. category)', 'doruva-blocks' ) },
			{ key: 'product', label: __( 'Product or favourite', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'offer', label: __( 'Offer (e.g. 15% off)', 'doruva-blocks' ) },
			{ key: 'code', label: __( 'Code', 'doruva-blocks' ) },
			{ key: 'note', label: __( 'Note (validity, conditions)', 'doruva-blocks' ), type: 'textarea', rows: 2 },
			{ key: 'url', label: L.link, type: 'url' },
			{ key: 'linkText', label: L.linkText },
			colorField( 'color', __( 'Card colour', 'doruva-blocks' ) )
		] }
	};
	configs[ 'doruva-blocks/media-kit' ] = {
		settings: [
			{ key: 'tone', label: __( 'Tone', 'doruva-blocks' ), type: 'select', options: [ { label: __( 'On light background', 'doruva-blocks' ), value: 'light' }, { label: __( 'On dark background', 'doruva-blocks' ), value: 'dark' } ] },
			{ key: 'headingLevel', label: __( 'Heading level of the chart titles', 'doruva-blocks' ), type: 'range', min: 2, max: 4 },
			{ key: 'note', label: __( 'Source and date of the figures', 'doruva-blocks' ), type: 'textarea', rows: 2 }
		],
		repeaters: [
			{ attr: 'platforms', title: __( 'Platforms', 'doruva-blocks' ), titleKey: 'name', addLabel: __( 'Add platform', 'doruva-blocks' ), fields: [
				{ key: 'name', label: __( 'Platform name', 'doruva-blocks' ) },
				{ key: 'icon', label: __( 'Icon', 'doruva-blocks' ), type: 'select', options: glyphs },
				{ key: 'value', label: __( 'Audience (e.g. 312K)', 'doruva-blocks' ) },
				{ key: 'label', label: __( 'Audience label (e.g. followers)', 'doruva-blocks' ) },
				{ key: 'meta', label: __( 'Details, one per line (engagement, average views)', 'doruva-blocks' ), type: 'textarea', rows: 3 },
				colorField( 'color', __( 'Card colour', 'doruva-blocks' ) )
			] },
			{ attr: 'charts', title: __( 'Audience breakdowns', 'doruva-blocks' ), titleKey: 'title', addLabel: __( 'Add breakdown', 'doruva-blocks' ), fields: [
				{ key: 'title', label: L.title },
				{ key: 'rows', label: __( 'Rows, one per line: label | percentage', 'doruva-blocks' ), type: 'textarea', rows: 5 },
				{ key: 'note', label: __( 'Note', 'doruva-blocks' ) },
				colorField( 'color', __( 'Bar colour', 'doruva-blocks' ) )
			] }
		]
	};
	Object.keys( configs ).forEach( function ( name ) {
		wp.blocks.registerBlockType( name, {
			edit: makeEdit( name, configs[ name ] ),
			save: function () {
				return null;
			}
		} );
	} );

	/* ------------------------------------------------------------------ */
	/* Hero (inner blocks)                                                */
	/* ------------------------------------------------------------------ */

	var HERO_TEMPLATE = [
		[ 'core/paragraph', { className: 'is-style-doruva-eyebrow', placeholder: __( 'Eyebrow', 'doruva-blocks' ) } ],
		[ 'core/heading', { level: 1, placeholder: __( 'Hero heading', 'doruva-blocks' ) } ],
		[ 'core/paragraph', { placeholder: __( 'One or two sentences that say what you do and for whom.', 'doruva-blocks' ) } ],
		[ 'core/buttons', {}, [ [ 'core/button', {} ] ] ]
	];

	wp.blocks.registerBlockType( 'doruva-blocks/hero', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var media = useSelect( function ( select ) {
				return a.mediaId ? select( 'core' ).getMedia( a.mediaId ) : null;
			}, [ a.mediaId ] );
			var src = media ? ( media.media_details && media.media_details.sizes && media.media_details.sizes.large ? media.media_details.sizes.large.source_url : media.source_url ) : '';
			var blockProps = be.useBlockProps( {
				className: 'doruva-blocks-hero is-' + a.variant + ' is-' + a.height + ( src ? ' has-media' : '' ),
				style: { '--doruva-blocks-hero-overlay': ( a.overlay / 100 ) }
			} );
			var innerProps = be.useInnerBlocksProps( { className: 'doruva-blocks-hero__content' }, { template: HERO_TEMPLATE } );
			var items = Array.isArray( a.asideItems ) ? a.asideItems : [];

			return el( Fragment, null,
				el( be.InspectorControls, null,
					el( c.PanelBody, { title: __( 'Photo', 'doruva-blocks' ), initialOpen: true },
						el( ImageField, { label: __( 'Background photo', 'doruva-blocks' ), value: a.mediaId, onChange: function ( v ) {
							set( { mediaId: v } );
						} } ),
						src ? el( c.FocalPointPicker, {
							label: __( 'Focal point', 'doruva-blocks' ),
							url: src,
							value: { x: a.focalX / 100, y: a.focalY / 100 },
							onChange: function ( v ) {
								set( { focalX: Math.round( v.x * 100 ), focalY: Math.round( v.y * 100 ) } );
							},
							__nextHasNoMarginBottom: true
						} ) : null,
						el( c.RangeControl, { label: __( 'Shade over the photo (%)', 'doruva-blocks' ), value: a.overlay, min: 0, max: 90, onChange: function ( v ) {
							set( { overlay: v } );
						}, __nextHasNoMarginBottom: true } )
					),
					el( c.PanelBody, { title: __( 'Layout', 'doruva-blocks' ), initialOpen: false },
						el( c.SelectControl, { label: __( 'Frame', 'doruva-blocks' ), value: a.variant, options: [ { label: __( 'Framed card', 'doruva-blocks' ), value: 'framed' }, { label: __( 'Full bleed', 'doruva-blocks' ), value: 'full' }, { label: __( 'Split: text beside the photo', 'doruva-blocks' ), value: 'split' } ], onChange: function ( v ) {
							set( { variant: v } );
						}, __nextHasNoMarginBottom: true } ),
						el( c.SelectControl, { label: __( 'Height', 'doruva-blocks' ), value: a.height, options: [ { label: __( 'Tall', 'doruva-blocks' ), value: 'tall' }, { label: __( 'Medium', 'doruva-blocks' ), value: 'medium' }, { label: __( 'Short', 'doruva-blocks' ), value: 'short' } ], onChange: function ( v ) {
							set( { height: v } );
						}, __nextHasNoMarginBottom: true } ),
						el( c.ToggleControl, { label: __( 'Show scroll cue', 'doruva-blocks' ), checked: !! a.scrollCue, onChange: function ( v ) {
							set( { scrollCue: v } );
						}, __nextHasNoMarginBottom: true } ),
						el( c.ToggleControl, { label: __( 'Load the photo first (use for the top section of a page)', 'doruva-blocks' ), checked: a.priority !== false, onChange: function ( v ) {
							set( { priority: v } );
						}, __nextHasNoMarginBottom: true } )
					),
					el( c.PanelBody, { title: __( 'Key figures card', 'doruva-blocks' ), initialOpen: false },
						el( c.TextControl, { label: __( 'Card title', 'doruva-blocks' ), value: a.asideTitle, onChange: function ( v ) {
							set( { asideTitle: v } );
						}, __nextHasNoMarginBottom: true } ),
						el( Repeater, { items: items, titleKey: 'label', addLabel: __( 'Add figure', 'doruva-blocks' ), fields: [
							{ key: 'value', label: __( 'Value', 'doruva-blocks' ) },
							{ key: 'label', label: __( 'Label', 'doruva-blocks' ) }
						], onChange: function ( v ) {
							set( { asideItems: v } );
						} } )
					)
				),
				el( 'section', blockProps,
					src ? el( 'div', { className: 'doruva-blocks-hero__media' }, el( 'img', { className: 'doruva-blocks-hero__img', src: src, alt: '', style: { objectPosition: a.focalX + '% ' + a.focalY + '%' } } ) ) : null,
					el( 'div', { className: 'doruva-blocks-hero__inner' },
						el( 'div', innerProps ),
						items.length ? el( 'aside', { className: 'doruva-blocks-hero__aside' },
							a.asideTitle ? el( 'p', { className: 'doruva-blocks-hero__aside-title' }, a.asideTitle ) : null,
							el( 'dl', { className: 'doruva-blocks-hero__facts' }, items.map( function ( it, i ) {
								return el( 'div', { key: i, className: 'doruva-blocks-hero__fact' }, el( 'dt', null, it.label ), el( 'dd', null, it.value ) );
							} ) )
						) : null
					)
				)
			);
		},
		save: function () {
			return el( be.InnerBlocks.Content );
		}
	} );
}( window.wp ) );
