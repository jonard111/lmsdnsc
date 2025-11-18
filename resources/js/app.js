import './bootstrap';
import '../css/app.css';

// Bootstrap CSS and JS
import 'bootstrap/dist/css/bootstrap.min.css';
import * as bootstrap from 'bootstrap';
window.bootstrap = bootstrap;

// Vue.js setup
import { createApp } from 'vue';

// Import Vue components
import ExampleComponent from './components/ExampleComponent.vue';
import BookCard from './components/BookCard.vue';
import SearchBar from './components/SearchBar.vue';

// Initialize Vue app
const app = createApp({});

// Register global components
app.component('example-component', ExampleComponent);
app.component('book-card', BookCard);
app.component('search-bar', SearchBar);

// Mount Vue app to #app element if it exists
if (document.getElementById('app')) {
    app.mount('#app');
}

// Export for use in Blade templates
window.Vue = { createApp };
