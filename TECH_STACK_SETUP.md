# Technology Stack Setup

## Current Stack

This Laravel project uses the following technologies:

### Backend
- **PHP 8.2+** - Server-side language
- **Laravel 12.x** - PHP framework
- **MySQL/SQLite** - Database

### Frontend
- **HTML5** - Markup (via Blade templates)
- **CSS3** - Styling
  - Bootstrap 5.3.3 (via npm)
  - Custom CSS files (`public/css/`)
- **JavaScript (ES6+)** - Client-side scripting
- **Vue.js 3.4** - Progressive JavaScript framework
- **Bootstrap 5.3.3** - CSS framework

### Build Tools
- **Vite** - Build tool and dev server
- **npm** - Package manager

## Project Structure

```
lms/
├── app/                    # PHP/Laravel backend
│   ├── Http/
│   │   ├── Controllers/   # PHP controllers
│   │   └── Middleware/    # PHP middleware
│   └── Models/            # Eloquent models
├── resources/
│   ├── css/
│   │   └── app.css        # Main CSS file
│   ├── js/
│   │   ├── app.js         # Main JavaScript entry
│   │   ├── bootstrap.js   # Axios setup
│   │   └── components/    # Vue.js components
│   └── views/             # Blade templates (HTML)
│       ├── layouts/       # Layout templates
│       └── [role]/        # Role-specific views
├── public/
│   ├── css/               # Custom CSS files
│   │   ├── book.css
│   │   ├── design.css
│   │   └── style.css
│   └── js/                # Compiled JavaScript
└── package.json           # npm dependencies
```

## Installation & Setup

### 1. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 2. Build Assets

**Development:**
```bash
npm run dev
```

**Production:**
```bash
npm run build
```

### 3. Environment Setup

Copy `.env.example` to `.env` and configure:
```env
APP_ENV=local  # Use 'production' for production builds
```

## Usage Guide

### Using Vue.js Components in Blade Templates

1. **Include Vue app container:**
```blade
@extends('layouts.app')

@section('content')
    <div id="app" v-cloak>
        <book-card :book="{{ json_encode($book) }}"></book-card>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/app.js'])
@endpush
```

2. **Register Vue components:**
Edit `resources/js/app.js` to register components:
```javascript
import BookCard from './components/BookCard.vue';
app.component('book-card', BookCard);
```

### Using Bootstrap Classes

Bootstrap is available globally. Use standard Bootstrap classes:
```html
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <button class="btn btn-primary">Click Me</button>
        </div>
    </div>
</div>
```

### Custom CSS Files

Custom CSS files are in `public/css/`:
- `book.css` - Book-related styles
- `design.css` - Design system styles
- `style.css` - General styles

These are automatically loaded in the layout.

### JavaScript/Vue.js Integration

**Making API calls:**
```javascript
// In Vue component
methods: {
    async fetchBooks() {
        try {
            const response = await axios.get('/api/books');
            this.books = response.data;
        } catch (error) {
            console.error('Error fetching books:', error);
        }
    }
}
```

**Passing data from Laravel to Vue:**
```blade
<script>
    window.appData = @json([
        'books' => $books,
        'user' => Auth::user()
    ]);
</script>
```

## Available Vue Components

1. **ExampleComponent** - Basic example component
2. **BookCard** - Display book information
3. **SearchBar** - Search functionality

## Development Workflow

1. **Start Laravel server:**
   ```bash
   php artisan serve
   ```

2. **Start Vite dev server (in another terminal):**
   ```bash
   npm run dev
   ```

3. **Access application:**
   - Frontend: `http://localhost:8000`
   - Vite HMR: `http://localhost:5173` (auto-reloads on changes)

## Production Build

1. **Build assets:**
   ```bash
   npm run build
   ```

2. **Set environment:**
   ```env
   APP_ENV=production
   ```

3. **Optimize Laravel:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

## File References

### PHP Files
- Controllers: `app/Http/Controllers/`
- Models: `app/Models/`
- Routes: `routes/web.php`

### HTML/Blade Files
- Layouts: `resources/views/layouts/`
- Views: `resources/views/[role]/`
- Components: `resources/views/components/`

### CSS Files
- Main: `resources/css/app.css`
- Custom: `public/css/`

### JavaScript/Vue Files
- Main: `resources/js/app.js`
- Components: `resources/js/components/`
- Bootstrap: `resources/js/bootstrap.js`

### Configuration
- Vite: `vite.config.js`
- Package: `package.json`
- Laravel: `config/`

## Best Practices

1. **Use Vue.js for:**
   - Interactive components
   - Real-time updates
   - Complex client-side logic
   - API interactions

2. **Use Blade/PHP for:**
   - Server-side rendering
   - Authentication checks
   - Data fetching
   - SEO-critical content

3. **Use Bootstrap for:**
   - Layout structure
   - Responsive design
   - UI components
   - Consistent styling

4. **Use Custom CSS for:**
   - Brand-specific styles
   - Custom components
   - Overrides

## Troubleshooting

### Vue components not rendering
- Ensure `@vite(['resources/js/app.js'])` is in the layout
- Check browser console for errors
- Verify component is registered in `app.js`

### Bootstrap styles not working
- Check if Bootstrap CSS is loaded
- Verify Bootstrap JS is loaded
- Check for CSS conflicts

### Vite not hot-reloading
- Ensure `npm run dev` is running
- Check Vite server is accessible
- Verify `vite.config.js` is correct


