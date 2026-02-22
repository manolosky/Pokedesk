type OldestVersionResponse = {
	post_id: number;
	oldest_pokedex_number: number;
	oldest_version_id: number;
	oldest_version_name: string;
};

const OLDEST_VERSION_BUTTON_SELECTOR = '[data-role="pokemon-oldest-version-button"]';
const OLDEST_VERSION_RESULT_SELECTOR = '[data-role="pokemon-oldest-version-result"]';

const buildOldestVersionEndpoint = (postId: number): string =>
	`/?rest_route=/pokedex/v1/pokemon/${ postId }/oldest-version`;

const showOldestVersionResult = (
	resultElement: HTMLElement,
	payload: OldestVersionResponse
): void => {
	const versionId = payload.oldest_version_id;
	const versionName = '' !== payload.oldest_version_name ? payload.oldest_version_name : 'Unknown';
	const pokedexNumber = payload.oldest_pokedex_number;

	resultElement.textContent = `Oldest version ID: ${ versionId } - Name: ${ versionName } - Pokedex: ${ pokedexNumber }`;
	resultElement.classList.remove( 'd-none' );
};

const bindOldestVersionButton = (): void => {
	const buttonElement = document.querySelector<HTMLButtonElement>( OLDEST_VERSION_BUTTON_SELECTOR );
	const resultElement = document.querySelector<HTMLElement>( OLDEST_VERSION_RESULT_SELECTOR );

	if ( null === buttonElement || null === resultElement ) {
		return;
	}

	buttonElement.addEventListener( 'click', async (): Promise<void> => {
		const postId = Number.parseInt( buttonElement.dataset.postId ?? '', 10 );
		if ( false === Number.isInteger( postId ) || 1 > postId ) {
			return;
		}

		buttonElement.disabled = true;

		try {
			const endpoint = buildOldestVersionEndpoint( postId );
			const response = await fetch( endpoint, {
				method: 'GET',
				headers: {
					Accept: 'application/json',
				},
			} );

			if ( false === response.ok ) {
				buttonElement.disabled = false;
				return;
			}

			const payload = ( await response.json() ) as OldestVersionResponse;

			if (
				false === Number.isInteger( payload.oldest_version_id ) ||
				false === Number.isInteger( payload.oldest_pokedex_number )
			) {
				buttonElement.disabled = false;
				return;
			}

			showOldestVersionResult( resultElement, payload );
			buttonElement.classList.add( 'd-none' );
		} catch {
			buttonElement.disabled = false;
		}
	} );
};

document.addEventListener( 'DOMContentLoaded', bindOldestVersionButton );

export {};
