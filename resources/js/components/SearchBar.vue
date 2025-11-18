<template>
    <div class="search-bar mb-4">
        <div class="input-group">
            <input 
                type="text" 
                class="form-control" 
                placeholder="Search books..."
                v-model="searchQuery"
                @input="handleSearch"
                @keyup.enter="performSearch"
            />
            <button 
                class="btn btn-outline-primary" 
                type="button"
                @click="performSearch"
            >
                <i class="fas fa-search"></i>
            </button>
        </div>
        <div v-if="searchResults.length > 0" class="search-results mt-2">
            <div 
                v-for="result in searchResults" 
                :key="result.id"
                class="search-result-item p-2 border-bottom"
                @click="selectBook(result)"
            >
                <strong>{{ result.title }}</strong> - {{ result.author }}
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'SearchBar',
    props: {
        books: {
            type: Array,
            default: () => []
        }
    },
    data() {
        return {
            searchQuery: '',
            searchResults: []
        }
    },
    methods: {
        handleSearch() {
            if (this.searchQuery.length < 2) {
                this.searchResults = [];
                return;
            }
            
            const query = this.searchQuery.toLowerCase();
            this.searchResults = this.books.filter(book => 
                book.title.toLowerCase().includes(query) ||
                book.author.toLowerCase().includes(query)
            ).slice(0, 5);
        },
        performSearch() {
            this.$emit('search', this.searchQuery);
        },
        selectBook(book) {
            this.$emit('select', book);
            this.searchQuery = '';
            this.searchResults = [];
        }
    }
}
</script>

<style scoped>
.search-results {
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    max-height: 300px;
    overflow-y: auto;
}

.search-result-item {
    cursor: pointer;
    transition: background-color 0.2s;
}

.search-result-item:hover {
    background-color: #f8f9fa;
}
</style>


