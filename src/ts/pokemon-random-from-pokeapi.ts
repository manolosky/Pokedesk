type PokeApiListItem = {
	name: string;
	url: string;
};

type PokeApiListResponse = {
	count?: number;
	results?: PokeApiListItem[];
};

type CreatePokemonResponse = {
	status: string;
	message: string;
	pokemon_name: string;
	pokemon_url: string;
};

const RANDOM_POKEAPI_BUTTON_SELECTOR = '[data-role="pokemon-random-pokeapi-create-button"]';
const RANDOM_POKEAPI_MESSAGE_SELECTOR = '[data-role="pokemon-random-pokeapi-message"]';
const POKEAPI_POKEMON_LIST_ENDPOINT = 'https://pokeapi.co/api/v2/pokemon/';
const CREATE_POKEMON_ENDPOINT = '/?rest_route=/pokedex/v1/pokemon/create-from-pokeapi-random';

const escapeHtml = (value: string): string =>
	value
		.replace( /&/g, '&amp;' )
		.replace( /</g, '&lt;' )
		.replace( />/g, '&gt;' )
		.replace( /"/g, '&quot;' )
		.replace( /'/g, '&#39;' );

const isPokeApiListItem = (item: unknown): item is PokeApiListItem => {
	if ( false === ( item instanceof Object ) || null === item ) {
		return false;
	}

	const record = item as Record<string, unknown>;
	return 'string' === typeof record.name && 'string' === typeof record.url;
};

const isCreatePokemonResponse = (payload: unknown): payload is CreatePokemonResponse => {
	if ( false === ( payload instanceof Object ) || null === payload ) {
		return false;
	}

	const record = payload as Record<string, unknown>;
	return (
		'string' === typeof record.status &&
		'string' === typeof record.message &&
		'string' === typeof record.pokemon_name &&
		'string' === typeof record.pokemon_url
	);
};

const buildPokeApiListUrl = (offset: number): string =>
	`${ POKEAPI_POKEMON_LIST_ENDPOINT }?limit=1&offset=${ offset }`;

const fetchPokeApiTotalCount = async (): Promise<number> => {
	const response = await fetch( buildPokeApiListUrl( 0 ) );
	if ( false === response.ok ) {
		return 0;
	}

	const payload = ( await response.json() ) as PokeApiListResponse;
	if ( false === Number.isInteger( payload.count ) ) {
		return 0;
	}

	return Number( payload.count );
};

const fetchRandomPokeApiItem = async (): Promise<PokeApiListItem | null> => {
	const totalCount = await fetchPokeApiTotalCount();
	if ( 1 > totalCount ) {
		return null;
	}

	const randomOffset = Math.floor( Math.random() * totalCount );
	const response = await fetch( buildPokeApiListUrl( randomOffset ) );
	if ( false === response.ok ) {
		return null;
	}

	const payload = ( await response.json() ) as PokeApiListResponse;
	if (
		false === Array.isArray( payload.results ) ||
		false === isPokeApiListItem( payload.results[0] )
	) {
		return null;
	}

	return payload.results[0];
};

const renderMessage = (
	messageElement: HTMLElement,
	messageText: string,
	pokemonUrl: string
): void => {
	const safeMessage = escapeHtml( messageText );
	const safePokemonUrl = escapeHtml( pokemonUrl );

	messageElement.innerHTML = `${ safeMessage } <a href="${ safePokemonUrl }" class="alert-link">View Pokemon</a>`;
	messageElement.classList.remove( 'd-none' );
};

const bindRandomPokeApiCreateButton = (): void => {
	const buttonElement = document.querySelector<HTMLButtonElement>( RANDOM_POKEAPI_BUTTON_SELECTOR );
	const messageElement = document.querySelector<HTMLElement>( RANDOM_POKEAPI_MESSAGE_SELECTOR );

	if ( null === buttonElement || null === messageElement ) {
		return;
	}

	buttonElement.addEventListener( 'click', async (): Promise<void> => {
		const restNonce = buttonElement.dataset.restNonce ?? '';
		if ( '' === restNonce ) {
			return;
		}

		buttonElement.disabled = true;

		try {
			const randomPokemon = await fetchRandomPokeApiItem();
			if ( null === randomPokemon ) {
				return;
			}

			const response = await fetch( CREATE_POKEMON_ENDPOINT, {
				method: 'POST',
				headers: {
					Accept: 'application/json',
					'Content-Type': 'application/json',
					'X-WP-Nonce': restNonce,
				},
				body: JSON.stringify( {
					pokemon_name: randomPokemon.name,
					pokemon_url: randomPokemon.url,
				} ),
			} );

			if ( false === response.ok ) {
				return;
			}

			const payload = ( await response.json() ) as unknown;
			if ( false === isCreatePokemonResponse( payload ) ) {
				return;
			}

			renderMessage( messageElement, payload.message, payload.pokemon_url );
		} catch {
			return;
		} finally {
			buttonElement.disabled = false;
		}
	} );
};

document.addEventListener( 'DOMContentLoaded', bindRandomPokeApiCreateButton );

export {};
