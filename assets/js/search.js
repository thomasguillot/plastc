/**
 * The search dialog behind the Icon style of the Search block.
 */

const { search, products, types, text } = JSON.parse(
	document.getElementById( 'wp-script-module-data-plastc-search' ).textContent
);

const PER_TYPE = 4;
const PAUSE = 200;
const SLOW = 300;
const TIMEOUT = 10000;

const isMac = /mac|iphone|ipad/i.test( window.navigator.platform );

const create = ( tag, attributes = {}, ...children ) => {
	const element = document.createElement( tag );
	for ( const [ name, value ] of Object.entries( attributes ) ) {
		element.setAttribute( name, value );
	}
	element.append( ...children );
	return element;
};

// Titles arrive with entities and can hold tags. A parsed document runs no scripts and loads no images.
const toText = ( html ) =>
	new window.DOMParser()
		.parseFromString( html, 'text/html' )
		.body.textContent.trim();

const load = async ( address, parameters, signal ) => {
	const url = new URL( address );
	for ( const [ name, value ] of Object.entries( parameters ) ) {
		url.searchParams.set( name, value );
	}
	const response = await window.fetch( url, { signal } );
	if ( ! response.ok ) {
		throw new Error( response.statusText );
	}
	return response.json();
};

/**
 * Writes an amount the way the shop does.
 *
 * @param {string} amount Digits, in the smallest unit of the currency.
 * @param {Object} prices Currency settings from the Store API.
 * @return {string} The price.
 */
const toPrice = ( amount, prices ) => {
	const decimals = prices.currency_minor_unit;
	const digits = String( amount ).padStart( decimals + 1, '0' );
	const end = digits.length - decimals;
	const whole = digits
		.slice( 0, end )
		.replace(
			/\B(?=(\d{3})+$)/g,
			() => prices.currency_thousand_separator
		);
	const cents = decimals
		? prices.currency_decimal_separator + digits.slice( end )
		: '';
	return prices.currency_prefix + whole + cents + prices.currency_suffix;
};

const priceOf = ( { prices, price_html: html } ) => {
	if ( ! html ) {
		return '';
	}
	const range = prices.price_range;
	return range
		? [ range.min_amount, range.max_amount ]
				.map( ( amount ) => toPrice( amount, prices ) )
				.join( ' – ' )
		: toPrice( prices.price, prices );
};

const findPosts = async ( subtypes, query, signal ) => {
	const found = await load(
		search,
		{
			search: query,
			type: 'post',
			subtype: subtypes.join(),
			per_page: subtypes.length * PER_TYPE,
			_fields: 'id,title,url,subtype',
		},
		signal
	);
	return found.map( ( { id, title, url, subtype } ) => ( {
		id,
		title,
		url,
		type: subtype,
	} ) );
};

// WordPress also finds products that the shop hides from its search. The shop leaves those out, and knows the prices.
const findProducts = async ( query, signal ) => {
	const ids = ( await findPosts( [ 'product' ], query, signal ) ).map(
		( { id } ) => id
	);
	if ( ! ids.length ) {
		return [];
	}
	const found = await load(
		products,
		{
			include: ids.join(),
			orderby: 'include',
			catalog_visibility: 'search',
			_fields: 'name,permalink,prices,price_html,is_password_protected',
		},
		signal
	);
	return found
		.filter( ( product ) => ! product.is_password_protected )
		.map( ( product ) => ( {
			title: product.name,
			url: product.permalink,
			type: 'product',
			detail: priceOf( product ),
		} ) );
};

/**
 * Looks for a few results of each type.
 *
 * Products, pages and posts are asked for one by one, so that many posts do not
 * push the one page out. Types of plugins share a request.
 *
 * @param {string[]}    wanted Post types.
 * @param {string}      query  What to look for.
 * @param {AbortSignal} signal Stops the requests.
 * @return {Promise<Object[]>} Results.
 */
const find = async ( wanted, query, signal ) => {
	const alone = [ 'page', 'post' ].filter( ( type ) =>
		wanted.includes( type )
	);
	const others = wanted.filter(
		( type ) =>
			! alone.includes( type ) && ! ( products && type === 'product' )
	);
	const requests = [ ...alone.map( ( type ) => [ type ] ), others ]
		.filter( ( list ) => list.length )
		.map( ( list ) => findPosts( list, query, signal ) );
	if ( products && wanted.includes( 'product' ) ) {
		requests.push( findProducts( query, signal ) );
	}

	const answers = await Promise.allSettled( requests );
	const found = answers.flatMap( ( { value } ) => value ?? [] );
	const failed = answers.find( ( { status } ) => status === 'rejected' );
	if ( failed && ! found.length ) {
		throw failed.reason;
	}
	return found;
};

