const path = require('path');
const { VueLoaderPlugin } = require('vue-loader');

module.exports = {
  entry: './frontend/web/js/vue/app.js',
  output: {
    path: path.resolve(__dirname, 'frontend/web/js'),
    filename: 'translators.bundle.js',
    publicPath: '/js/'
  },
  module: {
    rules: [
      {
        test: /\.vue$/,
        loader: 'vue-loader'
      },
      {
        test: /\.js$/,
        exclude: /node_modules/,
        use: {
          loader: 'babel-loader',
          options: {
            presets: ['@babel/preset-env']
          }
        }
      },
      {
        test: /\.css$/,
        use: ['style-loader', 'css-loader']
      }
    ]
  },
  plugins: [
    new VueLoaderPlugin()
  ],
  resolve: {
    alias: {
      'vue': 'vue/dist/vue.esm-bundler.js'
    },
    extensions: ['.js', '.vue', '.json']
  }
};

