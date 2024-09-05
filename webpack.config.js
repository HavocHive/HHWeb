// webpack.config.js

module.exports = {
    resolve: {
      fallback: {
        fs: false, // No need for fs in a browser environment
        http: require.resolve('stream-http'),
        https: require.resolve('https-browserify'),
        url: require.resolve('url/'),
      },
    },
  };
  