const setUp = ( dialog ) => {
	const form = dialog.querySelector( 'form' );
	const field = dialog.querySelector( '[role="combobox"]' );
	const body = dialog.querySelector( '.plastc-search-body' );
	const scroller = dialog.querySelector( '.plastc-search-scroller' );
	const message = dialog.querySelector( '.plastc-search-message' );
	const list = dialog.querySelector( '[role="listbox"]' );
	const status = dialog.querySelector( '[role="status"]' );
	const wanted = dialog.dataset.types.split( ' ' ).filter( Boolean );
	const all = create( 'a', {
		role: 'option',
		class: 'plastc-search-option',
		id: `${ list.id }-all`,
		tabindex: '-1',
		'aria-selected': 'false',
	} );
	const known = new Map();
	let options = [];
	let active = -1;
	let current = null;
	let opener = null;
	let failed = false;
	let pause, slow, timeout, announcement;

	const choose = ( index ) => {
		options[ active ]?.setAttribute( 'aria-selected', 'false' );
		active = index;
		const option = options[ active ];
		if ( ! option ) {
			field.removeAttribute( 'aria-activedescendant' );
			return;
		}
		option.setAttribute( 'aria-selected', 'true' );
		field.setAttribute( 'aria-activedescendant', option.id );
		option.scrollIntoView( { block: 'nearest' } );
	};

	const stop = () => {
		current?.abort();
		current = null;
		for ( const timer of [ pause, slow, timeout, announcement ] ) {
			clearTimeout( timer );
		}
		delete dialog.dataset.looking;
	};

	const say = ( words ) => {
		message.hidden = ! words;
		message.textContent = words;
	};

	const announce = ( words ) => {
		announcement = setTimeout( () => {
			status.textContent = words;
		}, 500 );
	};

	const createOption = ( { title, url, detail }, id ) => {
		const option = create(
			'a',
			{
				role: 'option',
				class: 'plastc-search-option',
				id,
				tabindex: '-1',
				'aria-selected': 'false',
				href: url,
			},
			create( 'span', {}, toText( title ) || text.untitled )
		);
		if ( detail ) {
			option.append( ' ', create( 'span', {}, toText( detail ) ) );
		}
		return option;
	};

	const show = ( results ) => {
		const groups = [];
		for ( const [ type, name ] of Object.entries( types ) ) {
			const items = results
				.filter(
					( result ) =>
						result.type === type && /^https?:/.test( result.url )
				)
				.slice( 0, PER_TYPE );
			if ( ! items.length ) {
				continue;
			}
			const id = `${ list.id }-${ type }`;
			groups.push(
				create(
					'div',
					{ role: 'group', 'aria-labelledby': id },
					create(
						'span',
						{
							class: 'plastc-search-heading',
							id,
							role: 'presentation',
						},
						name
					),
					...items.map( ( item, index ) =>
						createOption( item, `${ id }-${ index }` )
					)
				)
			);
		}
		choose( -1 );
		list.replaceChildren( ...groups, all );
		options = [ ...list.querySelectorAll( '[role="option"]' ) ];
		scroller.scrollTop = 0;
		return options.length - 1;
	};

	const answer = ( results ) => {
		const count = show( results );
		failed = false;
		say( count ? '' : text.none );
		announce( count ? text.count.replace( '%d', () => count ) : text.none );
	};

	const look = async ( query ) => {
		const controller = new AbortController();
		current = controller;
		slow = setTimeout( () => {
			dialog.dataset.looking = '';
		}, SLOW );
		timeout = setTimeout( () => controller.abort(), TIMEOUT );
		let results = null;
		try {
			results = await find( wanted, query, controller.signal );
		} catch {}
		if ( current !== controller ) {
			return;
		}
		stop();
		if ( results ) {
			known.set( query, results );
			answer( results );
			return;
		}
		show( [] );
		failed = true;
		say( text.failed );
		announce( text.failed );
	};

	const update = () => {
		const query = field.value.trim();
		stop();
		status.textContent = '';
		choose( -1 );
		field.setAttribute( 'aria-expanded', String( !! query ) );
		if ( ! query ) {
			say( '' );
			list.replaceChildren();
			options = [];
			return;
		}

		const address = new URL( form.action );
		address.search = new URLSearchParams( new FormData( form ) );
		all.href = address;
		all.textContent = text.all.replace( '%s', () => query );

		// One letter or digit finds nearly everything. One character of Chinese is a word.
		if ( ! wanted.length || /^[\p{Script=Latin}\p{N}]$/u.test( query ) ) {
			show( [] );
			say( '' );
		} else if ( known.has( query ) ) {
			answer( known.get( query ) );
		} else {
			if ( ! all.isConnected ) {
				show( [] );
			}
			pause = setTimeout( look, PAUSE, query );
		}
	};

	const fit = () => {
		dialog.style.setProperty(
			'--plastc-search-height',
			`${ window.visualViewport.height }px`
		);
	};

	const open = ( button ) => {
		opener = button;
		dialog.toggleAttribute(
			'data-scrollbar',
			window.innerWidth > document.documentElement.clientWidth
		);
		fit();
		window.visualViewport.addEventListener( 'resize', fit );
		dialog.showModal();
		field.focus();
		field.select();
		if ( field.value ) {
			update();
		}
	};

	new window.ResizeObserver( () => {
		body.style.height = `${ scroller.offsetHeight }px`;
	} ).observe( scroller );

	field.addEventListener( 'input', ( event ) => {
		if ( ! event.isComposing ) {
			update();
		}
	} );
	field.addEventListener( 'compositionend', update );

	dialog.addEventListener( 'keydown', ( event ) => {
		// Safari ends a composition before the key that ended it, and only the code tells.
		if ( event.isComposing || event.keyCode === 229 ) {
			return;
		}
		if ( event.key === 'Escape' ) {
			event.preventDefault();
			dialog.close();
			return;
		}
		if ( event.target !== field || event.altKey ) {
			return;
		}
		if ( event.key === 'ArrowDown' || event.key === 'ArrowUp' ) {
			event.preventDefault();
			const stops = options.length + 1;
			const step = event.key === 'ArrowDown' ? 1 : -1;
			list.dataset.keys = '';
			choose( ( ( active + 1 + step + stops ) % stops ) - 1 );
		} else if ( event.key === 'Enter' && options[ active ] ) {
			event.preventDefault();
			const { ctrlKey, metaKey, shiftKey } = event;
			options[ active ].dispatchEvent(
				new window.MouseEvent( 'click', {
					bubbles: true,
					cancelable: true,
					ctrlKey,
					metaKey,
					shiftKey,
				} )
			);
		}
	} );

	// One row is lit at a time, by the keys or by the pointer. Only the keys choose what Enter opens.
	list.addEventListener( 'pointermove', () => {
		delete list.dataset.keys;
		choose( -1 );
	} );

	// A press on the list would take the focus, and the keyboard of a phone, away from the field.
	list.addEventListener( 'mousedown', ( event ) => event.preventDefault() );

	form.addEventListener( 'submit', ( event ) => {
		if ( ! field.value.trim() ) {
			event.preventDefault();
		}
	} );

	let isPressedOutside = false;
	dialog.addEventListener( 'pointerdown', ( event ) => {
		isPressedOutside = event.target === dialog;
	} );
	dialog.addEventListener( 'click', ( event ) => {
		if ( event.target === dialog && isPressedOutside ) {
			dialog.close();
		}
	} );
	dialog
		.querySelector( '.plastc-search-close' )
		.addEventListener( 'click', () => dialog.close() );

	dialog.addEventListener( 'close', () => {
		stop();
		window.visualViewport.removeEventListener( 'resize', fit );
		// Safari does not focus a button on a click, so it has nothing to give the focus back to.
		const { activeElement, body: page } = dialog.ownerDocument;
		if ( activeElement === page || dialog.contains( activeElement ) ) {
			opener.focus( { preventScroll: true } );
		}
	} );

	window.addEventListener( 'online', () => {
		if ( dialog.open && failed ) {
			update();
		}
	} );
	window.addEventListener( 'pagehide', () => dialog.close() );

	return open;
};

