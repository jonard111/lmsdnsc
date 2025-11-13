<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DNSC Library Management System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header-nav sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white-blur">
            <div class="container">
                <!-- Logo -->
                <a class="navbar-brand d-flex align-items-center" href="#home">
                    <div class="logo-icon m-3">
                        <img src="{{ asset('images/dnsc_logo.png') }}" alt="" width="70px">
                    </div>
                    <div>
                        <h1 class="logo-title mb-0">DNSC LibraryMS</h1>
                        <small class="logo-subtitle text-muted">Digital Library System</small>
                    </div>
                </a>
                
                <!-- Mobile Toggle -->
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <i class="bi bi-list"></i>
                </button>
                
                <!-- Navigation -->
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#features">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#announcements">
                                <i class="bi me-1"></i> Announcements
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- CTA Button -->
                <a href="{{ route('register') }}">
                    <button class="btn btn-gradient-green rounded-pill px-4">
                        Access Library Now
                    </button>
                </a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="hero-bg-pattern"></div>
        <div class="container">
            <div class="row align-items-center min-vh-100 py-5">
                <div class="col-lg-6 order-2 order-lg-1">
                    <div class="hero-content animate-fade-in">
                        <div class="hero-badge mb-4">
                            <div class="status-dot"></div>
                            <span>Now Live • DNSC Digital Library</span>
                        </div>
                        
                        <h1 class="hero-title mb-4">
                            Modern Library
                            <span class="text-gradient">Management</span>
                            <span class="d-block">System</span>
                        </h1>
                        
                        <p class="hero-description mb-5">
                            Transform your library experience with our comprehensive digital platform. 
                            Manage books, access e-resources, and streamline operations with cutting-edge technology.
                        </p>
                        
                        <br><br><br>
                        
                        <div class="hero-stats row pt-4">
                            <div class="col-4 text-center text-lg-start">
                                <div class="stat-number">10,000+</div>
                                <div class="stat-label">Digital Books</div>
                            </div>
                            <div class="col-4 text-center text-lg-start">
                                <div class="stat-number">5,000+</div>
                                <div class="stat-label">Active Students</div>
                            </div>
                            <div class="col-4 text-center text-lg-start">
                                <div class="stat-number">99.9%</div>
                                <div class="stat-label">Uptime</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6 order-1 order-lg-2 mb-5 mb-lg-0">
                    <div class="hero-image-container">
                        <div class="hero-image-bg"></div>
                        <div class="hero-image">
                            <img src="https://images.unsplash.com/photo-1674653760708-f521366e5cde?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb2Rlcm4lMjBsaWJyYXJ5JTIwaW50ZXJpb3IlMjBib29rc3xlbnwxfHx8fDE3NTg4NTgzMjd8MA&ixlib=rb-4.1.0&q=80&w=1080&utm_source=figma&utm_medium=referral" 
                                 alt="Modern library interior" class="img-fluid">
                            
                            <div class="floating-stat floating-stat-1">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon me-3">
                                        <i class="bi bi-book text-success"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Available Now</div>
                                        <small class="text-muted">2,847 Books</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="floating-stat floating-stat-2">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon me-3">
                                        <div class="online-indicator">
                                            <div class="online-dot"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Online Users</div>
                                        <small class="text-muted">1,245 Active</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Announcements Section -->
    <section id="announcements" class="announcements-section py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-badge mb-3">
                    <i class="bi bi-megaphone text-success me-2"></i>
                    <span>Latest Updates</span>
                </div>
                <h2 class="section-title mb-3">
                    Library <span class="text-gradient">Announcements</span>
                </h2>
                <p class="text-muted">Stay updated with the latest events, news, and important notices from DNSC Library.</p>
            </div>

            <div class="row g-4">
                @forelse($announcements ?? [] as $announcement)
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card feature-card-{{ $announcement->type ?? 'blue' }} h-100">
                        <div class="feature-header">
                            <div class="feature-icon feature-icon-{{ $announcement->type ?? 'blue' }}">
                                <i class="bi bi-{{ $announcement->type === 'upcoming' ? 'calendar-event' : ($announcement->type === 'new' ? 'book-half' : 'exclamation-triangle') }}"></i>
                            </div>
                            <span class="badge bg-light text-dark">{{ ucfirst($announcement->type ?? 'General') }}</span>
                        </div>
                        <div class="feature-content">
                            <h3 class="feature-title">{{ $announcement->title }}</h3>
                            <p class="feature-description">{{ Str::limit($announcement->content, 150) }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No announcements available at the moment.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-badge mb-4">
                    <i class="bi bi-lightning text-success me-2"></i>
                    <span>Powerful Features</span>
                </div>
                
                <h2 class="section-title mb-4">
                    Everything You Need for
                    <span class="text-gradient d-block">Modern Library Management</span>
                </h2>
                
                <p class="section-description">
                    Our comprehensive platform combines traditional library services with cutting-edge 
                    digital tools to create the perfect learning environment.
                </p>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-lg-6">
                    <div class="feature-card feature-card-blue h-100">
                        <div class="feature-header">
                            <div class="feature-icon feature-icon-blue">
                                <i class="bi bi-book"></i>
                            </div>
                            <span class="badge bg-light text-dark">Core Feature</span>
                        </div>
                        <div class="feature-content">
                            <h3 class="feature-title">Book Management</h3>
                            <p class="feature-description">
                                Comprehensive catalog management with real-time availability tracking, 
                                automated check-in/out, and inventory control.
                            </p>
                            <div class="feature-benefits">
                                <span class="benefit-tag">Real-time tracking</span>
                                <span class="benefit-tag">Automated workflows</span>
                                <span class="benefit-tag">Inventory alerts</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="feature-card feature-card-green h-100">
                        <div class="feature-header">
                            <div class="feature-icon feature-icon-green">
                                <i class="bi bi-tablet"></i>
                            </div>
                            <span class="badge bg-light text-dark">Core Feature</span>
                        </div>
                        <div class="feature-content">
                            <h3 class="feature-title">E-Book Access</h3>
                            <p class="feature-description">
                                Digital library with thousands of e-books, journals, and research papers 
                                accessible 24/7 from any device.
                            </p>
                            <div class="feature-benefits">
                                <span class="benefit-tag">24/7 access</span>
                                <span class="benefit-tag">Multi-device sync</span>
                                <span class="benefit-tag">Offline reading</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer bg-dark text-white">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="footer-brand mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="logo-icon m-3">
                                <img src="{{ asset('images/dnsc_logo.png') }}" alt="" width="60px">
                            </div>
                            <div>
                                <h3 class="mb-0">DNSC LibraryMS</h3>
                                <small class="text-muted">Digital Library Management System</small>
                            </div>
                        </div>
                        
                        <p class="text-muted mb-4">
                            Transforming traditional library services through innovative technology, 
                            providing seamless access to knowledge and resources for the DNSC community.
                        </p>
                        
                        <div class="contact-info">
                            <div class="contact-item mb-2">
                                <i class="bi bi-geo-alt text-success me-2"></i>
                                <span>Davao del Norte State College, New Visayas, Panabo City</span>
                            </div>
                            <div class="contact-item mb-2">
                                <i class="bi bi-telephone text-success me-2"></i>
                                <span>+63 84 628 1742</span>
                            </div>
                            <div class="contact-item mb-2">
                                <i class="bi bi-envelope text-success me-2"></i>
                                <span>library@dnsc.edu.ph</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="copyright border-top border-secondary mt-5">
                <div class="container py-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <p class="text-muted mb-0">© 2024 Davao del Norte State College. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


