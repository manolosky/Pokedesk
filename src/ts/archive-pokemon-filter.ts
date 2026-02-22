type PokeApiListItem = {
	name: string;
	url: string;
};

type PokeApiTypeListResponse = {
	results?: PokeApiListItem[];
};

const POKEAPI_TYPE_ENDPOINT = 'https://pokeapi.co/api/v2/type?limit=5&offset=0';
const FILTER_PARAM_NAME = 'pokemon_type';
const SESSION_CACHE_KEY = 'pokedex_pokemon_types_top_5';

const formatTypeLabel = (value: string): string => {
	if ( '' === value ) {
		return '';
	}

	return value
		.split( '-' )
		.map( (chunk: string): string => {
			if ( '' === chunk ) {
				return '';
			}

			return chunk.charAt( 0 ).toUpperCase() + chunk.slice( 1 );
		} )
		.join( ' ' );
};

const getTypesFromSessionCache = (): PokeApiListItem[] => {
	try {
		const cachedRaw = window.sessionStorage.getItem( SESSION_CACHE_KEY );
		if ( null === cachedRaw || '' === cachedRaw ) {
			return [];
		}

		const cachedValue = JSON.parse( cachedRaw ) as unknown;
		if ( false === Array.isArray( cachedValue ) ) {
			return [];
		}

		return cachedValue.filter( (item: unknown): item is PokeApiListItem => {
			if ( false === ( item instanceof Object ) || null === item ) {
				return false;
			}

			const record = item as Record<string, unknown>;
			return 'string' === typeof record.name && 'string' === typeof record.url;
		} );
	} catch {
		return [];
	}
};

const setTypesInSessionCache = (types: PokeApiListItem[]): void => {
	try {
		window.sessionStorage.setItem( SESSION_CACHE_KEY, JSON.stringify( types ) );
	} catch {
		// Ignore storage failures and keep runtime behavior.
	}
};

const appendTypeOptions = (selectElement: HTMLSelectElement, types: PokeApiListItem[]): void => {
	types.forEach( (typeItem: PokeApiListItem): void => {
		const optionElement = document.createElement( 'option' );
		optionElement.value = typeItem.name;
		optionElement.textContent = formatTypeLabel( typeItem.name );
		selectElement.append( optionElement );
	} );
};

const renderTypeOptions = async (selectElement: HTMLSelectElement): Promise<void> => {
	let results = getTypesFromSessionCache();

	if ( true === ( 0 === results.length ) ) {
		const response = await fetch( POKEAPI_TYPE_ENDPOINT );
		if ( false === response.ok ) {
			return;
		}

		const payload = ( await response.json() ) as PokeApiTypeListResponse;
		results = Array.isArray( payload.results ) ? payload.results : [];
		if ( true === ( 0 < results.length ) ) {
			setTypesInSessionCache( results );
		}
	}

	const currentUrl = new URL( window.location.href );
	const selectedType = currentUrl.searchParams.get( FILTER_PARAM_NAME ) ?? '';

	appendTypeOptions( selectElement, results );

	if ( '' !== selectedType ) {
		selectElement.value = selectedType;
	}
};

const bindTypeFilterNavigation = (selectElement: HTMLSelectElement): void => {
	selectElement.addEventListener( 'change', (): void => {
		const selectedValue = selectElement.value;
		const nextUrl = new URL( window.location.href );

		if ( '' === selectedValue ) {
			nextUrl.searchParams.delete( FILTER_PARAM_NAME );
		} else {
			nextUrl.searchParams.set( FILTER_PARAM_NAME, selectedValue );
		}

		nextUrl.searchParams.delete( 'paged' );
		window.location.assign( nextUrl.toString() );
	} );
};

const bootstrapPokemonArchiveFilter = (): void => {
	const selectElement = document.querySelector<HTMLSelectElement>( '[data-role="pokemon-type-filter"]' );
	if ( null === selectElement ) {
		return;
	}

	void renderTypeOptions( selectElement );
	bindTypeFilterNavigation( selectElement );
};

document.addEventListener( 'DOMContentLoaded', bootstrapPokemonArchiveFilter );

export {};
