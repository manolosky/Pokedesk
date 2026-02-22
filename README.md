# Pokedex

A WordPress theme designed to build a Pokedex experience powered by public Pokémon data.

## Author

- **Name**: Manuel Bolaños
- **Email**: manuelb.diseno@gmail.com
- **Linkedin**: [Manuel Bolaños](https://www.linkedin.com/in/manuel-bola%C3%B1os-69a09a129/)

## 1) Project Context

`Pokedex` is a WordPress theme focused on displaying Pokémon information (listing views, detail pages, types, stats, and related metadata) by consuming PokéAPI (`v2`).

- Primary API: `https://pokeapi.co/docs/v2`

Reference:
- [PokéAPI Documentation (v2)](https://pokeapi.co/docs/v2)

## 2) Theme Installation and Local Development Setup

### Requirements

- PHP `8.2+`
- Composer `2+`
- Node.js `18+`
- npm `8+`
- A local WordPress environment

### Setup Steps (After Cloning the Repository)

1. Place the theme in:
   - `wp-content/themes/pokedex`
2. Install PHP dependencies:
   - `composer install`
3. Install frontend dependencies:
   - `npm install`
4. Activate the theme in WordPress Admin (`Appearance > Themes`).

### Local Development Commands

- Build frontend assets once (TS + SASS):
  - `npm run build`
- Watch and compile frontend assets continuously:
  - `npm run watch`
- Run all frontend quality checks:
  - `npm run lint`

## 3) Testing and Validation Documentation

This project currently relies on static validation tools as the initial quality gate.

### PHP Validation

- PHPCS (WPCS + PHP compatibility):
  - `composer run lint:phpcs`
- PHPCS auto-fix:
  - `composer run fix:phpcs`
- PHPStan (WordPress-aware static analysis):
  - `composer run lint:phpstan`

### Frontend Validation

- ESLint for TypeScript:
  - `npm run lint:ts`
- Stylelint for SASS:
  - `npm run lint:css`
- Type checking:
  - `npm run typecheck`
- Run all frontend checks:
  - `npm run lint`

## 4) Technology Stack

- **Theme foundation**: Understrap
- **Layout/UI framework**: Bootstrap 5
- **Icon library**: Font Awesome Free
- **Backend**: WordPress + PHP 8.2+
- **Frontend scripting**: TypeScript
- **Styling**: SASS (SCSS)
- **Code quality tooling**:
  - PHPCS + WPCS + PHPCompatibilityWP
  - PHPStan + phpstan-wordpress
  - ESLint (TypeScript)
  - Stylelint (`@wordpress/stylelint-config`)

## 5) Primary Technical References

- [PokéAPI Documentation (v2)](https://pokeapi.co/docs/v2)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- [PHP_CodeSniffer](https://github.com/squizlabs/PHP_CodeSniffer)
- [phpstan-wordpress](https://github.com/szepeviktor/phpstan-wordpress)
- [ESLint](https://www.npmjs.com/package/eslint)
- [@wordpress/stylelint-config](https://www.npmjs.com/package/@wordpress/stylelint-config)
- [Understrap](https://understrap.com/)
- [Bootstrap 5](https://getbootstrap.com/)
- [Font Awesome](https://fontawesome.com/)

## 6) Data Model and API Integration

### Custom Post Types

- `pokemon`
  - Main content entity used to store each imported Pokémon.
  - Supports title, content, excerpt, and taxonomy relationships.

### Custom Taxonomies

- `pokemon-type` (`Type of Pokemon`)
  - Stores one or two Pokémon types (for example: grass, poison).
  - Related to `pokemon` posts.
- `pokemon-attack` (`Attacks`)
  - Stores ability names imported from PokéAPI.
  - Related to `pokemon` posts.

### Custom Fields (Post Meta)

- `pokemon_weight` (string)
  - Stores the Pokémon weight value.
- `pokemon_pokedex_number_older_version` (integer)
  - Stores the Pokédex number from the oldest available game version in `game_indices`.
- `pokemon_pokedex_number_most_recent_version` (integer)
  - Stores the Pokédex number from the most recent available game version in `game_indices`.
- `pokemon_primary_type_term_id` (integer)
  - Stores the primary type term ID based on PokéAPI `types[].slot` order.
- `pokemon_secondary_type_term_id` (integer)
  - Stores the secondary type term ID based on PokéAPI `types[].slot` order.

### WP-CLI Commands

This theme registers two custom WP-CLI commands:

- `wp pokedex import-pokemon`
- `wp pokedex cleanup-pokemon`

Both commands are available only when executed in a WordPress + WP-CLI context where the theme is active.
Their command registration and handlers are implemented in `inc/wp-cli.php`.

#### 1) Import Command: `wp pokedex import-pokemon`

Imports Pokémon from PokéAPI and upserts them into the local `pokemon` custom post type.

Syntax:

- `wp pokedex import-pokemon [--limit=<number>] [--offset=<number>]`

Parameters:

- `--limit` (optional, integer)
  - Number of Pokémon to request from PokéAPI.
  - Default: `20`.
  - If a value lower than `1` is provided, the command falls back to `20`.
- `--offset` (optional, integer)
  - Number of Pokémon to skip from the beginning of the PokéAPI list.
  - Default: `0`.
  - If a negative value is provided, the command falls back to `0`.

Behavior:

- Fetches the list from `https://pokeapi.co/api/v2/pokemon/?limit=<limit>&offset=<offset>`.
- For each result, fetches the detailed Pokémon payload.
- Creates or updates a `pokemon` post by slug.
- Stores synchronized metadata:
  - `pokemon_weight`
  - `pokemon_pokedex_number_older_version`
  - `pokemon_pokedex_number_most_recent_version`
  - `pokemon_primary_type_term_id`
  - `pokemon_secondary_type_term_id` (when present)
- Assigns taxonomies:
  - `pokemon-type` from API `types`
  - `pokemon-attack` from API `abilities`
- Stores the remote image URL from `sprites.other.dream_world.front_default` into `pokemon_image_url`.

Example:

- `wp pokedex import-pokemon --limit=50 --offset=0`


#### 2) Cleanup Command: `wp pokedex cleanup-pokemon`

Deletes imported Pokédex content from WordPress.

Behavior:

- Deletes all posts from the `pokemon` custom post type.
- Prints a final summary with:
  - `Deleted posts`
  - `Errors`

Example:

- `wp pokedex cleanup-pokemon`

## 8) Page Template: Pokemon Random

The theme includes a dedicated page template named **Pokemon Random** that allows visitors to fetch and display a random Pokémon card on demand.

### REST Endpoint

- Method: `GET`
- Route: `/?rest_route=/pokedex/v1/pokemon/random`
- Purpose: returns one random published post from the `pokemon` custom post type.

## 9) Page Template: Create new Pokemon From PokeAPI if don't exist

Picks a random Pokémon from PokéAPI and tries to create it in WordPress.

For this template:

- Access is limited to logged-in users with permission to create Pokémon content.
- The page shows only a simple result message.
- The result includes the Pokémon detail link in WordPress.
- If the Pokémon already exists, the page returns an "already exists" message.
- If the Pokémon is new, the page returns a "created successfully" message.

## 10) REST API: Stored Pokemon

These endpoints expose Pokémon already stored in WordPress.

### 1) List Stored Pokemon

- Method: `GET`
- URL: `/?rest_route=/pokedex/v1/pokemon/stored`
- Purpose: returns a list of stored Pokémon.
- Important: `id` is the Pokédex number from the most recent game version.

Example:

- `https://your-site.test/?rest_route=/pokedex/v1/pokemon/stored`

Response item shape:

- `id`
- `post_id`
- `name`
- `permalink`

### 2) Get Stored Pokemon by ID

- Method: `GET`
- URL: `/?rest_route=/pokedex/v1/pokemon/stored/{id}`
- Purpose: returns one stored Pokémon in JSON using the recent Pokédex number as `id`.

Example:

- `https://your-site.test/?rest_route=/pokedex/v1/pokemon/stored/25`

Response fields:

- `id`
- `post_id`
- `name`
- `permalink`
- `description`
- `weight`
- `oldest_pokedex_number`
- `recent_pokedex_number`
- `primary_type`
- `secondary_type`
- `image_url`

## 11) Architecture and Scalability Notes

### 1) Integrating DAPI (or similar APIs)

Yes, it is possible to integrate DAPI or other providers.

Recommended approach:

- Define one **common data model** (canonical schema) for Pokemon data used by this project.
- Add one adapter per provider (for example, `PokeAPIAdapter`, `DAPIAdapter`) to map provider payloads into that common model.
- Keep business logic and persistence provider-agnostic by consuming only normalized data.
- Centralize validation and sanitization before writing to WordPress.
- Add resilience patterns (timeouts, retries, fallback strategy, and structured logging) for external API calls.

With this structure, adding a new provider only requires a new adapter and mapping rules, without changing core import or storage flows.

### 2) High traffic and heavy DB usage

If traffic grows significantly, apply improvements in layers:

- **Infrastructure**: scale WordPress hosting horizontally, tune PHP-FPM, and use a managed database setup, this is not part of my skill since is in the hosting side, but that must to be a suggestion.
- **Caching**: enable full-page cache, persistent object cache (Redis/Memcached), and REST response caching where applicable.
- **Static delivery**: serve assets through a CDN with proper cache headers.
- **Query optimization**: reduce expensive queries, request only required fields (`ids` when possible), paginate aggressively, and avoid unnecessary full scans.
- **Theme scope cleanup**: remove unused templates/features inherited from the base theme to reduce runtime overhead.
- **Asset optimization**: minify and optimize CSS/JS/images and keep bundles as small as possible.
- **Observability**: monitor slow queries, cache hit ratio, and endpoint latency to guide continuous tuning.
