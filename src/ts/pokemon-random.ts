type RandomPokemonResponse = {
	post_id: number;
	title: string;
	permalink: string;
	card_image_url: string;
	primary_type_name: string;
	pokedex_recent: number;
};

const RANDOM_POKEMON_BUTTON_SELECTOR = '[data-role="pokemon-random-button"]';
const RANDOM_POKEMON_RESULTS_SELECTOR = '[data-role="pokemon-random-results"]';
const RANDOM_POKEMON_ENDPOINT = '/?rest_route=/pokedex/v1/pokemon/random';

const escapeHtml = (value: string): string =>
	value
		.replace( /&/g, '&amp;' )
		.replace( /</g, '&lt;' )
		.replace( />/g, '&gt;' )
		.replace( /"/g, '&quot;' )
		.replace( /'/g, '&#39;' );

const isRandomPokemonPayload = (payload: unknown): payload is RandomPokemonResponse => {
	if ( false === ( payload instanceof Object ) || null === payload ) {
		return false;
	}

	const record = payload as Record<string, unknown>;

	return (
		'number' === typeof record.post_id &&
		'string' === typeof record.title &&
		'string' === typeof record.permalink &&
		'string' === typeof record.card_image_url &&
		'string' === typeof record.primary_type_name &&
		'number' === typeof record.pokedex_recent
	);
};

const buildRandomPokemonCardMarkup = (payload: RandomPokemonResponse): string => {
	const safeTitle = escapeHtml( payload.title );
	const safePermalink = escapeHtml( payload.permalink );
	const safeImageUrl = escapeHtml( payload.card_image_url );
	const safePrimaryType = escapeHtml( payload.primary_type_name );
	const recentNumber = Number.isInteger( payload.pokedex_recent ) ? payload.pokedex_recent : 0;

	const imageMarkup =
		'' !== payload.card_image_url
			? `
				<a href="${ safePermalink }" class="d-block p-3 pb-0">
					<img
						src="${ safeImageUrl }"
						alt="${ safeTitle }"
						class="img-fluid rounded-2 object-fit-contain w-100"
						loading="lazy"
					/>
				</a>
			`
			: '';

	const primaryTypeMarkup =
		'' !== payload.primary_type_name
			? `
				<span class="badge text-bg-primary rounded-2 px-2 py-1">
					Primary: ${ safePrimaryType }
				</span>
			`
			: '';

	const recentMarkup =
		0 < recentNumber
			? `
				<span class="badge text-bg-dark rounded-2 px-2 py-1">
					Recent: ${ recentNumber }
				</span>
			`
			: '';

	return `
		<div class="col">
			<article class="card border rounded-2 shadow-sm h-100 bg-body-tertiary overflow-hidden">
				${ imageMarkup }
				<div class="card-body d-flex flex-column p-3">
					<h2 class="h6 fw-bold mb-2">
						<a href="${ safePermalink }" class="stretched-link text-decoration-none text-body">
							${ safeTitle }
						</a>
					</h2>
					<div class="mt-auto d-flex flex-wrap gap-2">
						${ primaryTypeMarkup }
						${ recentMarkup }
					</div>
				</div>
			</article>
		</div>
	`;
};

const bindRandomPokemonButton = (): void => {
	const buttonElement = document.querySelector<HTMLButtonElement>( RANDOM_POKEMON_BUTTON_SELECTOR );
	const resultsElement = document.querySelector<HTMLElement>( RANDOM_POKEMON_RESULTS_SELECTOR );

	if ( null === buttonElement || null === resultsElement ) {
		return;
	}

	buttonElement.addEventListener( 'click', async (): Promise<void> => {
		buttonElement.disabled = true;

		try {
			const response = await fetch( RANDOM_POKEMON_ENDPOINT, {
				method: 'GET',
				headers: {
					Accept: 'application/json',
				},
			} );

			if ( false === response.ok ) {
				return;
			}

			const payload = ( await response.json() ) as unknown;
			if ( false === isRandomPokemonPayload( payload ) ) {
				return;
			}

			resultsElement.innerHTML = buildRandomPokemonCardMarkup( payload );
			resultsElement.classList.remove( 'd-none' );
		} catch {
			return;
		} finally {
			buttonElement.disabled = false;
		}
	} );
};

document.addEventListener( 'DOMContentLoaded', bindRandomPokemonButton );

export {};
