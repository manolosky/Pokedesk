# Pokedex Theme

A WordPress theme designed to build a Pokedex experience powered by public Pokémon data.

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

## 6) Author

- **Name**: Manuel Bolaños
- **Email**: manuelb.diseno@gmail.com
