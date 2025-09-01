    class ServiceSlider {
    constructor() {
        this.currentSlide = 0;
        this.totalCards = 6;
        this.slider = document.getElementById('servicesSlider');
        this.prevBtn = document.getElementById('prevBtn');
        this.nextBtn = document.getElementById('nextBtn');
        this.dots = document.querySelectorAll('.dot');
        this.counter = document.getElementById('slideCounter');
        
        // Autoplay settings
        this.autoplayInterval = null;
        this.autoplayDelay = 2000; // 2 seconds
        this.isAutoplayPaused = false;
        
        this.init();
    }

    init() {
        this.prevBtn.addEventListener('click', () => this.prevSlide());
        this.nextBtn.addEventListener('click', () => this.nextSlide());
        this.calculateSlides();
        this.updateSlider();
        this.updateDots();
        this.startAutoplay();
        this.setupAutoplayControls();
    }

    calculateSlides() {
        const cardsPerSlide = this.getCardsPerSlide();
        this.totalSlides = this.totalCards - cardsPerSlide + 1;
    }

    updateSlider() {
        const cardsPerSlide = this.getCardsPerSlide();
        let translateX = 0;
        
        if (window.innerWidth <= 768) {
            translateX = this.currentSlide * 100;
        } else if (window.innerWidth <= 1024) {
            translateX = this.currentSlide * 50;
        } else {
            translateX = this.currentSlide * 33.333;
        }
        
        this.slider.style.transform = `translateX(-${translateX}%)`;
        
        this.dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === this.currentSlide);
        });
        
        if (this.counter) {
            this.counter.textContent = `${this.currentSlide + 1} / ${this.totalSlides}`;
        }
        
        this.prevBtn.disabled = this.currentSlide === 0;
        this.nextBtn.disabled = this.currentSlide === this.totalSlides - 1;
    }

    getCardsPerSlide() {
        if (window.innerWidth <= 768) return 1;
        if (window.innerWidth <= 1024) return 2;
        return 3;
    }

    prevSlide() {
        this.pauseAutoplay();
        if (this.currentSlide > 0) {
            this.currentSlide--;
            this.updateSlider();
        }
        this.resumeAutoplayAfterDelay();
    }

    nextSlide() {
        this.pauseAutoplay();
        if (this.currentSlide < this.totalSlides - 1) {
            this.currentSlide++;
        } else {
            // Loop back to the beginning
            this.currentSlide = 0;
        }
        this.updateSlider();
        this.resumeAutoplayAfterDelay();
    }

    goToSlide(slideIndex) {
        this.pauseAutoplay();
        if (slideIndex >= 0 && slideIndex < this.totalSlides) {
            this.currentSlide = slideIndex;
            this.updateSlider();
        }
        this.resumeAutoplayAfterDelay();
    }

    // Autoplay methods
    startAutoplay() {
        if (this.autoplayInterval) {
            clearInterval(this.autoplayInterval);
        }
        
        this.autoplayInterval = setInterval(() => {
            if (!this.isAutoplayPaused) {
                this.autoSlide();
            }
        }, this.autoplayDelay);
    }

    autoSlide() {
        if (this.currentSlide < this.totalSlides - 1) {
            this.currentSlide++;
        } else {
            this.currentSlide = 0; // Loop back to beginning
        }
        this.updateSlider();
    }

    pauseAutoplay() {
        this.isAutoplayPaused = true;
    }

    resumeAutoplay() {
        this.isAutoplayPaused = false;
    }

    resumeAutoplayAfterDelay() {
        // Resume autoplay after 5 seconds of no user interaction
        setTimeout(() => {
            this.resumeAutoplay();
        }, 5000);
    }

    stopAutoplay() {
        if (this.autoplayInterval) {
            clearInterval(this.autoplayInterval);
            this.autoplayInterval = null;
        }
    }

    setupAutoplayControls() {
        const sliderWrapper = document.querySelector('.services-slider-wrapper');
        const sliderControls = document.querySelector('.slider-controls');
        
        // Pause on hover over slider
        if (sliderWrapper) {
            sliderWrapper.addEventListener('mouseenter', () => this.pauseAutoplay());
            sliderWrapper.addEventListener('mouseleave', () => this.resumeAutoplay());
        }
        
        // Pause on hover over controls
        if (sliderControls) {
            sliderControls.addEventListener('mouseenter', () => this.pauseAutoplay());
            sliderControls.addEventListener('mouseleave', () => this.resumeAutoplay());
        }
        
        // Pause when tab is not visible
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.pauseAutoplay();
            } else {
                this.resumeAutoplay();
            }
        });
        
        // Pause on focus (accessibility)
        document.addEventListener('focusin', (e) => {
            if (sliderWrapper && sliderWrapper.contains(e.target)) {
                this.pauseAutoplay();
            }
        });
        
        document.addEventListener('focusout', (e) => {
            if (sliderWrapper && !sliderWrapper.contains(e.relatedTarget)) {
                this.resumeAutoplayAfterDelay();
            }
        });
    }

    updateDots() {
        const dotsContainer = document.getElementById('sliderDots');
        if (!dotsContainer) return;
        
        dotsContainer.innerHTML = '';
        
        for (let i = 0; i < this.totalSlides; i++) {
            const dot = document.createElement('span');
            dot.className = 'dot';
            if (i === this.currentSlide) dot.classList.add('active');
            dot.onclick = () => goToSlide(i);
            dotsContainer.appendChild(dot);
        }
        
        this.dots = document.querySelectorAll('.dot');
    }

    // Method to handle responsive changes
    handleResize() {
        const oldTotalSlides = this.totalSlides;
        this.calculateSlides();
        
        if (this.currentSlide >= this.totalSlides) {
            this.currentSlide = this.totalSlides - 1;
        }
        
        if (oldTotalSlides !== this.totalSlides) {
            this.updateDots();
        }
        
        this.updateSlider();
    }
}

    // Global function for dot navigation
    function goToSlide(slideIndex) {
        if (slider) {
            slider.goToSlide(slideIndex);
        }
    }
    
    // Initialize slider when DOM is loaded
    let slider;
    document.addEventListener('DOMContentLoaded', function() {
        slider = new ServiceSlider();
    });
    
    // Handle responsive layout changes
    function handleResize() {
        if (!slider) return;
        slider.handleResize();
    }
    
    // Debounce resize for better performance
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(handleResize, 100);
    });
    
    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        if (slider) {
            slider.stopAutoplay();
        }
    });