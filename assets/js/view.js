/**
 * Doruva Blocks – front-end enhancements. Loaded only on pages that contain a
 * Doruva block. Every block is complete without this file: it only adds
 * counting, tab behaviour, carousel buttons, the marquee loop and the price
 * switch. Nothing is hidden before an observer fires.
 */
( function () {
	'use strict';

	var doc = document;
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var lang = doc.documentElement.lang || undefined;

	function each( selector, fn, scope ) {
		Array.prototype.forEach.call( ( scope || doc ).querySelectorAll( selector ), fn );
	}

	/**
	 * Runs fn once, shortly before el scrolls into view. Elements already in
	 * view are left alone (their final state is already visible).
	 */
	function beforeView( el, fn ) {
		if ( ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var rect = el.getBoundingClientRect();
		if ( rect.top < window.innerHeight && rect.bottom > 0 ) {
			return;
		}
		var obs = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					obs.disconnect();
					fn( el );
				}
			} );
		}, { rootMargin: '0px 0px 12% 0px' } );
		obs.observe( el );
	}

	/* Counters ---------------------------------------------------------- */
	if ( ! reduce ) {
		each( '[data-doruva-blocks-count]', function ( el ) {
			var target = parseFloat( el.getAttribute( 'data-doruva-blocks-count' ) );
			var decimals = parseInt( el.getAttribute( 'data-decimals' ), 10 ) || 0;
			if ( isNaN( target ) ) {
				return;
			}
			var final = el.textContent;
			var fmt;
			try {
				var nf = new Intl.NumberFormat( lang, { minimumFractionDigits: decimals, maximumFractionDigits: decimals } );
				fmt = function ( v ) {
					return nf.format( v );
				};
			} catch ( e ) {
				fmt = function ( v ) {
					return v.toFixed( decimals );
				};
			}
			beforeView( el, function () {
				var start = null;
				var duration = 1600;
				el.textContent = fmt( 0 );
				var step = function ( ts ) {
					start = start || ts;
					var p = Math.min( ( ts - start ) / duration, 1 );
					var eased = 1 - Math.pow( 1 - p, 4 );
					el.textContent = p < 1 ? fmt( target * eased ) : final;
					if ( p < 1 ) {
						window.requestAnimationFrame( step );
					}
				};
				window.requestAnimationFrame( step );
			} );
		} );
	}

	/* Tabs -------------------------------------------------------------- */
	each( '[data-doruva-blocks-tabs]', function ( root ) {
		var list = root.querySelector( '.doruva-blocks-tabs__list' );
		var tabs = Array.prototype.slice.call( root.querySelectorAll( '.doruva-blocks-tabs__tab' ) );
		if ( ! list || tabs.length < 2 ) {
			return;
		}
		list.hidden = false;
		list.setAttribute( 'role', 'tablist' );
		if ( list.getAttribute( 'data-label' ) ) {
			list.setAttribute( 'aria-label', list.getAttribute( 'data-label' ) );
		}
		root.classList.add( 'is-ready' );
		var select = function ( index, focus ) {
			tabs.forEach( function ( tab, i ) {
				var panel = doc.getElementById( tab.getAttribute( 'data-panel' ) );
				var on = i === index;
				tab.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				tab.setAttribute( 'tabindex', on ? '0' : '-1' );
				if ( panel ) {
					panel.hidden = ! on;
					if ( on && ! reduce ) {
						panel.classList.remove( 'is-entering' );
						void panel.offsetWidth; // Restart the entrance animation.
						panel.classList.add( 'is-entering' );
					}
				}
			} );
			if ( focus ) {
				tabs[ index ].focus();
			}
		};
		tabs.forEach( function ( tab, i ) {
			var panel = doc.getElementById( tab.getAttribute( 'data-panel' ) );
			tab.setAttribute( 'role', 'tab' );
			tab.setAttribute( 'aria-controls', tab.getAttribute( 'data-panel' ) );
			if ( panel ) {
				panel.setAttribute( 'role', 'tabpanel' );
				panel.setAttribute( 'aria-labelledby', tab.id );
				panel.setAttribute( 'tabindex', '0' );
			}
			tab.addEventListener( 'click', function () {
				select( i, false );
			} );
			tab.addEventListener( 'keydown', function ( e ) {
				var next = null;
				if ( e.key === 'ArrowRight' || e.key === 'ArrowDown' ) {
					next = ( i + 1 ) % tabs.length;
				} else if ( e.key === 'ArrowLeft' || e.key === 'ArrowUp' ) {
					next = ( i - 1 + tabs.length ) % tabs.length;
				} else if ( e.key === 'Home' ) {
					next = 0;
				} else if ( e.key === 'End' ) {
					next = tabs.length - 1;
				}
				if ( next !== null ) {
					e.preventDefault();
					select( next, true );
				}
			} );
		} );
		select( 0, false );
	} );

	/* Carousel ---------------------------------------------------------- */
	var i18n = window.doruvaBlocksView || {};

	/*
	 * Rail controls: horizontal rails keep native scrolling (touch, trackpad,
	 * keyboard) and get previous/next buttons plus a progress line instead of
	 * a browser scrollbar. Without JavaScript the scrollbar stays visible.
	 */
	function railNav( root, track, items ) {
		if ( ! track || items.length < 2 ) {
			return;
		}
		var nav = doc.createElement( 'div' );
		nav.className = 'doruva-blocks-quotes__nav doruva-blocks-railnav';
		var bar = doc.createElement( 'span' );
		bar.className = 'doruva-blocks-quotes__bar';
		bar.setAttribute( 'aria-hidden', 'true' );
		bar.innerHTML = '<span></span>';
		var btns = {};
		var step = function () {
			var a = items[ 0 ].getBoundingClientRect();
			var b = items[ 1 ].getBoundingClientRect();
			var one = Math.abs( b.left - a.left ) || a.width || 200;
			return Math.max( one, Math.floor( track.clientWidth / one ) * one );
		};
		var mk = function ( dir, label ) {
			var btn = doc.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'doruva-blocks-quotes__btn is-' + ( dir < 0 ? 'prev' : 'next' );
			btn.setAttribute( 'aria-label', label );
			btn.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="' + ( dir < 0 ? 'M19 12H5M11 6l-6 6 6 6' : 'M5 12h14M13 6l6 6-6 6' ) + '" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
			btn.addEventListener( 'click', function () {
				var max = track.scrollWidth - track.clientWidth;
				var to = Math.max( 0, Math.min( max, track.scrollLeft + dir * step() ) );
				// Snap points can pull a short programmatic scroll back to its
				// start, so snapping is paused until the scroll has settled.
				track.style.scrollSnapType = 'none';
				track.scrollTo( { left: to, behavior: reduce ? 'auto' : 'smooth' } );
				window.clearTimeout( btn._snap );
				btn._snap = window.setTimeout( function () {
					track.style.scrollSnapType = '';
				}, reduce ? 50 : 700 );
			} );
			btns[ dir ] = btn;
			return btn;
		};
		nav.appendChild( bar );
		nav.appendChild( mk( -1, i18n.prev || 'Previous' ) );
		nav.appendChild( mk( 1, i18n.next || 'Next' ) );
		root.appendChild( nav );
		root.classList.add( 'has-railnav' );
		var update = function () {
			var max = track.scrollWidth - track.clientWidth;
			if ( max <= 4 ) {
				nav.hidden = true;
				return;
			}
			nav.hidden = false;
			var ratio = Math.min( 1, Math.max( 0, track.scrollLeft / max ) );
			var shown = track.clientWidth / track.scrollWidth;
			bar.firstChild.style.transform = 'scaleX(' + ( shown + ( 1 - shown ) * ratio ) + ')';
			btns[ -1 ].disabled = track.scrollLeft <= 4;
			btns[ 1 ].disabled = track.scrollLeft >= max - 4;
		};
		var raf = 0;
		var later = function () {
			window.cancelAnimationFrame( raf );
			raf = window.requestAnimationFrame( update );
		};
		track.addEventListener( 'scroll', later, { passive: true } );
		window.addEventListener( 'resize', later );
		update();
	}
	each( '.doruva-blocks-reels.is-rail', function ( root ) {
		var list = root.querySelector( '.doruva-blocks-reels__list' );
		railNav( root, list, list ? Array.prototype.slice.call( list.children ) : [] );
	} );
	each( '[data-doruva-blocks-carousel]', function ( root ) {
		var track = root.querySelector( '.doruva-blocks-quotes__track' );
		var slides = track ? Array.prototype.slice.call( track.children ) : [];
		if ( slides.length < 2 ) {
			return;
		}
		slides.forEach( function ( s, i ) {
			s.setAttribute( 'role', 'group' );
			s.setAttribute( 'aria-roledescription', i18n.slide || 'slide' );
			s.setAttribute( 'aria-label', ( i + 1 ) + ' / ' + slides.length );
		} );
		var nav = doc.createElement( 'div' );
		nav.className = 'doruva-blocks-quotes__nav';
		var count = doc.createElement( 'span' );
		count.className = 'doruva-blocks-quotes__count';
		count.setAttribute( 'aria-live', 'polite' );
		var bar = doc.createElement( 'span' );
		bar.className = 'doruva-blocks-quotes__bar';
		bar.innerHTML = '<span></span>';
		var mk = function ( dir, label ) {
			var b = doc.createElement( 'button' );
			b.type = 'button';
			b.className = 'doruva-blocks-quotes__btn is-' + ( dir < 0 ? 'prev' : 'next' );
			b.setAttribute( 'aria-label', label );
			b.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="' + ( dir < 0 ? 'M19 12H5M11 6l-6 6 6 6' : 'M5 12h14M13 6l6 6-6 6' ) + '" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
			b.addEventListener( 'click', function () {
				var w = slides[ 0 ].getBoundingClientRect().width;
				var atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 8;
				var atStart = track.scrollLeft <= 4;
				var behavior = reduce ? 'auto' : 'smooth';
				if ( dir > 0 && atEnd ) {
					track.scrollTo( { left: 0, behavior: behavior } );
				} else if ( dir < 0 && atStart ) {
					track.scrollTo( { left: track.scrollWidth, behavior: behavior } );
				} else {
					track.scrollBy( { left: dir * w, behavior: behavior } );
				}
			} );
			return b;
		};
		nav.appendChild( count );
		nav.appendChild( bar );
		nav.appendChild( mk( -1, i18n.prev || 'Previous' ) );
		nav.appendChild( mk( 1, i18n.next || 'Next' ) );
		root.appendChild( nav );
		var update = function () {
			var w = slides[ 0 ].getBoundingClientRect().width || 1;
			var idx = Math.min( slides.length - 1, Math.round( track.scrollLeft / w ) );
			count.textContent = String( idx + 1 ).padStart( 2, '0' ) + ' / ' + String( slides.length ).padStart( 2, '0' );
			bar.firstChild.style.transform = 'scaleX(' + ( ( idx + 1 ) / slides.length ) + ')';
		};
		var raf = 0;
		track.addEventListener( 'scroll', function () {
			window.cancelAnimationFrame( raf );
			raf = window.requestAnimationFrame( update );
		}, { passive: true } );
		update();
		root.classList.add( 'is-ready' );
	} );

	/**
	 * Adds a visible pause / play button to a looping band (WCAG 2.2.2).
	 * The band pauses on hover as before; the button keeps it paused.
	 */
	function motionToggle( root ) {
		var t = window.doruvaBlocksView || {};
		var btn = doc.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'doruva-blocks-motion-toggle';
		var paint = function () {
			var paused = root.classList.contains( 'is-paused' );
			btn.setAttribute( 'aria-pressed', paused ? 'true' : 'false' );
			btn.innerHTML = ( paused ? '<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>' : '<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" focusable="false"><path d="M7 5h4v14H7zM13 5h4v14h-4z" fill="currentColor"/></svg>' ) + '<span></span>';
			btn.lastChild.textContent = paused ? ( t.playBand || 'Play' ) : ( t.pauseBand || 'Pause' );
		};
		btn.addEventListener( 'click', function () {
			root.classList.toggle( 'is-paused' );
			paint();
		} );
		paint();
		root.appendChild( btn );
	}

	/* Marquee ----------------------------------------------------------- */
	if ( ! reduce ) {
		each( '.doruva-blocks-logos.is-marquee', function ( root ) {
			var track = root.querySelector( '.doruva-blocks-logos__track' );
			if ( ! track || track.children.length < 3 ) {
				return;
			}
			var copy = track.cloneNode( true );
			copy.setAttribute( 'aria-hidden', 'true' );
			each( 'a', function ( a ) {
				a.setAttribute( 'tabindex', '-1' );
			}, copy );
			track.parentNode.appendChild( copy );
			root.classList.add( 'is-running' );
			motionToggle( root );
		} );
		each( '.doruva-blocks-marquee', function ( root ) {
			root.classList.add( 'is-running' );
			motionToggle( root );
		} );
	}

	/* Price switch ------------------------------------------------------ */
	each( '[data-doruva-blocks-plans]', function ( root ) {
		var sw = root.querySelector( '.doruva-blocks-plans__switch' );
		if ( ! sw ) {
			return;
		}
		sw.hidden = false;
		var buttons = Array.prototype.slice.call( sw.querySelectorAll( 'button' ) );
		var set = function ( which ) {
			buttons.forEach( function ( b ) {
				b.setAttribute( 'aria-checked', b.getAttribute( 'data-set' ) === which ? 'true' : 'false' );
			} );
			each( '[data-set]', function ( node ) {
				if ( node.tagName !== 'BUTTON' ) {
					node.hidden = node.getAttribute( 'data-set' ) !== which;
				}
			}, root.querySelector( '.doruva-blocks-plans__list' ) );
		};
		buttons.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				set( b.getAttribute( 'data-set' ) );
			} );
		} );
	} );

	/* Opening hours: mark today's row in the visitor's own week ---------- */
	each( '[data-doruva-blocks-hours]', function ( root ) {
		var day = new Date().getDay() || 7; // 1 = Monday ... 7 = Sunday.
		var label = ( window.doruvaBlocksView && window.doruvaBlocksView.today ) || 'Today';
		each( 'tr[data-days]', function ( row ) {
			if ( ( ',' + row.getAttribute( 'data-days' ) + ',' ).indexOf( ',' + day + ',' ) === -1 ) {
				return;
			}
			row.classList.add( 'is-today' );
			var th = row.querySelector( 'th' );
			if ( th && ! th.querySelector( '.doruva-blocks-hours__today' ) ) {
				var badge = doc.createElement( 'span' );
				badge.className = 'doruva-blocks-hours__today';
				badge.textContent = label;
				th.appendChild( badge );
			}
		}, root );
	} );

	/* Reservation: live "open now" line and the WhatsApp request form ---- */
	( function () {
		var S = window.doruvaBlocksView || {};
		var fmt = function ( str, a, b ) {
			return String( str ).replace( '%1$s', a ).replace( '%2$s', b ).replace( '%s', a );
		};
		var mins = function ( hm ) {
			var p = hm.split( ':' );
			return parseInt( p[ 0 ], 10 ) * 60 + parseInt( p[ 1 ], 10 );
		};
		var nowIn = function ( tz ) {
			var d = new Date();
			try {
				var parts = new Intl.DateTimeFormat( 'en-GB', { timeZone: tz || undefined, weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' } ).formatToParts( d );
				var o = {};
				parts.forEach( function ( x ) {
					o[ x.type ] = x.value;
				} );
				var map = { Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6, Sun: 7 };
				return { day: map[ o.weekday ] || ( d.getDay() || 7 ), min: parseInt( o.hour, 10 ) * 60 + parseInt( o.minute, 10 ) };
			} catch ( e ) {
				return { day: d.getDay() || 7, min: d.getHours() * 60 + d.getMinutes() };
			}
		};
		var dayName = function ( iso ) {
			// 2024-01-01 was a Monday.
			try {
				return new Intl.DateTimeFormat( lang, { weekday: 'long' } ).format( new Date( 2024, 0, iso ) );
			} catch ( e ) {
				return String( iso );
			}
		};
		each( '.doruva-blocks-resv__status[data-schedule]', function ( el ) {
			var rules;
			try {
				rules = JSON.parse( el.getAttribute( 'data-schedule' ) );
			} catch ( e ) {
				return;
			}
			var now = nowIn( el.getAttribute( 'data-tz' ) );
			var text = el.querySelector( '.doruva-blocks-resv__status-text' );
			var open = null;
			rules.forEach( function ( r ) {
				var o = mins( r[ 1 ] );
				var c = mins( r[ 2 ] );
				var late = c <= o; // Closes after midnight.
				r[ 0 ].forEach( function ( d ) {
					if ( d === now.day && now.min >= o && ( late || now.min < c ) ) {
						open = r[ 2 ];
					}
					var next = d % 7 + 1;
					if ( late && next === now.day && now.min < c ) {
						open = r[ 2 ];
					}
				} );
			} );
			if ( open ) {
				el.classList.add( 'is-open' );
				text.textContent = fmt( S.openNow || 'Open now · closes at %s', open.replace( ':', '.' ) );
				return;
			}
			for ( var i = 0; i < 8; i++ ) {
				var day = ( now.day - 1 + i ) % 7 + 1;
				var best = null;
				rules.forEach( function ( r ) {
					if ( r[ 0 ].indexOf( day ) !== -1 && ( i > 0 || mins( r[ 1 ] ) > now.min ) ) {
						if ( ! best || mins( r[ 1 ] ) < mins( best ) ) {
							best = r[ 1 ];
						}
					}
				} );
				if ( best ) {
					var label = 0 === i ? ( S.todayLow || 'today' ) : ( 1 === i ? ( S.tomorrow || 'tomorrow' ) : dayName( day ) );
					el.classList.add( 'is-closed' );
					text.textContent = fmt( S.opensAt || 'Closed now · opens %1$s at %2$s', label, best.replace( ':', '.' ) );
					return;
				}
			}
		} );
		each( '[data-doruva-blocks-resv-form]', function ( form ) {
			form.addEventListener( 'submit', function () {
				var hidden = form.querySelector( 'input[name="text"]' );
				if ( ! hidden ) {
					return;
				}
				var lines = [ hidden.getAttribute( 'data-base' ) || '' ];
				each( '[data-field]', function ( f ) {
					var v = f.value;
					if ( ! v ) {
						return;
					}
					if ( 'date' === f.type ) {
						try {
							var p = v.split( '-' );
							v = new Intl.DateTimeFormat( lang, { weekday: 'long', day: 'numeric', month: 'long' } ).format( new Date( +p[ 0 ], +p[ 1 ] - 1, +p[ 2 ] ) );
						} catch ( e ) {}
					}
					var label = form.querySelector( 'label[for="' + f.id + '"]' );
					lines.push( ( label ? label.textContent.replace( /\s*\(.*\)\s*$/, '' ) + ': ' : '' ) + v );
				}, form );
				hidden.value = lines.join( '\n' ).trim();
			} );
		} );
	}() );

	/* Project grid: filter in place (the links work on their own) -------- */
	each( '[data-doruva-blocks-pgrid]', function ( root ) {
		var state = { sector: root.getAttribute( 'data-sector' ) || '', country: root.getAttribute( 'data-country' ) || '' };
		var count = root.querySelector( '.doruva-blocks-pgrid__count' );
		var empty = root.querySelector( '.doruva-blocks-pgrid__empty' );
		var href = function ( s, c ) {
			var q = [];
			if ( s ) {
				q.push( 'sector=' + encodeURIComponent( s ) );
			}
			if ( c ) {
				q.push( 'country=' + encodeURIComponent( c ) );
			}
			return '?' + q.join( '&' );
		};
		var apply = function () {
			var shown = 0;
			each( '.doruva-blocks-pgrid__item', function ( item ) {
				var ok = ( ! state.sector || item.getAttribute( 'data-sector' ) === state.sector ) && ( ! state.country || item.getAttribute( 'data-country' ) === state.country );
				item.hidden = ! ok;
				shown += ok ? 1 : 0;
			}, root );
			each( '.doruva-blocks-pgrid__group', function ( group ) {
				var dim = group.getAttribute( 'data-dim' );
				each( '.doruva-blocks-pgrid__chip', function ( chip ) {
					var v = chip.getAttribute( 'data-value' );
					if ( v === state[ dim ] ) {
						chip.setAttribute( 'aria-current', 'true' );
					} else {
						chip.removeAttribute( 'aria-current' );
					}
					chip.setAttribute( 'href', 'sector' === dim ? href( v, state.country ) : href( state.sector, v ) );
				}, group );
			}, root );
			if ( count ) {
				count.textContent = ( shown === 1 ? count.getAttribute( 'data-one' ) : count.getAttribute( 'data-many' ) ).replace( '%d', shown );
			}
			if ( empty ) {
				empty.hidden = shown > 0;
			}
		};
		root.addEventListener( 'click', function ( e ) {
			var chip = e.target.closest ? e.target.closest( '.doruva-blocks-pgrid__chip' ) : null;
			if ( ! chip || e.metaKey || e.ctrlKey || e.shiftKey ) {
				return;
			}
			e.preventDefault();
			state[ chip.closest( '.doruva-blocks-pgrid__group' ).getAttribute( 'data-dim' ) ] = chip.getAttribute( 'data-value' );
			apply();
			if ( window.history && window.history.replaceState ) {
				var u = href( state.sector, state.country );
				window.history.replaceState( null, '', '?' === u ? window.location.pathname : u );
			}
		} );
	} );

	/* Newsletter preview: without a form address nothing is sent; say so. -- */
	each( 'form[data-doruva-blocks-demo]', function ( form ) {
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var status = form.querySelector( '.doruva-blocks-newsletter__status' );
			if ( status ) {
				status.textContent = status.getAttribute( 'data-message' ) || '';
			}
		} );
	} );
	/* Work grid: filter in place (the links work on their own) ------------ */
	var finePointer = window.matchMedia && window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	each( '[data-doruva-blocks-work]', function ( root ) {
		var cur = root.getAttribute( 'data-doruva-blocks-work' ) || '';
		var count = root.querySelector( '.doruva-blocks-work__count' );
		var empty = root.querySelector( '.doruva-blocks-work__empty' );
		var apply = function () {
			var shown = 0;
			each( '.doruva-blocks-work__item', function ( item ) {
				var ok = ! cur || ( ' ' + item.getAttribute( 'data-terms' ) + ' ' ).indexOf( ' ' + cur + ' ' ) !== -1;
				item.hidden = ! ok;
				shown += ok ? 1 : 0;
			}, root );
			each( '.doruva-blocks-work__chip', function ( chip ) {
				if ( chip.getAttribute( 'data-value' ) === cur ) {
					chip.setAttribute( 'aria-current', 'true' );
				} else {
					chip.removeAttribute( 'aria-current' );
				}
			}, root );
			if ( count ) {
				count.textContent = ( shown === 1 ? count.getAttribute( 'data-one' ) : count.getAttribute( 'data-many' ) ).replace( '%d', shown );
			}
			if ( empty ) {
				empty.hidden = shown > 0;
			}
		};
		root.addEventListener( 'click', function ( e ) {
			var chip = e.target.closest ? e.target.closest( '.doruva-blocks-work__chip' ) : null;
			if ( ! chip || e.metaKey || e.ctrlKey || e.shiftKey ) {
				return;
			}
			e.preventDefault();
			cur = chip.getAttribute( 'data-value' ) || '';
			apply();
			if ( window.history && window.history.replaceState ) {
				window.history.replaceState( null, '', cur ? '?discipline=' + encodeURIComponent( cur ) : window.location.pathname );
			}
		} );

		// A label (and, in the index layout, the cover) follows the pointer.
		if ( reduce || ! finePointer ) {
			return;
		}
		var tip = doc.createElement( 'span' );
		tip.className = 'doruva-blocks-work__cursor';
		tip.setAttribute( 'aria-hidden', 'true' );
		var tipLabel = doc.createElement( 'span' );
		tipLabel.textContent = root.getAttribute( 'data-cursor' ) || '';
		tip.appendChild( tipLabel );
		root.appendChild( tip );
		var x = 0;
		var y = 0;
		var raf = 0;
		var move = function () {
			raf = 0;
			var r = root.getBoundingClientRect();
			tip.style.transform = 'translate3d(' + ( x - r.left ) + 'px,' + ( y - r.top ) + 'px,0)';
		};
		root.addEventListener( 'pointermove', function ( e ) {
			x = e.clientX;
			y = e.clientY;
			var card = e.target.closest ? e.target.closest( '.doruva-blocks-work__item.has-link' ) : null;
			root.classList.toggle( 'is-pointing', !! card );
			if ( root.classList.contains( 'is-index' ) ) {
				var img = card ? card.querySelector( '.doruva-blocks-work__media img' ) : null;
				var holder = tip.querySelector( 'img' );
				if ( img && ( ! holder || holder.getAttribute( 'data-src' ) !== img.currentSrc ) ) {
					if ( holder ) {
						tip.removeChild( holder );
					}
					holder = doc.createElement( 'img' );
					holder.alt = '';
					holder.src = img.currentSrc || img.src;
					holder.setAttribute( 'data-src', img.currentSrc || img.src );
					tip.insertBefore( holder, tipLabel );
				}
			}
			if ( ! raf ) {
				raf = window.requestAnimationFrame( move );
			}
		} );
		root.addEventListener( 'pointerleave', function () {
			root.classList.remove( 'is-pointing' );
		} );
		root.classList.add( 'has-cursor' );
	} );

	/* Kinetic heading: the changing word ---------------------------------- */
	if ( ! reduce ) {
		each( '[data-doruva-blocks-kinetic]', function ( root ) {
			var words = root.querySelectorAll( '.doruva-blocks-kinetic__word' );
			var rot = root.querySelector( '.doruva-blocks-kinetic__rot' );
			if ( words.length < 2 || ! rot ) {
				return;
			}
			var t = Math.max( 1200, parseFloat( root.getAttribute( 'data-doruva-blocks-kinetic' ) ) * 1000 || 2200 );
			var i = 0;
			var timer = 0;
			var size = function () {
				var w = 0;
				Array.prototype.forEach.call( words, function ( word ) {
					w = Math.max( w, word.scrollWidth );
				} );
				rot.style.setProperty( '--doruva-blocks-kinetic-w', w + 'px' );
			};
			var turns = 0;
			var step = function () {
				turns++;
				if ( turns > words.length * 2 - 1 ) {
					stop();
				}
				words[ i ].classList.remove( 'is-on' );
				words[ i ].classList.add( 'is-off' );
				var prev = words[ i ];
				window.setTimeout( function () {
					prev.classList.remove( 'is-off' );
				}, 700 );
				i = ( i + 1 ) % words.length;
				words[ i ].classList.add( 'is-on' );
			};
			var start = function () {
				if ( ! timer ) {
					timer = window.setInterval( step, t );
				}
			};
			var stop = function () {
				window.clearInterval( timer );
				timer = 0;
			};
			root.classList.add( 'is-running' );
			size();
			window.addEventListener( 'resize', size );
			if ( 'IntersectionObserver' in window ) {
				new IntersectionObserver( function ( entries ) {
					if ( entries[ 0 ].isIntersecting ) {
						start();
					} else {
						stop();
					}
				} ).observe( root );
			} else {
				start();
			}
			doc.addEventListener( 'visibilitychange', function () {
				if ( doc.hidden ) {
					stop();
				}
			} );
		} );
	}

	/* Project index: filters, view switch and row preview ----------------- */
	each( '[data-doruva-blocks-pindex]', function ( root ) {
		var cur = root.getAttribute( 'data-doruva-blocks-pindex' ) || '';
		var view = root.classList.contains( 'is-view-grid' ) ? 'grid' : 'table';
		var table = root.querySelector( '.doruva-blocks-pindex__table-wrap' );
		var grid = root.querySelector( '.doruva-blocks-pindex__grid' );
		var count = root.querySelector( '.doruva-blocks-pindex__count' );
		var sum = root.querySelector( '.doruva-blocks-pindex__sum' );
		var empty = root.querySelector( '.doruva-blocks-pindex__empty' );
		var fmt = window.Intl && Intl.NumberFormat ? new Intl.NumberFormat( lang ) : null;
		var apply = function () {
			var shown = 0;
			var area = 0;
			each( 'tbody tr[data-term]', function ( row ) {
				var ok = ! cur || row.getAttribute( 'data-term' ) === cur;
				row.hidden = ! ok;
				if ( ok ) {
					shown++;
					var a = row.querySelector( '.is-area' );
					area += a ? parseFloat( ( a.textContent || '' ).replace( /[^\d]/g, '' ) ) || 0 : 0;
				}
			}, root );
			each( '.doruva-blocks-pindex__card', function ( card ) {
				card.hidden = !! cur && card.getAttribute( 'data-term' ) !== cur;
			}, root );
			each( '.doruva-blocks-pindex__chip', function ( chip ) {
				if ( chip.getAttribute( 'data-value' ) === cur ) {
					chip.setAttribute( 'aria-current', 'true' );
				} else {
					chip.removeAttribute( 'aria-current' );
				}
			}, root );
			each( '.doruva-blocks-pindex__view', function ( v ) {
				if ( v.getAttribute( 'data-view' ) === view ) {
					v.setAttribute( 'aria-current', 'true' );
				} else {
					v.removeAttribute( 'aria-current' );
				}
			}, root );
			if ( table ) {
				table.hidden = view !== 'table';
			}
			if ( grid ) {
				grid.hidden = view !== 'grid';
			}
			root.classList.toggle( 'is-view-grid', view === 'grid' );
			root.classList.toggle( 'is-view-table', view === 'table' );
			if ( count ) {
				count.textContent = ( shown === 1 ? count.getAttribute( 'data-one' ) : count.getAttribute( 'data-many' ) ).replace( '%d', shown );
			}
			if ( sum ) {
				sum.textContent = fmt ? fmt.format( area ) : String( area );
			}
			if ( empty ) {
				empty.hidden = shown > 0;
			}
		};
		root.addEventListener( 'click', function ( e ) {
			var link = e.target.closest ? e.target.closest( '.doruva-blocks-pindex__chip, .doruva-blocks-pindex__view' ) : null;
			if ( ! link || e.metaKey || e.ctrlKey || e.shiftKey ) {
				return;
			}
			e.preventDefault();
			if ( link.hasAttribute( 'data-view' ) ) {
				view = link.getAttribute( 'data-view' );
			} else {
				cur = link.getAttribute( 'data-value' ) || '';
			}
			apply();
			if ( window.history && window.history.replaceState ) {
				var q = [];
				if ( cur ) {
					q.push( 'typology=' + encodeURIComponent( cur ) );
				}
				if ( view !== 'table' ) {
					q.push( 'view=' + view );
				}
				window.history.replaceState( null, '', q.length ? '?' + q.join( '&' ) : window.location.pathname );
			}
		} );

		// On fine pointers a table row shows its image beside the pointer.
		if ( reduce || ! finePointer || ! table ) {
			return;
		}
		var peek = doc.createElement( 'span' );
		peek.className = 'doruva-blocks-pindex__float';
		peek.setAttribute( 'aria-hidden', 'true' );
		root.appendChild( peek );
		var shownSrc = '';
		table.addEventListener( 'pointermove', function ( e ) {
			var row = e.target.closest ? e.target.closest( 'tbody tr' ) : null;
			var img = row ? row.querySelector( '.doruva-blocks-pindex__peek' ) : null;
			if ( ! img ) {
				root.classList.remove( 'is-peeking' );
				return;
			}
			var src = img.currentSrc || img.src;
			if ( src !== shownSrc ) {
				peek.innerHTML = '';
				var copy = doc.createElement( 'img' );
				copy.alt = '';
				copy.src = img.getAttribute( 'src' );
				if ( img.getAttribute( 'srcset' ) ) {
					copy.setAttribute( 'srcset', img.getAttribute( 'srcset' ) );
					copy.setAttribute( 'sizes', '22vw' );
				}
				peek.appendChild( copy );
				shownSrc = src;
			}
			var r = root.getBoundingClientRect();
			peek.style.transform = 'translate3d(' + ( e.clientX - r.left + 28 ) + 'px,' + ( e.clientY - r.top - 90 ) + 'px,0)';
			root.classList.add( 'is-peeking' );
		} );
		table.addEventListener( 'pointerleave', function () {
			root.classList.remove( 'is-peeking' );
		} );
	} );

	/* Drawing viewer: tabs ------------------------------------------------- */
	each( '[data-doruva-blocks-drawings]', function ( root ) {
		var list = root.querySelector( '.doruva-blocks-drawings__tabs' );
		if ( ! list ) {
			return;
		}
		var tabs = Array.prototype.slice.call( list.querySelectorAll( '[role="tab"]' ) );
		var panels = Array.prototype.slice.call( root.querySelectorAll( '.doruva-blocks-drawings__panel' ) );
		var select = function ( n, focus ) {
			tabs.forEach( function ( t, i ) {
				t.setAttribute( 'aria-selected', i === n ? 'true' : 'false' );
				t.tabIndex = i === n ? 0 : -1;
			} );
			panels.forEach( function ( p, i ) {
				p.hidden = i !== n;
				p.classList.toggle( 'is-on', i === n );
			} );
			if ( focus ) {
				tabs[ n ].focus();
			}
		};
		panels.forEach( function ( p, i ) {
			p.setAttribute( 'role', 'tabpanel' );
			p.setAttribute( 'aria-labelledby', tabs[ i ] ? tabs[ i ].id : '' );
			p.tabIndex = 0;
		} );
		list.hidden = false;
		root.classList.add( 'is-tabbed' );
		tabs.forEach( function ( t, i ) {
			t.addEventListener( 'click', function () {
				select( i, false );
			} );
			t.addEventListener( 'keydown', function ( e ) {
				var k = e.key;
				var n = k === 'ArrowRight' ? i + 1 : k === 'ArrowLeft' ? i - 1 : k === 'Home' ? 0 : k === 'End' ? tabs.length - 1 : null;
				if ( n === null ) {
					return;
				}
				e.preventDefault();
				select( ( n + tabs.length ) % tabs.length, true );
			} );
		} );
		select( 0, false );
	} );

	/* Still reel ---------------------------------------------------------- */
	if ( ! reduce ) {
		each( '[data-doruva-blocks-reel]', function ( root ) {
			var frames = root.querySelectorAll( '.doruva-blocks-reel__frame' );
			if ( frames.length < 2 ) {
				return;
			}
			var t = Math.max( 1200, parseFloat( root.getAttribute( 'data-doruva-blocks-reel' ) ) * 1000 || 2400 );
			var now = root.querySelector( '.doruva-blocks-reel__now' );
			var text = root.querySelector( '.doruva-blocks-reel__text' );
			var i = 0;
			var timer = 0;
			var paused = false;
			var show = function ( n ) {
				frames[ i ].classList.remove( 'is-on' );
				i = n;
				frames[ i ].classList.add( 'is-on' );
				if ( now ) {
					now.textContent = String( i + 1 ).padStart( 2, '0' );
				}
				if ( text ) {
					text.textContent = frames[ i ].getAttribute( 'data-caption' ) || '';
				}
				root.classList.remove( 'is-ticking' );
				void root.offsetWidth; // Restart the progress line.
				root.classList.add( 'is-ticking' );
			};
			var start = function () {
				if ( ! timer && ! paused ) {
					root.classList.add( 'is-ticking' );
					timer = window.setInterval( function () {
						show( ( i + 1 ) % frames.length );
					}, t );
				}
			};
			var stop = function () {
				window.clearInterval( timer );
				timer = 0;
				root.classList.remove( 'is-ticking' );
			};
			root.classList.add( 'is-playing' );
			var btn = doc.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'doruva-blocks-reel__toggle';
			var label = function () {
				var txt = paused ? ( i18n.play || 'Play' ) : ( i18n.pause || 'Pause' );
				btn.setAttribute( 'aria-label', txt );
				btn.setAttribute( 'aria-pressed', paused ? 'true' : 'false' );
				btn.innerHTML = paused ? '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>' : '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M7 5h4v14H7zM13 5h4v14h-4z" fill="currentColor"/></svg>';
			};
			btn.addEventListener( 'click', function () {
				paused = ! paused;
				held = paused;
				if ( paused ) {
					stop();
				} else {
					start();
				}
				label();
			} );
			var held = false;
			label();
			var stage = root.querySelector( '.doruva-blocks-reel__stage' );
			( stage || root ).appendChild( btn );
			root.addEventListener( 'pointerenter', function () {
				paused = true;
				stop();
			} );
			root.addEventListener( 'pointerleave', function () {
				paused = held;
				start();
			} );
			if ( 'IntersectionObserver' in window ) {
				new IntersectionObserver( function ( entries ) {
					if ( entries[ 0 ].isIntersecting ) {
						start();
					} else {
						stop();
					}
				} ).observe( root );
			} else {
				start();
			}
		} );
	}

	/* Lookbook rail: counter and previous / next buttons ------------------- */
	each( '.doruva-blocks-lookbook.is-rail', function ( root ) {
		var list = root.querySelector( '.doruva-blocks-lookbook__list' );
		var nav = root.querySelector( '.doruva-blocks-lookbook__nav' );
		var cur = root.querySelector( '.doruva-blocks-lookbook__current' );
		var looks = root.querySelectorAll( '.doruva-blocks-lookbook__look' );
		if ( ! list || ! nav || ! looks.length ) {
			return;
		}
		nav.hidden = false;
		var prev = nav.querySelector( '.is-prev' );
		var next = nav.querySelector( '.is-next' );
		var index = function () {
			var x = list.scrollLeft;
			var best = 0;
			var d = Infinity;
			Array.prototype.forEach.call( looks, function ( l, i ) {
				var dd = Math.abs( l.offsetLeft - list.offsetLeft - x - parseFloat( getComputedStyle( list ).paddingLeft || 0 ) );
				if ( dd < d ) {
					d = dd;
					best = i;
				}
			} );
			return best;
		};
		var sync = function () {
			var i = index();
			if ( cur ) {
				cur.textContent = ( i + 1 < 10 ? '0' : '' ) + ( i + 1 );
			}
			prev.disabled = list.scrollLeft < 4;
			next.disabled = list.scrollLeft + list.clientWidth >= list.scrollWidth - 4;
		};
		var go = function ( dir ) {
			var i = Math.max( 0, Math.min( looks.length - 1, index() + dir ) );
			var pad = parseFloat( getComputedStyle( list ).paddingLeft || 0 );
			list.scrollTo( { left: looks[ i ].offsetLeft - list.offsetLeft - pad, behavior: reduce ? 'auto' : 'smooth' } );
		};
		prev.addEventListener( 'click', function () {
			go( -1 );
		} );
		next.addEventListener( 'click', function () {
			go( 1 );
		} );
		var t;
		list.addEventListener( 'scroll', function () {
			window.clearTimeout( t );
			t = window.setTimeout( sync, 60 );
		}, { passive: true } );
		window.addEventListener( 'resize', sync );
		sync();
	} );

	/* Size guide: centimetres / inches ------------------------------------- */
	each( '.doruva-blocks-size', function ( root ) {
		var sw = root.querySelector( '.doruva-blocks-size__switch' );
		if ( ! sw ) {
			return;
		}
		sw.hidden = false;
		var st = root.querySelector( '.doruva-blocks-size__unit-static' );
		if ( st ) {
			st.hidden = true;
		}
		var nf0 = new Intl.NumberFormat( lang, { maximumFractionDigits: 0 } );
		var nf1 = new Intl.NumberFormat( lang, { minimumFractionDigits: 1, maximumFractionDigits: 1 } );
		var set = function ( unit ) {
			root.setAttribute( 'data-unit', unit );
			each( 'button', function ( b ) {
				b.setAttribute( 'aria-pressed', b.getAttribute( 'data-unit' ) === unit ? 'true' : 'false' );
			}, sw );
			each( '.doruva-blocks-size__v', function ( v ) {
				var cm = parseFloat( v.getAttribute( 'data-cm' ) );
				if ( isNaN( cm ) ) {
					return;
				}
				v.textContent = 'in' === unit ? nf1.format( cm / 2.54 ) : ( cm % 1 ? nf1.format( cm ) : nf0.format( cm ) );
			}, root );
			var label = sw.querySelector( '[data-unit="' + unit + '"]' );
			each( '.doruva-blocks-size__uname', function ( u ) {
				u.textContent = label ? label.textContent : unit;
			}, root );
		};
		each( 'button', function ( b ) {
			b.addEventListener( 'click', function () {
				set( b.getAttribute( 'data-unit' ) );
			} );
		}, sw );
	} );

	/* Stockists: city filter ------------------------------------------------ */
	each( '.doruva-blocks-stockists', function ( root ) {
		var bar = root.querySelector( '.doruva-blocks-stockists__filter' );
		if ( ! bar ) {
			return;
		}
		bar.hidden = false;
		var status = root.querySelector( '.doruva-blocks-stockists__status' );
		each( 'button', function ( b ) {
			b.addEventListener( 'click', function () {
				var city = b.getAttribute( 'data-city' );
				each( 'button', function ( o ) {
					o.setAttribute( 'aria-pressed', o === b ? 'true' : 'false' );
				}, bar );
				each( '.doruva-blocks-stockists__city', function ( g ) {
					g.hidden = !! city && g.getAttribute( 'data-city' ) !== city;
				}, root );
				if ( status ) {
					status.textContent = b.textContent.replace( /\s+/g, ' ' ).trim();
				}
			} );
		}, bar );
	} );

	/* Integrations: category filter --------------------------------------- */
	each( '.doruva-blocks-integrations', function ( root ) {
		var bar = root.querySelector( '.doruva-blocks-integrations__filter' );
		if ( ! bar ) {
			return;
		}
		bar.hidden = false;
		var status = root.querySelector( '.doruva-blocks-integrations__status' );
		each( 'button', function ( b ) {
			b.addEventListener( 'click', function () {
				var cat = b.getAttribute( 'data-cat' );
				each( 'button', function ( o ) {
					o.setAttribute( 'aria-pressed', o === b ? 'true' : 'false' );
				}, bar );
				each( '.doruva-blocks-integration', function ( item ) {
					item.hidden = !! cat && item.getAttribute( 'data-cat' ) !== cat;
				}, root );
				if ( status ) {
					status.textContent = b.textContent.replace( /\s+/g, ' ' ).trim();
				}
			} );
		}, bar );
	} );

	/* Request form: write the answers into the message ------------------- */
	each( '[data-doruva-blocks-request]', function ( form ) {
		form.addEventListener( 'submit', function ( e ) {
			var mail = 'mail' === form.getAttribute( 'data-doruva-blocks-request' );
			var hidden = form.querySelector( mail ? 'input[name="body"]' : 'input[name="text"]' );
			if ( ! hidden ) {
				return;
			}
			var lines = [ hidden.getAttribute( 'data-base' ) || '' ];
			each( '[data-field]', function ( f ) {
				var v = ( f.value || '' ).trim();
				if ( ! v ) {
					return;
				}
				var label = form.querySelector( 'label[for="' + f.id + '"]' );
				lines.push( ( label ? label.textContent.replace( /\*/g, '' ).trim() + ': ' : '' ) + v );
			}, form );
			hidden.value = lines.join( '\n' ).trim();
			if ( mail ) {
				e.preventDefault();
				window.location.href = form.getAttribute( 'action' ) + '?subject=' + encodeURIComponent( form.getAttribute( 'data-subject' ) || '' ) + '&body=' + encodeURIComponent( hidden.value );
			}
		} );
	} );

	/* Series viewer: full-screen frames, arrow keys, Esc, contact-sheet grid. */
	( function () {
		var roots = doc.querySelectorAll( '.doruva-blocks-series.has-viewer' );
		if ( ! roots.length || typeof HTMLDialogElement !== 'function' ) {
			return;
		}
		var S = window.doruvaBlocksView || {};
		var t = function ( k, d ) {
			return S[ k ] || d;
		};
		var dlg, img, cap, count, title, grid, gridBtn, frames = [], index = 0, opener = null, startX = null;

		function build() {
			dlg = doc.createElement( 'dialog' );
			dlg.className = 'doruva-blocks-viewer';
			dlg.setAttribute( 'aria-label', t( 'viewerLabel', 'Image viewer' ) );
			dlg.innerHTML =
				'<div class="doruva-blocks-viewer__bar">' +
					'<p class="doruva-blocks-viewer__title"></p>' +
					'<p class="doruva-blocks-viewer__count" aria-live="polite"></p>' +
					'<button type="button" class="doruva-blocks-viewer__btn is-grid" aria-pressed="false"></button>' +
					'<button type="button" class="doruva-blocks-viewer__btn is-close"></button>' +
				'</div>' +
				'<div class="doruva-blocks-viewer__stage">' +
					'<button type="button" class="doruva-blocks-viewer__nav is-prev"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M15 4l-8 8 8 8" fill="none" stroke="currentColor" stroke-width="1.4"/></svg></button>' +
					'<figure class="doruva-blocks-viewer__figure"><img class="doruva-blocks-viewer__img" alt="" decoding="async"><figcaption class="doruva-blocks-viewer__cap"></figcaption></figure>' +
					'<button type="button" class="doruva-blocks-viewer__nav is-next"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M9 4l8 8-8 8" fill="none" stroke="currentColor" stroke-width="1.4"/></svg></button>' +
				'</div>' +
				'<ol class="doruva-blocks-viewer__grid" role="list" hidden></ol>' +
				'<p class="doruva-blocks-viewer__keys"></p>';
			doc.body.appendChild( dlg );
			img = dlg.querySelector( '.doruva-blocks-viewer__img' );
			cap = dlg.querySelector( '.doruva-blocks-viewer__cap' );
			count = dlg.querySelector( '.doruva-blocks-viewer__count' );
			title = dlg.querySelector( '.doruva-blocks-viewer__title' );
			grid = dlg.querySelector( '.doruva-blocks-viewer__grid' );
			gridBtn = dlg.querySelector( '.is-grid' );
			gridBtn.textContent = t( 'viewerSheet', 'Contact sheet' );
			var close = dlg.querySelector( '.is-close' );
			close.textContent = t( 'viewerClose', 'Close' );
			dlg.querySelector( '.is-prev' ).setAttribute( 'aria-label', t( 'viewerPrev', 'Previous frame' ) );
			dlg.querySelector( '.is-next' ).setAttribute( 'aria-label', t( 'viewerNext', 'Next frame' ) );
			dlg.querySelector( '.doruva-blocks-viewer__keys' ).textContent = t( 'viewerKeys', '← → previous and next · G contact sheet · Esc close' );
			close.addEventListener( 'click', function () {
				dlg.close();
			} );
			dlg.querySelector( '.is-prev' ).addEventListener( 'click', function () {
				go( index - 1 );
			} );
			dlg.querySelector( '.is-next' ).addEventListener( 'click', function () {
				go( index + 1 );
			} );
			gridBtn.addEventListener( 'click', function () {
				sheet( grid.hidden );
			} );
			dlg.addEventListener( 'keydown', function ( e ) {
				if ( e.altKey || e.ctrlKey || e.metaKey ) {
					return;
				}
				var k = e.key;
				if ( 'ArrowRight' === k || 'ArrowLeft' === k ) {
					if ( ! grid.hidden ) {
						return;
					}
					e.preventDefault();
					go( index + ( 'ArrowRight' === k ? 1 : -1 ) );
				} else if ( 'Home' === k && grid.hidden ) {
					e.preventDefault();
					go( 0 );
				} else if ( 'End' === k && grid.hidden ) {
					e.preventDefault();
					go( frames.length - 1 );
				} else if ( 'g' === k || 'G' === k ) {
					e.preventDefault();
					sheet( grid.hidden );
				}
			} );
			dlg.addEventListener( 'click', function ( e ) {
				if ( e.target === dlg ) {
					dlg.close();
				}
			} );
			dlg.addEventListener( 'close', function () {
				doc.documentElement.classList.remove( 'doruva-blocks-viewing' );
				if ( opener && opener.focus ) {
					opener.focus();
				}
			} );
			var stage = dlg.querySelector( '.doruva-blocks-viewer__stage' );
			stage.addEventListener( 'pointerdown', function ( e ) {
				startX = e.clientX;
			} );
			stage.addEventListener( 'pointerup', function ( e ) {
				if ( null === startX ) {
					return;
				}
				var dx = e.clientX - startX;
				startX = null;
				if ( Math.abs( dx ) > 50 ) {
					go( index + ( dx < 0 ? 1 : -1 ) );
				}
			} );
		}

		function collect( root ) {
			frames = [];
			each( '.doruva-blocks-series__open', function ( a ) {
				var fig = a.closest( 'figure' );
				var im = a.querySelector( 'img' );
				var bits = [];
				each( '.doruva-blocks-series__title, .doruva-blocks-series__where, .doruva-blocks-series__cam', function ( s ) {
					bits.push( s.textContent.replace( /\s+/g, ' ' ).trim() );
				}, fig );
				frames.push( {
					href: a.getAttribute( 'href' ),
					srcset: a.getAttribute( 'data-srcset' ) || '',
					alt: im ? im.getAttribute( 'alt' ) || '' : '',
					thumb: im ? ( im.currentSrc || im.src ) : '',
					cap: bits,
					link: a
				} );
			}, root );
			title.textContent = root.getAttribute( 'data-label' ) || '';
			grid.innerHTML = '';
			frames.forEach( function ( f, i ) {
				var li = doc.createElement( 'li' );
				var b = doc.createElement( 'button' );
				b.type = 'button';
				b.className = 'doruva-blocks-viewer__thumb';
				var n = doc.createElement( 'span' );
				n.className = 'doruva-blocks-viewer__n';
				n.textContent = ( i < 9 ? '0' : '' ) + ( i + 1 );
				var ti = doc.createElement( 'img' );
				ti.src = f.thumb;
				ti.alt = f.alt;
				ti.loading = 'lazy';
				b.appendChild( ti );
				b.appendChild( n );
				b.addEventListener( 'click', function () {
					sheet( false );
					go( i );
				} );
				li.appendChild( b );
				grid.appendChild( li );
			} );
		}

		function pad( n ) {
			return ( n < 10 ? '0' : '' ) + n;
		}

		function go( i ) {
			if ( ! frames.length ) {
				return;
			}
			index = ( i + frames.length ) % frames.length;
			var f = frames[ index ];
			img.removeAttribute( 'srcset' );
			if ( f.srcset ) {
				img.setAttribute( 'srcset', f.srcset );
				img.setAttribute( 'sizes', '100vw' );
			}
			img.src = f.href;
			img.alt = f.alt;
			cap.innerHTML = '';
			f.cap.forEach( function ( line, k ) {
				var s = doc.createElement( 'span' );
				s.className = 'doruva-blocks-viewer__line is-' + k;
				s.textContent = line;
				cap.appendChild( s );
			} );
			count.textContent = ( t( 'viewerFrame', 'Frame %1$s of %2$s' ) ).replace( '%1$s', pad( index + 1 ) ).replace( '%2$s', pad( frames.length ) );
			[ index + 1, index - 1 ].forEach( function ( j ) {
				var nf = frames[ ( j + frames.length ) % frames.length ];
				if ( nf ) {
					var pre = new Image();
					if ( nf.srcset ) {
						pre.sizes = '100vw';
						pre.srcset = nf.srcset;
					}
					pre.src = nf.href;
				}
			} );
			each( '.doruva-blocks-viewer__thumb', function ( b, k ) {
				if ( k === index ) {
					b.setAttribute( 'aria-current', 'true' );
				} else {
					b.removeAttribute( 'aria-current' );
				}
			}, grid );
		}

		function sheet( on ) {
			grid.hidden = ! on;
			dlg.classList.toggle( 'is-sheet', on );
			gridBtn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			if ( on ) {
				var cur = grid.querySelectorAll( 'button' )[ index ];
				if ( cur ) {
					cur.focus();
				}
			}
		}

		function open( root, i, from ) {
			if ( ! dlg ) {
				build();
			}
			collect( root );
			sheet( false );
			go( i );
			opener = from || ( frames[ index ] && frames[ index ].link );
			doc.documentElement.classList.add( 'doruva-blocks-viewing' );
			dlg.showModal();
			dlg.querySelector( '.is-next' ).focus();
		}

		Array.prototype.forEach.call( roots, function ( root ) {
			var play = root.querySelector( '.doruva-blocks-series__play' );
			if ( play ) {
				play.hidden = false;
				play.addEventListener( 'click', function () {
					open( root, 0, play );
				} );
			}
			each( '.doruva-blocks-series__open', function ( a ) {
				a.addEventListener( 'click', function ( e ) {
					if ( e.ctrlKey || e.metaKey || e.shiftKey || 1 === e.button ) {
						return;
					}
					e.preventDefault();
					open( root, parseInt( a.getAttribute( 'data-index' ), 10 ) || 0 );
				} );
			}, root );
		} );
	}() );

	/* Creator blocks (1.12): reels rail, feed lightbox, discount codes, media kit bars. */
	( function () {
		var t = window.doruvaBlocksView || {};
		var hover = window.matchMedia && window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
		var fmt = function ( s, v ) {
			return String( s || '%s' ).replace( '%s', v );
		};

		/* Reels: a muted clip plays on hover (not with reduced motion) or with its button. */
		var current = null;
		function setState( card, on ) {
			var btn = card.querySelector( '.doruva-blocks-reels__toggle' );
			var title = btn ? btn.getAttribute( 'data-title' ) : '';
			card.classList.toggle( 'is-playing', on );
			if ( btn ) {
				btn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
				var st = btn.querySelector( '.doruva-blocks-reels__state' );
				if ( st ) {
					st.textContent = fmt( on ? t.reelPause : t.reelPlay, title );
				}
			}
		}
		function stop( card ) {
			var v = card.querySelector( 'video' );
			if ( v && ! v.paused ) {
				v.pause();
			}
			setState( card, false );
			if ( current === card ) {
				current = null;
			}
		}
		function start( card ) {
			var v = card.querySelector( 'video' );
			if ( ! v ) {
				return;
			}
			if ( current && current !== card ) {
				stop( current );
			}
			current = card;
			setState( card, true );
			var p = v.play();
			if ( p && p.catch ) {
				p.catch( function () {
					setState( card, false );
				} );
			}
		}
		var seen = 'IntersectionObserver' in window ? new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( e ) {
				if ( ! e.isIntersecting && e.target.classList.contains( 'is-playing' ) ) {
					stop( e.target );
				}
			} );
		} ) : null;
		each( '[data-doruva-blocks-reels] .doruva-blocks-reels__card', function ( card ) {
			var v = card.querySelector( 'video' );
			var btn = card.querySelector( '.doruva-blocks-reels__toggle' );
			if ( ! v || ! btn ) {
				return;
			}
			btn.hidden = false;
			card.classList.add( 'has-toggle' );
			var toggle = function () {
				if ( card.classList.contains( 'is-playing' ) ) {
					stop( card );
				} else {
					start( card );
				}
			};
			btn.addEventListener( 'click', toggle );
			var open = card.querySelector( '.doruva-blocks-reels__open' );
			if ( open ) {
				open.tabIndex = -1;
				open.setAttribute( 'aria-hidden', 'true' );
				open.addEventListener( 'click', function ( e ) {
					if ( e.ctrlKey || e.metaKey || e.shiftKey || 1 === e.button ) {
						return;
					}
					e.preventDefault();
					toggle();
				} );
			}
			if ( hover && ! reduce ) {
				var media = card.querySelector( '.doruva-blocks-reels__media' );
				media.addEventListener( 'mouseenter', function () {
					start( card );
				} );
				media.addEventListener( 'mouseleave', function () {
					stop( card );
				} );
			}
			if ( seen ) {
				seen.observe( card );
			}
		} );
		doc.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && current ) {
				stop( current );
			}
		} );

		/* Feed grid: a lightbox on a native dialog. */
		var roots = doc.querySelectorAll( '[data-doruva-blocks-feed]' );
		if ( roots.length && 'function' === typeof window.HTMLDialogElement ) {
			var dlg, img, cap, count, tiles = [], index = 0, opener = null;
			var build = function () {
				dlg = doc.createElement( 'dialog' );
				dlg.className = 'doruva-blocks-lightbox';
				dlg.setAttribute( 'aria-label', t.viewerLabel || 'Image viewer' );
				dlg.innerHTML = '<figure class="doruva-blocks-lightbox__fig"><img alt=""><figcaption></figcaption></figure>' +
					'<p class="doruva-blocks-lightbox__count" aria-live="polite"></p>' +
					'<button type="button" class="doruva-blocks-lightbox__btn is-prev"><span aria-hidden="true">←</span><span class="doruva-blocks-sr"></span></button>' +
					'<button type="button" class="doruva-blocks-lightbox__btn is-next"><span aria-hidden="true">→</span><span class="doruva-blocks-sr"></span></button>' +
					'<button type="button" class="doruva-blocks-lightbox__btn is-close"><span aria-hidden="true">×</span><span class="doruva-blocks-sr"></span></button>';
				dlg.querySelector( '.is-prev .doruva-blocks-sr' ).textContent = t.prev || 'Previous';
				dlg.querySelector( '.is-next .doruva-blocks-sr' ).textContent = t.next || 'Next';
				dlg.querySelector( '.is-close .doruva-blocks-sr' ).textContent = t.viewerClose || 'Close';
				img = dlg.querySelector( 'img' );
				cap = dlg.querySelector( 'figcaption' );
				count = dlg.querySelector( '.doruva-blocks-lightbox__count' );
				dlg.querySelector( '.is-prev' ).addEventListener( 'click', function () {
					go( index - 1 );
				} );
				dlg.querySelector( '.is-next' ).addEventListener( 'click', function () {
					go( index + 1 );
				} );
				dlg.querySelector( '.is-close' ).addEventListener( 'click', function () {
					dlg.close();
				} );
				dlg.addEventListener( 'click', function ( e ) {
					if ( e.target === dlg ) {
						dlg.close();
					}
				} );
				dlg.addEventListener( 'keydown', function ( e ) {
					if ( 'ArrowRight' === e.key ) {
						e.preventDefault();
						go( index + 1 );
					} else if ( 'ArrowLeft' === e.key ) {
						e.preventDefault();
						go( index - 1 );
					}
				} );
				dlg.addEventListener( 'close', function () {
					doc.documentElement.classList.remove( 'doruva-blocks-viewing' );
					if ( opener ) {
						opener.focus();
					}
				} );
				doc.body.appendChild( dlg );
			};
			var go = function ( i ) {
				index = ( i + tiles.length ) % tiles.length;
				var a = tiles[ index ];
				var pic = a.querySelector( 'img' );
				img.src = a.getAttribute( 'data-full' );
				img.alt = pic ? pic.getAttribute( 'alt' ) || '' : '';
				cap.textContent = a.getAttribute( 'data-caption' ) || '';
				cap.hidden = ! cap.textContent;
				count.textContent = String( t.viewerFrame || '%1$s / %2$s' ).replace( '%1$s', index + 1 ).replace( '%2$s', tiles.length );
				opener = a;
			};
			Array.prototype.forEach.call( roots, function ( root ) {
				var list = Array.prototype.slice.call( root.querySelectorAll( '.doruva-blocks-feed__tile[data-full]' ) );
				list.forEach( function ( a, i ) {
					if ( a.getAttribute( 'href' ) !== a.getAttribute( 'data-full' ) ) {
						return;
					}
					a.addEventListener( 'click', function ( e ) {
						if ( e.ctrlKey || e.metaKey || e.shiftKey || 1 === e.button ) {
							return;
						}
						e.preventDefault();
						if ( ! dlg ) {
							build();
						}
						tiles = list.filter( function ( x ) {
							return x.getAttribute( 'href' ) === x.getAttribute( 'data-full' );
						} );
						go( tiles.indexOf( a ) );
						doc.documentElement.classList.add( 'doruva-blocks-viewing' );
						dlg.showModal();
						dlg.querySelector( '.is-next' ).focus();
					} );
				} );
			} );
		}

		/* Discount codes: copy with the Clipboard API, a selection fallback, and a status line. */
		each( '[data-doruva-blocks-codes] .doruva-blocks-codes__copy', function ( btn ) {
			var box = btn.closest( '.doruva-blocks-codes__code' );
			var status = box.querySelector( '.doruva-blocks-codes__status' );
			var label = btn.querySelector( '.doruva-blocks-codes__btn' );
			var text = label.textContent;
			var timer;
			btn.hidden = false;
			var done = function ( ok ) {
				var msg = ok ? btn.getAttribute( 'data-copied' ) : ( t.copyFail || '' );
				status.textContent = msg;
				box.classList.toggle( 'is-copied', ok );
				if ( ok ) {
					label.textContent = msg;
				} else {
					var r = doc.createRange();
					r.selectNodeContents( box.querySelector( 'code' ) );
					var sel = window.getSelection();
					sel.removeAllRanges();
					sel.addRange( r );
				}
				clearTimeout( timer );
				timer = setTimeout( function () {
					label.textContent = text;
					box.classList.remove( 'is-copied' );
					status.textContent = '';
				}, 2400 );
			};
			var legacy = function () {
				var ok = false;
				try {
					var r = doc.createRange();
					r.selectNodeContents( box.querySelector( 'code' ) );
					var sel = window.getSelection();
					sel.removeAllRanges();
					sel.addRange( r );
					ok = doc.execCommand( 'copy' );
					sel.removeAllRanges();
				} catch ( e ) {
					ok = false;
				}
				done( ok );
			};
			btn.addEventListener( 'click', function () {
				var code = btn.getAttribute( 'data-code' );
				if ( navigator.clipboard && window.isSecureContext ) {
					navigator.clipboard.writeText( code ).then( function () {
						done( true );
					}, legacy );
				} else {
					legacy();
				}
			} );
		} );

		/* Media kit: bars grow once when they scroll into view; the numbers are always text. */
		if ( ! reduce && 'IntersectionObserver' in window ) {
			each( '[data-doruva-blocks-kit] .doruva-blocks-kit__chart', function ( chart ) {
				var r = chart.getBoundingClientRect();
				if ( r.top < window.innerHeight && r.bottom > 0 ) {
					return;
				}
				chart.classList.add( 'is-pre' );
				beforeView( chart, function () {
					window.requestAnimationFrame( function () {
						chart.classList.remove( 'is-pre' );
					} );
				} );
			} );
		}
	}() );
}() );
