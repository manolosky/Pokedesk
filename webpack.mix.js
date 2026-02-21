const mix = require( 'laravel-mix' );

/*
 * Keep output paths aligned with the current theme enqueue logic.
 * Assets are emitted to /css and /js at the theme root.
 */
mix.setPublicPath( './' );
mix.setResourceRoot( './' );

/*
 * Disable manifest and extracted license comments.
 * The theme uses filemtime-based cache busting.
 */
mix.options( {
	manifest: false,
	processCssUrls: false,
	terser: {
		extractComments: false,
	},
} );

/*
 * Keep jQuery external so WordPress can provide it.
 */
mix.webpackConfig( {
	externals: {
		$: 'jQuery',
		jquery: 'jQuery',
	},
	target: 'web',
	output: {
		chunkFormat: 'array-push',
	},
	resolve: {
		extensions: [ '.ts', '.tsx', '.js', '.jsx' ],
	},
	devtool: 'source-map',
} );

mix.sourceMaps();

/*
 * JavaScript / TypeScript bundle.
 */
mix.ts( 'src/ts/theme.ts', 'js/theme.js' );

/*
 * SASS bundle.
 * IMPORTANT: keep outputStyle expanded for Font Awesome compatibility.
 */
mix.sass( 'src/sass/theme.scss', 'css/theme.css', {
	sassOptions: {
		outputStyle: 'expanded',
	},
} );
