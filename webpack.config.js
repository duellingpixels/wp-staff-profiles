const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );

module.exports = {
	...defaultConfig,
	entry: {
		'staff-profile': path.resolve( __dirname, 'src/blocks/staff-profile/index.js' ),
		'staff-gallery': path.resolve( __dirname, 'src/blocks/staff-gallery/index.js' ),
	},
	output: {
		path: path.resolve( __dirname, 'build' ),
		filename: '[name].js',
	},
};
