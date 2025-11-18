<template>
    <div class="card card-wrapper shadow dashboard-card mb-4">
        <img 
            :src="bookImage" 
            class="card-img-top" 
            :alt="book.title"
            @error="handleImageError"
        />
        <div class="card-body p-2">
            <h5 class="card-title mb-1">{{ book.title }}</h5>
            <small class="card-subtitle text-muted">{{ book.author }}</small>
            <p class="card-text mt-2 small">{{ book.description || 'No description available' }}</p>
        </div>
        <div class="card-footer bg-transparent border-0 p-2">
            <button 
                v-if="book.available > 0"
                @click="handleReserve" 
                class="btn btn-outline-success btn-sm w-100"
                :disabled="isReserving"
            >
                <span v-if="!isReserving">Reserve Now</span>
                <span v-else>Reserving...</span>
            </button>
            <button 
                v-else
                class="btn btn-outline-secondary btn-sm w-100" 
                disabled
            >
                Not Available
            </button>
        </div>
    </div>
</template>

<script>
export default {
    name: 'BookCard',
    props: {
        book: {
            type: Object,
            required: true
        }
    },
    data() {
        return {
            isReserving: false,
            imageError: false
        }
    },
    computed: {
        bookImage() {
            if (this.imageError || !this.book.cover_image) {
                return '/images/bookcover1.jpg';
            }
            return `/images/${this.book.cover_image}`;
        }
    },
    methods: {
        handleReserve() {
            this.isReserving = true;
            // Emit event to parent component
            this.$emit('reserve', this.book);
            
            // Simulate API call
            setTimeout(() => {
                this.isReserving = false;
            }, 1000);
        },
        handleImageError() {
            this.imageError = true;
        }
    }
}
</script>

<style scoped>
.card-wrapper {
    transition: transform 0.2s;
}

.card-wrapper:hover {
    transform: translateY(-5px);
}
</style>


