@extends('layouts.app')

@section('content')
<style>
    /* Hero Section Styles */
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 100px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.3);
        z-index: 1;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
        animation: fadeInUp 1s ease-out;
    }
    
    .hero-title {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 2.5rem;
        opacity: 0.9;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .cta-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-cta {
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .btn-primary-cta {
        background: #fff;
        color: #667eea;
    }
    
    .btn-primary-cta:hover {
        background: transparent;
        color: #fff;
        border-color: #fff;
        transform: translateY(-2px);
    }
    
    .btn-secondary-cta {
        background: transparent;
        color: #fff;
        border-color: #fff;
    }
    
    .btn-secondary-cta:hover {
        background: #fff;
        color: #667eea;
        transform: translateY(-2px);
    }

    /* Gallery Styles */
    .gallery-section {
        padding: 80px 0;
        background: #f8f9fa;
    }
    
    .section-title {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 3rem;
        position: relative;
    }
    
    .section-title::after {
        content: '';
        width: 80px;
        height: 4px;
        background: #667eea;
        display: block;
        margin: 1rem auto;
        border-radius: 2px;
    }
    
    .gallery-item {
        margin-bottom: 2rem;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    
    .gallery-item:hover {
        transform: translateY(-10px);
    }
    
    .gallery-img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .gallery-item:hover .gallery-img {
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }
    
    .gallery-caption {
        text-align: center;
        font-size: 1.1rem;
        font-weight: 600;
        margin-top: 1rem;
        color: #2c3e50;
    }

    /* Quote Section */
    .quote-section {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        padding: 80px 0;
        text-align: center;
    }
    
    .quote-text {
        font-size: 1.8rem;
        font-style: italic;
        margin-bottom: 1.5rem;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    }
    
    .quote-author {
        font-size: 1.2rem;
        opacity: 0.9;
        font-weight: 600;
    }

    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 80px 0;
        text-align: center;
    }
    
    .cta-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1.5rem;
    }
    
    .cta-description {
        font-size: 1.2rem;
        color: #495057;
        margin-bottom: 2.5rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .btn-cta-dark {
        background: #667eea;
        color: #fff;
        border: 2px solid #667eea;
    }
    
    .btn-cta-dark:hover {
        background: #5a67d8;
        border-color: #5a67d8;
        color: #fff;
        transform: translateY(-2px);
    }
    
    .btn-cta-outline {
        background: transparent;
        color: #667eea;
        border: 2px solid #667eea;
    }
    
    .btn-cta-outline:hover {
        background: #667eea;
        color: #fff;
        transform: translateY(-2px);
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .fade-in {
        animation: fadeInUp 0.8s ease-out;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
        }
        
        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        .quote-text {
            font-size: 1.4rem;
        }
    }

    /* Lightbox Modal */
    .lightbox {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.9);
    }
    
    .lightbox-content {
        margin: auto;
        display: block;
        width: 80%;
        max-width: 700px;
        max-height: 80%;
        animation: zoom 0.3s;
    }
    
    .lightbox-close {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #f1f1f1;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }
    
    @keyframes zoom {
        from {transform: scale(0)}
        to {transform: scale(1)}
    }
</style>

{{-- Hero Section --}}
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Selamat Datang Di <br> Laboratorium Ilmu Politik</h1>
            <p class="hero-subtitle">
                Pusat penelitian, publikasi ilmiah, dan pengembangan ilmu politik yang menghasilkan 
                karya berkualitas tinggi untuk kemajuan akademik dan masyarakat
            </p>
            <div class="cta-buttons">
                <a href="#gallery" class="btn-cta btn-primary-cta">Jelajahi Kegiatan</a>
            </div>
        </div>
    </div>
</section>

{{-- Gallery Section --}}
<section id="gallery" class="gallery-section">
    <div class="container">
        <h2 class="section-title fade-in">Galeri Kegiatan</h2>
        
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item" onclick="openLightbox('{{ asset('images/download (1).jpeg') }}')">
                    <img src="{{ asset('images/download (1).jpeg') }}" class="gallery-img" alt="Kegiatan Mengajar">
                    <div class="gallery-caption">Kegiatan Mengajar di Kampus</div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item" onclick="openLightbox('{{ asset('images/download.jpeg') }}')">
                    <img src="{{ asset('images/download.jpeg') }}" class="gallery-img" alt="Seminar Ilmu Politik">
                    <div class="gallery-caption">Seminar Ilmu Politik 2024</div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item" onclick="openLightbox('{{ asset('images/foto.jpg') }}')">
                    <img src="{{ asset('images/foto.jpg') }}" class="gallery-img" alt="Diskusi Kelompok">
                    <div class="gallery-caption">Diskusi Kelompok Mahasiswa</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Quote Section --}}
<section class="quote-section">
    <div class="container">
        <div class="quote-text fade-in">
            "Ilmu politik adalah jembatan antara teori dan praktik dalam memahami dinamika kekuasaan, 
            kebijakan, dan kehidupan bermasyarakat"
        </div>
        <div class="quote-author">
            — Tim Laboratorium Ilmu Politik
        </div>
    </div>
</section>

<section>
{{-- Lightbox Modal --}}
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <img class="lightbox-content" id="lightbox-img">
</div>

<script>
    // Lightbox functionality
    function openLightbox(imageSrc) {
        document.getElementById('lightbox').style.display = 'block';
        document.getElementById('lightbox-img').src = imageSrc;
    }
    
    function closeLightbox() {
        document.getElementById('lightbox').style.display = 'none';
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Fade in animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.fade-in').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.8s ease-out';
        observer.observe(el);
    });
</script>

@endsection