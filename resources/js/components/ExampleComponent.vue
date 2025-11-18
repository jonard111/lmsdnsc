<template>
    <div class="vue-component">
        <h3>{{ title }}</h3>
        <p>{{ message }}</p>
        <button @click="increment" class="btn btn-primary">
            Clicked {{ count }} times
        </button>
    </div>
</template>

<script>
export default {
    name: 'ExampleComponent',
    data() {
        return {
            title: 'Vue.js Component',
            message: 'This is a Vue.js component working with Laravel!',
            count: 0
        }
    },
    methods: {
        increment() {
            this.count++;
        }
    }
}
</script>

<style scoped>
.vue-component {
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    margin: 20px 0;
}
</style>


