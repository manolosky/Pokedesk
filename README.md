# Pokedex Theme

A WordPress theme designed to build a Pokedex experience powered by public Pokémon data.

## Author

- **Name**: Manuel Bolaños
- **Email**: manuelb.diseno@gmail.com
- **Linkedin**: [Manuel Bolaños](https://www.linkedin.com/in/manuel-bola%C3%B1os-69a09a129/)

## 1) Project Context

`Pokedex` is a WordPress theme focused on displaying Pokémon information (listing views, detail pages, types, stats, and related metadata) by consuming PokéAPI (`v2`).

- Primary API: `https://pokeapi.co/docs/v2`
- Approach: read-only API consumption (`GET`), efficient frontend rendering, and maintainable architecture.
- Technical objective: provide a clean, modular foundation validated by code quality tooling across PHP, TypeScript, and styling layers.

Reference:
- [PokéAPI Documentation (v2)](https://pokeapi.co/docs/v2)

## 2) Theme Installation and Local Development Setup

### Requirements

- PHP `8.2+`
- Composer `2+`
- Node.js `18+`
- npm `8+`
- A local WordPress environment

References:
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- [Understrap](https://understrap.com/)

### Setup Steps (After Cloning the Repository)

1. Place the theme in:
   - `wp-content/themes/pokedex`
2. Install PHP dependencies:
   - `composer install`
3. Install frontend dependencies:
   - `npm install`
4. Activate the theme in WordPress Admin (`Appearance > Themes`).

### Local Development Commands

- Build SASS once:
  - `npm run build:css`
- Watch and compile SASS continuously:
  - `npm run watch:css`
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

References:
- [PHP_CodeSniffer](https://github.com/squizlabs/PHP_CodeSniffer)
- [phpstan-wordpress](https://github.com/szepeviktor/phpstan-wordpress)
- [ESLint](https://www.npmjs.com/package/eslint)
- [@wordpress/stylelint-config](https://www.npmjs.com/package/@wordpress/stylelint-config)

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

References:
- [Understrap](https://understrap.com/)
- [Bootstrap 5](https://getbootstrap.com/)
- [Font Awesome](https://fontawesome.com/)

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
  - Supports title, content, featured image, excerpt, and taxonomy relationships.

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
- Downloads and sets featured image (SVG) from `sprites.other.dream_world.front_default` when available.

Example:

- `wp pokedex import-pokemon --limit=50 --offset=0`

Command output:

- Success summary with:
  - `Processed`
  - `Created`
  - `Updated`
  - `Errors`
- Any runtime issue is printed as a warning line before the final summary.

#### 2) Cleanup Command: `wp pokedex cleanup-pokemon`

Deletes imported Pokédex content from WordPress.

Syntax:

- `wp pokedex cleanup-pokemon`

Parameters:

- No parameters.

Behavior:

- Deletes all posts from the `pokemon` custom post type.
- Collects and deletes their featured image attachments.
- Prints a final summary with:
  - `Deleted posts`
  - `Deleted attachments`
  - `Errors`

Example:

- `wp pokedex cleanup-pokemon`

References:
- [PokéAPI Documentation (v2)](https://pokeapi.co/docs/v2)
