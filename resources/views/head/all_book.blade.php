@extends('layouts.app')

@section('title', 'All Books')

@section('page-title', 'All Books')

@section('sidebar-menu')
    <a href="{{ route('head.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i> <span>Dashboard</span>
    </a>
    <a href="{{ route('head.studentRecord') }}" class="nav-link">
        <i class="fas fa-users me-2"></i> <span>Student Record</span>
    </a>
    <a href="{{ route('head.announcements') }}" class="nav-link">
        <i class="fas fa-bullhorn me-2"></i> <span>Announcements</span>
    </a>
    <a href="{{ route('head.reports') }}" class="nav-link">
        <i class="fas fa-file-alt me-2"></i> <span>Reports</span>
    </a>
    <a href="{{ route('head.books') }}" class="nav-link">
        <i class="fas fa-book-open me-2"></i> <span>Books</span>
    </a>
    <a href="{{ route('head.borrowReturn') }}" class="nav-link">
        <i class="fas fa-file-import me-2"></i> <span>Borrow/Return</span>
    </a>
    <a href="{{ route('head.reservation') }}" class="nav-link">
        <i class="fas fa-bookmark me-2"></i> <span>Reservation</span>
    </a>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="input-group" style="max-width: 400px;">
            <input type="text" class="form-control" placeholder="Search book..." id="searchInput">
            <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
        </div>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBookModal">
            <i class="fas fa-plus me-2"></i>Add New Book
        </button>
    </div>

    <!-- Categories List Section -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Book Categories</h5>
            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="fas fa-plus me-1"></i>Add Category
            </button>
        </div>
        <div class="card-body">
            @if($categories && $categories->count() > 0)
                <div class="d-flex flex-wrap gap-2">
                    @foreach($categories as $category)
                        <span class="badge bg-primary fs-6 px-3 py-2">
                            <i class="fas fa-bookmark me-1"></i>{{ $category->name }}
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-muted mb-0">No categories available.</p>
            @endif
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-6 g-3">
        @forelse($books ?? [] as $book)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="card card-wrapper shadow dashboard-card position-relative">
                <span class="badge-status badge-completed">Available: {{ $book->available ?? 0 }}</span>
                <img src="{{ asset('images/' . ($book->cover_image ?? 'bookcover1.jpg')) }}" class="card-img-top" alt="{{ $book->title }}" />
                <div class="card-body p-2 d-flex flex-column">
                    <h5 class="card-title mb-1">{{ $book->title }}</h5>
                    <small class="card-subtitle text-muted mb-2">{{ $book->author }}</small>
                    <div class="mt-auto pt-2">
                        <div class="d-grid gap-2 d-flex">
                            <button type="button" class="btn btn-sm btn-primary flex-fill" 
                                    onclick="openEditModal({{ $book->id }})" 
                                    title="Edit Book">
                                <i class="fas fa-edit me-1"></i>Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-danger flex-fill" 
                                    onclick="confirmDelete({{ $book->id }}, '{{ addslashes($book->title) }}')" 
                                    title="Delete Book">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">No books available.</div>
        </div>
        @endforelse
    </div>

    <!-- Add Book Modal -->
    <div class="modal fade" id="addBookModal" tabindex="-1" aria-labelledby="addBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addBookModalLabel">
                        <i class="fas fa-plus-circle me-2"></i>Add New Book
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('head.storeBook') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="author" class="form-label">Author <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('author') is-invalid @enderror" 
                                       id="author" name="author" value="{{ old('author') }}" required>
                                @error('author')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="isbn" class="form-label">ISBN</label>
                                <input type="text" class="form-control @error('isbn') is-invalid @enderror" 
                                       id="isbn" name="isbn" value="{{ old('isbn') }}">
                                @error('isbn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id">
                                    <option value="">Select a category...</option>
                                    @foreach($categories ?? [] as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="publication_year" class="form-label">Publication Year</label>
                                <input type="number" class="form-control @error('publication_year') is-invalid @enderror" 
                                       id="publication_year" name="publication_year" 
                                       value="{{ old('publication_year') }}" 
                                       min="1901" max="{{ min(2155, date('Y')) }}">
                                @error('publication_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="publisher" class="form-label">Publisher</label>
                            <input type="text" class="form-control @error('publisher') is-invalid @enderror" 
                                   id="publisher" name="publisher" value="{{ old('publisher') }}">
                            @error('publisher')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="cover_image" class="form-label">Cover Image</label>
                            <input type="file" class="form-control @error('cover_image') is-invalid @enderror" 
                                   id="cover_image" name="cover_image" accept="image/*" onchange="previewImage(this)">
                            <small class="form-text text-muted">Accepted formats: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
                            @error('cover_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="imagePreview" class="mt-3" style="display: none;">
                                <label class="form-label">Image Preview:</label>
                                <div class="border rounded p-2" style="max-width: 200px;">
                                    <img id="previewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 250px; width: 100%; object-fit: cover;">
                                </div>
                                <small class="text-muted d-block mt-2">This image will be used as the book cover</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i>Add Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCategoryModalLabel">
                        <i class="fas fa-tag me-2"></i>Add New Category
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('head.storeCategory') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="category_name" name="name" value="{{ old('name') }}" 
                                   placeholder="e.g., Fiction, Science, History" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="category_description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="category_description" name="description" rows="3" 
                                      placeholder="Optional description for this category">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="category_slug" class="form-label">Slug (Optional)</label>
                            <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                   id="category_slug" name="slug" value="{{ old('slug') }}" 
                                   placeholder="Auto-generated from name if left empty">
                            <small class="form-text text-muted">URL-friendly version of the category name</small>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i>Add Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Book Modal -->
    <div class="modal fade" id="editBookModal" tabindex="-1" aria-labelledby="editBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editBookModalLabel">
                        <i class="fas fa-edit me-2"></i>Edit Book
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editBookForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_title" name="title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_author" class="form-label">Author <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_author" name="author" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_isbn" class="form-label">ISBN</label>
                                <input type="text" class="form-control" id="edit_isbn" name="isbn">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_category_id" class="form-label">Category</label>
                                <select class="form-select" id="edit_category_id" name="category_id">
                                    <option value="">Select a category...</option>
                                    @foreach($categories ?? [] as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="edit_quantity" name="quantity" min="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_publication_year" class="form-label">Publication Year</label>
                                <input type="number" class="form-control" id="edit_publication_year" name="publication_year" 
                                       min="1901" max="{{ min(2155, date('Y')) }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_publisher" class="form-label">Publisher</label>
                            <input type="text" class="form-control" id="edit_publisher" name="publisher">
                        </div>
                        <div class="mb-3">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit_cover_image" class="form-label">Cover Image</label>
                            <input type="file" class="form-control" id="edit_cover_image" name="cover_image" 
                                   accept="image/*" onchange="previewEditImage(this)">
                            <small class="form-text text-muted">Accepted formats: JPEG, PNG, JPG, GIF (Max: 2MB). Leave empty to keep current image.</small>
                            <div id="editImagePreview" class="mt-3" style="display: none;">
                                <label class="form-label">New Image Preview:</label>
                                <div class="border rounded p-2" style="max-width: 200px;">
                                    <img id="editPreviewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 250px; width: 100%; object-fit: cover;">
                                </div>
                            </div>
                            <div id="currentImagePreview" class="mt-2">
                                <label class="form-label">Current Image:</label>
                                <div class="border rounded p-2" style="max-width: 200px;">
                                    <img id="currentImg" src="" alt="Current" class="img-fluid rounded" style="max-height: 250px; width: 100%; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
                previewImg.src = '';
            }
        }

        function previewEditImage(input) {
            const preview = document.getElementById('editImagePreview');
            const previewImg = document.getElementById('editPreviewImg');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
                previewImg.src = '';
            }
        }

        function openEditModal(bookId) {
            fetch(`{{ url('head/books') }}/${bookId}/edit`)
                .then(response => response.json())
                .then(book => {
                    // Populate form fields
                    document.getElementById('edit_title').value = book.title || '';
                    document.getElementById('edit_author').value = book.author || '';
                    document.getElementById('edit_isbn').value = book.isbn || '';
                    document.getElementById('edit_quantity').value = book.quantity || 1;
                    document.getElementById('edit_publication_year').value = book.publication_year || '';
                    document.getElementById('edit_publisher').value = book.publisher || '';
                    document.getElementById('edit_description').value = book.description || '';
                    document.getElementById('edit_category_id').value = book.category_id || '';
                    
                    // Set form action
                    document.getElementById('editBookForm').action = `{{ url('head/books') }}/${bookId}`;
                    
                    // Show current image
                    const currentImg = document.getElementById('currentImg');
                    if (book.cover_image) {
                        currentImg.src = `{{ asset('images') }}/${book.cover_image}`;
                        document.getElementById('currentImagePreview').style.display = 'block';
                    } else {
                        currentImg.src = `{{ asset('images/bookcover1.jpg') }}`;
                        document.getElementById('currentImagePreview').style.display = 'block';
                    }
                    
                    // Reset new image preview
                    document.getElementById('editImagePreview').style.display = 'none';
                    document.getElementById('edit_cover_image').value = '';
                    
                    // Show modal
                    const editModal = new bootstrap.Modal(document.getElementById('editBookModal'));
                    editModal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading book data. Please try again.');
                });
        }

        function confirmDelete(bookId, bookTitle) {
            if (confirm(`Are you sure you want to delete "${bookTitle}"?\n\nThis action cannot be undone.`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `{{ url('head/books') }}/${bookId}`;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                
                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Reset image preview when add modal is closed
        document.getElementById('addBookModal').addEventListener('hidden.bs.modal', function () {
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            const fileInput = document.getElementById('cover_image');
            
            preview.style.display = 'none';
            previewImg.src = '';
            if (fileInput) {
                fileInput.value = '';
            }
        });

        // Reset image preview when edit modal is closed
        document.getElementById('editBookModal').addEventListener('hidden.bs.modal', function () {
            const preview = document.getElementById('editImagePreview');
            const previewImg = document.getElementById('editPreviewImg');
            const fileInput = document.getElementById('edit_cover_image');
            
            preview.style.display = 'none';
            previewImg.src = '';
            if (fileInput) {
                fileInput.value = '';
            }
        });
    </script>
    @endpush
@endsection

