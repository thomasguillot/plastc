/**
 * The search dialog behind the Icon style of the Search block.
 */

const { search, products, types, text } = JSON.parse(
	document.getElementById( 'wp-script-module-data-plastc-search' ).textContent
);

const PER_TYPE = 4;
const PER_REQUEST = 20;
// Longer than the gap between two keys, so that a word sends one request and not one per letter.
const PAUSE = 350;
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

// One letter finds nearly everything. One character of Chinese, Japanese or Korean can be a word.
const isShort = ( words ) =>
	[ ...words ].length < 2 &&
	! /[\p{Script=Han}\p{Script=Hangul}\p{Script=Hiragana}\p{Script=Katakana}]/u.test(
		words
	);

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

// The shop formats its prices, with what a tax setting or a plugin adds to them. Only the old price of a sale is left out.
const toPrice = ( html ) => {
	const price = new window.DOMParser().parseFromString( html, 'text/html' );
	price
		.querySelectorAll( 'del, .screen-reader-text' )
		.forEach( ( element ) => element.remove() );
	return price.body.textContent.replace( /\s+/g, ' ' ).trim();
};

const findPosts = async ( subtypes, query, signal ) => {
	const found = await load(
		search,
		{
			search: query,
			type: 'post',
			subtype: subtypes.join(),
			per_page: PER_REQUEST,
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

const findProducts = async ( parameters, signal ) => {
	const found = await load(
		products,
		{
			...parameters,
			per_page: PER_TYPE,
			catalog_visibility: 'search',
			_fields: 'id,name,permalink,price_html,is_password_protected',
		},
		signal
	);
	return found
		.filter( ( product ) => ! product.is_password_protected )
		.map( ( product ) => ( {
			id: product.id,
			title: product.name,
			url: product.permalink,
			type: 'product',
			detail: toPrice( product.price_html ),
		} ) );
};

/**
 * Looks for a few results of each type.
 *
 * One request covers everything. The shop is asked as well: it knows the prices
 * and which products are hidden, but looks at names and SKUs only. Others follow
 * for what the first two leave open.
 *
 * @param {string[]}      wanted   Post types.
 * @param {string}        query    What to look for.
 * @param {AbortSignal}   signal   Stops the requests.
 * @param {() => boolean} isWanted Tells whether somebody still waits for this.
 * @return {Promise<{results: Object[], isWhole: boolean}>} Results, and whether every request was answered.
 */
const find = async ( wanted, query, signal, isWanted ) => {
	let error = null;
	const attempt = ( request ) =>
		request.catch( ( reason ) => {
			error = reason;
			return [];
		} );
	const hasShop = products && wanted.includes( 'product' );
	const [ posts, goods ] = await Promise.all( [
		attempt( findPosts( wanted, query, signal ) ),
		hasShop ? attempt( findProducts( { search: query }, signal ) ) : [],
	] );

	let isLeft = false;
	const follow = ( request ) => {
		isLeft ||= ! isWanted();
		return isLeft ? [] : attempt( request() );
	};

	// Many posts can push the one page out of the first request.
	const missing = wanted.filter(
		( type ) =>
			! [ ...posts, ...goods ].some( ( found ) => found.type === type )
	);
	if ( posts.length === PER_REQUEST && missing.length ) {
		posts.push(
			...( await follow( () => findPosts( missing, query, signal ) ) )
		);
	}

	// The shop has the last word on products that WordPress found by their description.
	const ids = posts
		.filter(
			( { id, type } ) =>
				type === 'product' && ! goods.some( ( good ) => good.id === id )
		)
		.map( ( { id } ) => id );
	if ( hasShop && ids.length && goods.length < PER_TYPE ) {
		goods.push(
			...( await follow( () =>
				findProducts(
					{ include: ids.join(), orderby: 'include' },
					signal
				)
			) )
		);
	}

	const results = [ ...goods, ...posts ].filter(
		( result ) =>
			! hasShop || result.type !== 'product' || 'detail' in result
	);
	if ( error && ! results.length ) {
		throw error;
	}
	return { results, isWhole: ! error && ! isLeft };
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
	let awaited = '';
	let controller = null;
	let opener = null;
	let failed = false;
	let pause, slow, announcement;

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
		awaited = '';
		for ( const timer of [ pause, slow, announcement ] ) {
			clearTimeout( timer );
		}
	};

	const settle = () => {
		stop();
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

	const show = ( results, isAnswer = false ) => {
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
		const isEmpty = isAnswer && ! groups.length;
		list.replaceChildren( ...groups, ...( isEmpty ? [] : [ all ] ) );
		options = [ ...list.querySelectorAll( '[role="option"]' ) ];
		field.setAttribute( 'aria-expanded', String( ! isEmpty ) );
		scroller.scrollTop = 0;
		return isEmpty ? 0 : options.length - 1;
	};

	const answer = ( results ) => {
		settle();
		const count = show( results, true );
		failed = false;
		say( count ? '' : text.none );
		announce( count ? text.count.replace( '%d', () => count ) : text.none );
	};

	// WordPress finishes a search even when the browser cancels it. So the next one waits until the last one is done.
	const look = async () => {
		if ( controller ) {
			return;
		}
		const query = awaited;
		const own = new AbortController();
		controller = own;
		const timeout = setTimeout( () => own.abort(), TIMEOUT );
		let found = null;
		try {
			found = await find(
				wanted,
				query,
				own.signal,
				() => query === awaited
			);
		} catch {}
		clearTimeout( timeout );
		if ( controller !== own ) {
			return;
		}
		controller = null;
		if ( found?.isWhole ) {
			known.set( query, found.results );
		}
		if ( query !== awaited ) {
			if ( awaited ) {
				look();
			}
			return;
		}
		if ( found ) {
			answer( found.results );
			return;
		}
		settle();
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
		if ( ! query ) {
			settle();
			field.setAttribute( 'aria-expanded', 'false' );
			say( '' );
			list.replaceChildren();
			options = [];
			return;
		}

		const address = new URL( form.action );
		address.search = new URLSearchParams( new FormData( form ) );
		all.href = address;
		all.textContent = text.all.replace( '%s', () => query );

		if ( ! wanted.length || isShort( query ) ) {
			settle();
			show( [] );
			say( '' );
		} else if ( known.has( query ) ) {
			answer( known.get( query ) );
		} else {
			if ( ! all.isConnected && message.hidden ) {
				show( [] );
			}
			pause = setTimeout( () => {
				awaited = query;
				slow = setTimeout( () => {
					dialog.dataset.looking = '';
				}, SLOW );
				look();
			}, PAUSE );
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
		settle();
		controller?.abort();
		controller = null;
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
		target.isContentEditable ||
		target.matches?.( 'input, textarea, select' );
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