const buttons = [ ...document.querySelectorAll( '[data-plastc-search]' ) ];
const openers = new Map();

for ( const button of buttons ) {
	const id = button.dataset.plastcSearch;
	const dialog = document.getElementById( id );
	if ( ! dialog ) {
		continue;
	}
	if ( ! openers.has( id ) ) {
		openers.set( id, setUp( dialog ) );
	}
	button.setAttribute( 'aria-haspopup', 'dialog' );
	button.setAttribute( 'aria-keyshortcuts', isMac ? 'Meta+K' : 'Control+K' );
	button.title = text.shortcut
		.replace( '%1$s', () => button.getAttribute( 'aria-label' ) )
		.replace( '%2$s', () => ( isMac ? '⌘K' : `${ text.ctrl }+K` ) );
	button.addEventListener( 'click', ( event ) => {
		event.preventDefault();
		openers.get( id )( button );
	} );
}

// A browser that fills in a form sends key events without a key.
document.addEventListener( 'keydown', ( event ) => {
	const isShortcut =
		event.key?.toLowerCase() === 'k' &&
		( isMac ? event.metaKey && ! event.ctrlKey : event.ctrlKey ) &&
		! event.altKey &&
		! event.shiftKey;
	if ( ! isShortcut || event.defaultPrevented ) {
		return;
	}

	const own = document.querySelector( '.plastc-search[open]' );
	if ( own ) {
		event.preventDefault();
		own.close();
		return;
	}

	const target = event.composedPath()[ 0 ];
	const isTyping =
		target.isContentEditable || target.matches( 'input, textarea, select' );
	const isTaken = [
		...document.querySelectorAll( 'dialog[open], [aria-modal="true"]' ),
	].some( ( element ) => element.checkVisibility() );
	const button = buttons.find(
		( element ) =>
			openers.has( element.dataset.plastcSearch ) &&
			element.checkVisibility()
	);
	if ( isTyping || isTaken || ! button ) {
		return;
	}
	event.preventDefault();
	button.click();
} );
