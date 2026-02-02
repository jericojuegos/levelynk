const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require( 'path' );

module.exports = {
  ...defaultConfig,
  entry: {
    app: path.resolve( process.cwd(), 'src', 'index.js' ),
    admin: path.resolve( process.cwd(), 'src', 'admin.js' ),
  },
  output: {
    path: path.resolve( process.cwd(), 'assets/js' ),
    filename: '[name].bundle.js',
  },
  // Ensure SCSS output goes to assets/css not assets/js
  plugins: [
    ...defaultConfig.plugins,
    // We rely on MiniCssExtractPlugin default behavior from wp-scripts
    // which usually outputs to the same folder as JS but with .css extension
  ],
};
