# Setup Instructions - Laravel + Vue.js + Bootstrap

## Quick Start

### 1. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies (Vue.js, Bootstrap, etc.)
npm install
```

### 2. Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate
```

### 3. Build Assets

**For Development:**
```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start Vite dev server (for hot reload)
npm run dev
```

**For Production:**
```bash
# Build assets
npm run build

# Set environment to production
# Edit .env: APP_ENV=production
```

## Technology Stack

### ✅ PHP (Laravel)
- **Location**: `app/` directory
- **Controllers**: `app/Http/Controllers/`
- **Models**: `app/Models/`
- **Routes**: `routes/web.php`

### ✅ HTML (Blade Templates)
- **Location**: `resources/views/`
- **Layouts**: `resources/views/layouts/app.blade.php`
- **Views**: `resources/views/[role]/`

### ✅ CSS
- **Bootstrap**: Loaded via npm (`node_modules/bootstrap/`)
- **Custom CSS**: `public/css/` (book.css, design.css, style.css)
- **Main CSS**: `resources/css/app.css`

### ✅ JavaScript
- **Main JS**: `resources/js/app.js`
- **Bootstrap JS**: Imported via npm
- **Axios**: For API calls (`resources/js/bootstrap.js`)

### ✅ Vue.js
- **Version**: 3.4.21
- **Components**: `resources/js/components/`
- **Setup**: `resources/js/app.js`

### ✅ Bootstrap
- **Version**: 5.3.3
- **Loaded via**: npm package
- **Available globally** in all Blade templates

## File Structure Reference

```
lms/
├── app/                          # PHP Backend
│   ├── Http/
│   │   ├── Controllers/         # PHP Controllers
│   │   └── Middleware/          # PHP Middleware
│   └── Models/                  # Eloquent Models
│
├── resources/
│   ├── css/
│   │   └── app.css              # Main CSS (imports Bootstrap)
│   ├── js/
│   │   ├── app.js               # Main JS (Vue.js setup)
│   │   ├── bootstrap.js         # Axios configuration
│   │   └── components/          # Vue.js Components
│   │       ├── ExampleComponent.vue
│   │       ├── BookCard.vue
│   │       └── SearchBar.vue
│   └── views/                   # Blade Templates (HTML)
│       ├── layouts/
│       │   └── app.blade.php    # Main layout
│       └── [role]/              # Role-specific views
│
├── public/
│   ├── css/                     # Custom CSS files
│   │   ├── book.css
│   │   ├── design.css
│   │   └── style.css
│   └── js/                      # Compiled JavaScript (after build)
│
├── routes/
│   └── web.php                  # PHP Routes
│
├── package.json                 # npm dependencies
├── vite.config.js               # Vite configuration
└── composer.json                # PHP dependencies
```

## Usage Examples

### Using Vue.js Components in Blade Templates

**Example 1: Simple Vue Component**
```blade
@extends('layouts.app')

@section('content')
    <div id="app" v-cloak>
        <example-component></example-component>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/app.js'])
@endpush
```

**Example 2: Book Card with Data**
```blade
@extends('layouts.app')

@section('content')
    <div id="app" v-cloak>
        <div class="row">
            @foreach($books as $book)
                <div class="col-md-4">
                    <book-card :book="{{ json_encode($book) }}"></book-card>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.appData = {
            books: @json($books),
            user: @json(Auth::user())
        };
    </script>
    @vite(['resources/js/app.js'])
@endpush
```

**Example 3: Search Functionality**
```blade
<div id="app" v-cloak>
    <search-bar 
        :books="{{ json_encode($books) }}"
        @search="handleSearch"
    ></search-bar>
</div>
```

### Using Bootstrap Classes

Bootstrap is available globally. Use standard Bootstrap classes:

```html
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <button class="btn btn-primary">Primary Button</button>
            <button class="btn btn-success">Success Button</button>
        </div>
    </div>
</div>
```

### Making API Calls with Axios

```javascript
// In Vue component
methods: {
    async fetchBooks() {
        try {
            const response = await axios.get('/api/books');
            this.books = response.data;
        } catch (error) {
            console.error('Error:', error);
        }
    }
}
```

### Using PHP in Blade Templates

```blade
@php
    $books = App\Models\Book::all();
@endphp

@foreach($books as $book)
    <div class="card">
        <h5>{{ $book->title }}</h5>
        <p>{{ $book->author }}</p>
    </div>
@endforeach
```

## Development Commands

```bash
# Install dependencies
npm install
composer install

# Development (with hot reload)
npm run dev

# Production build
npm run build

# Laravel commands
php artisan serve          # Start server
php artisan migrate        # Run migrations
php artisan route:list    # List routes
php artisan cache:clear   # Clear cache
```

## Available Vue Components

1. **`<example-component>`** - Basic example
2. **`<book-card>`** - Display book information
3. **`<search-bar>`** - Search functionality

## Adding New Vue Components

1. **Create component file:**
   ```bash
   # Create: resources/js/components/MyComponent.vue
   ```

2. **Register in app.js:**
   ```javascript
   import MyComponent from './components/MyComponent.vue';
   app.component('my-component', MyComponent);
   ```

3. **Use in Blade template:**
   ```blade
   <my-component></my-component>
   ```

## Troubleshooting

### Vue components not rendering
- Ensure `@vite(['resources/js/app.js'])` is included
- Check browser console for errors
- Verify component is registered in `app.js`
- Make sure `#app` element exists

### Bootstrap styles not working
- Check if Bootstrap CSS is loaded
- Verify Bootstrap JS is loaded
- Check for CSS conflicts

### Vite not working
- Run `npm install` to install dependencies
- Run `npm run dev` for development
- Check `vite.config.js` configuration

## Next Steps

1. ✅ Install dependencies: `npm install`
2. ✅ Start dev server: `npm run dev`
3. ✅ Start Laravel: `php artisan serve`
4. ✅ Access: `http://localhost:8000`
5. ✅ Start building with Vue.js components!


