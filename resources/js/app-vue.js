// Vue.js App Configuration
// This file can be imported in specific Blade templates that need Vue.js

import { createApp } from 'vue';
import axios from 'axios';

// Import components
import BookCard from './components/BookCard.vue';
import SearchBar from './components/SearchBar.vue';

// Create Vue app instance
export function createVueApp(containerId = 'app', options = {}) {
    const app = createApp({
        data() {
            return {
                books: window.appData?.books || [],
                searchQuery: '',
                filteredBooks: window.appData?.books || [],
                ...options.data
            };
        },
        methods: {
            handleSearch(query) {
                this.searchQuery = query;
                if (!query) {
                    this.filteredBooks = this.books;
                    return;
                }
                
                const lowerQuery = query.toLowerCase();
                this.filteredBooks = this.books.filter(book => 
                    book.title.toLowerCase().includes(lowerQuery) ||
                    book.author.toLowerCase().includes(lowerQuery)
                );
            },
            handleBookSelect(book) {
                console.log('Selected book:', book);
                // Handle book selection
            },
            async handleReserve(book) {
                try {
                    const response = await axios.post('/api/reservations', {
                        book_id: book.id,
                        _token: window.appData?.csrfToken
                    });
                    
                    alert('Book reserved successfully!');
                } catch (error) {
                    console.error('Error reserving book:', error);
                    alert('Failed to reserve book. Please try again.');
                }
            },
            ...options.methods
        },
        mounted() {
            // Initialize with all books
            this.filteredBooks = this.books;
        }
    });

    // Register components
    app.component('book-card', BookCard);
    app.component('search-bar', SearchBar);

    // Register global components from options
    if (options.components) {
        Object.keys(options.components).forEach(name => {
            app.component(name, options.components[name]);
        });
    }

    return app;
}

// Auto-mount if #app exists
if (document.getElementById('app')) {
    const app = createVueApp();
    app.mount('#app');
}


