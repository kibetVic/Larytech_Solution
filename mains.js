// main.js
    // Content for each slide (Mission, Vision, Motto, What We Offer)
    const slideContent = [
        {
            title: "🎯 Our Mission",
            text: "To deliver innovative, reliable, and affordable technology solutions that empower businesses, cooperatives, and organizations to achieve digital excellence, operational success, and financial inclusion across Africa."
        },
        {
            title: "👁️ Our Vision",
            text: "To be the leading technology partner in Africa, recognized for transforming organizations through cutting-edge digital solutions, driving productivity, reducing transaction costs, and creating lasting value for our clients and communities."
        },
        {
            title: "⚡ Our Motto",
            text: "\"Innovate. Integrate. Accelerate.\" — We believe in continuous innovation, seamless integration of systems, and accelerating growth for every client we serve, turning challenges into opportunities through technology."
        },
        {
            title: "🚀 What We Offer",
            text: "Comprehensive digital solutions including Custom Software Development, Cloud & DevOps, Data Analytics & AI, Cybersecurity, Enterprise Systems, Mobile Banking Integration, Payment Gateways, and 24/7 Technical Support tailored to your business needs."
        }
    ];
    
    // Get elements
    const slides = document.querySelectorAll('.slide-bg');
    const dots = document.querySelectorAll('.nav-dot');
    const contentTitle = document.getElementById('contentTitle');
    const contentText = document.getElementById('contentText');
    const dynamicContent = document.getElementById('dynamicContent');
    
    let currentSlide = 0;
    const totalSlides = slides.length;
    let slideInterval;
    const intervalTime = 5000; // 5 seconds per slide
    
    // Function to show a specific slide
    function showSlide(index) {
        // Update background images opacity
        slides.forEach((slide, i) => {
            slide.style.opacity = i === index ? '1' : '0';
        });
        
        // Update content with fade effect
        dynamicContent.style.opacity = '0';
        setTimeout(() => {
            contentTitle.textContent = slideContent[index].title;
            contentText.textContent = slideContent[index].text;
            dynamicContent.style.opacity = '1';
        }, 300);
        
        // Update dots
        dots.forEach((dot, i) => {
            if (i === index) {
                dot.style.background = 'white';
                dot.style.transform = 'scale(1.3)';
                dot.style.width = '28px';
                dot.style.borderRadius = '10px';
            } else {
                dot.style.background = 'rgba(255,255,255,0.5)';
                dot.style.transform = 'scale(1)';
                dot.style.width = '12px';
                dot.style.borderRadius = '50%';
            }
        });
        
        currentSlide = index;
    }
    
    // Function to go to next slide
    function nextSlide() {
        let next = (currentSlide + 1) % totalSlides;
        showSlide(next);
    }
    
    // Function to go to specific slide (called by dots)
    function goToSlide(index) {
        // Reset interval when manually clicked
        clearInterval(slideInterval);
        showSlide(index);
        // Restart interval
        slideInterval = setInterval(nextSlide, intervalTime);
    }
    
    // Optional: Pause on hover
    const headerSection = document.querySelector('.animated-header');
    if (headerSection) {
        headerSection.addEventListener('mouseenter', () => {
            clearInterval(slideInterval);
        });
        headerSection.addEventListener('mouseleave', () => {
            slideInterval = setInterval(nextSlide, intervalTime);
        });
    }
    
    // Start slideshow
    showSlide(0);
    slideInterval = setInterval(nextSlide, intervalTime);


// Mobile Menu Toggle
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('navMenu');

if (hamburger) {
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
        
        // Animate hamburger
        const bars = document.querySelectorAll('.bar');
        bars.forEach(bar => bar.classList.toggle('active'));
    });
}

// Close mobile menu when clicking a link
document.querySelectorAll('.nav-menu a').forEach(link => {
    link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        
        const bars = document.querySelectorAll('.bar');
        bars.forEach(bar => bar.classList.remove('active'));
    });
});

// Navbar scroll effect
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 100) {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.backdropFilter = 'blur(10px)';
    } else {
        navbar.style.background = '#ffffff';
        navbar.style.backdropFilter = 'none';
    }
});

// Back to Top Button
const backToTop = document.getElementById('backToTop');

window.addEventListener('scroll', () => {
    if (window.scrollY > 500) {
        backToTop.classList.add('show');
    } else {
        backToTop.classList.remove('show');
    }
});

backToTop.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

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

// Form submission handling
const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(contactForm);
        const data = Object.fromEntries(formData);
        
        // Show success message (you can replace this with actual form submission)
        alert('Thank you for your message! We will get back to you soon.');
        contactForm.reset();
    });
}

// Newsletter form submission
const newsletterForm = document.querySelector('.newsletter-form');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const email = newsletterForm.querySelector('input[type="email"]').value;
        
        if (email) {
            alert('Thank you for subscribing to our newsletter!');
            newsletterForm.reset();
        }
    });
}

// Active link highlighting based on scroll position
const sections = document.querySelectorAll('section');
const navLinks = document.querySelectorAll('.nav-menu a');

window.addEventListener('scroll', () => {
    let current = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        
        if (window.scrollY >= (sectionTop - 200)) {
            current = section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${current}`) {
            link.classList.add('active');
        }
    });
});

// Counter animation for stats
const stats = document.querySelectorAll('.stat-card h3');
let counted = false;

function animateStats() {
    stats.forEach(stat => {
        const target = parseInt(stat.innerText.replace(/[^0-9]/g, ''));
        const suffix = stat.innerText.includes('+') ? '+' : '';
        const prefix = stat.innerText.includes('M') ? 'M' : '';
        
        let current = 0;
        const increment = target / 50; // Divide animation into 50 steps
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                stat.innerText = target + suffix + prefix;
                clearInterval(timer);
            } else {
                stat.innerText = Math.floor(current) + suffix + prefix;
            }
        }, 20);
    });
}

// Trigger animation when stats section is in view
window.addEventListener('scroll', () => {
    const statsSection = document.querySelector('.stats');
    if (statsSection && !counted) {
        const sectionTop = statsSection.offsetTop;
        const sectionHeight = statsSection.clientHeight;
        
        if (window.scrollY > (sectionTop - window.innerHeight + sectionHeight)) {
            animateStats();
            counted = true;
        }
    }
});

// Lazy loading for images
const images = document.querySelectorAll('img[data-src]');
const imageOptions = {
    threshold: 0,
    rootMargin: '0px 0px 50px 0px'
};

function loadImage(image) {
    image.setAttribute('src', image.getAttribute('data-src'));
    image.onload = () => {
        image.removeAttribute('data-src');
    };
}

if (window.IntersectionObserver) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                loadImage(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, imageOptions);

    images.forEach(image => imageObserver.observe(image));
} else {
    // Fallback for older browsers
    images.forEach(image => loadImage(image));
}

// Add animation classes on scroll
const animatedElements = document.querySelectorAll('.service-card, .stat-card, .value-item, .leader-card, .membership-card');

const observerOptions = {
    threshold: 0.2,
    rootMargin: '0px 0px -50px 0px'
};

const elementObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

animatedElements.forEach(element => {
    element.style.opacity = '0';
    element.style.transform = 'translateY(20px)';
    element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    elementObserver.observe(element);
});

// Add hover effect for navigation items
navLinks.forEach(link => {
    link.addEventListener('mouseenter', () => {
        link.style.transform = 'translateY(-2px)';
    });
    
    link.addEventListener('mouseleave', () => {
        link.style.transform = 'translateY(0)';
    });
});

// Preloader
window.addEventListener('load', () => {
    // Remove preloader if exists
    const preloader = document.querySelector('.preloader');
    if (preloader) {
        preloader.style.opacity = '0';
        setTimeout(() => {
            preloader.style.display = 'none';
        }, 500);
    }
});

// Handle responsive behavior
function handleResize() {
    if (window.innerWidth > 768) {
        navMenu.classList.remove('active');
        hamburger.classList.remove('active');
    }
}

window.addEventListener('resize', handleResize);

// Current year for copyright
const yearElement = document.querySelector('.footer-bottom p');
if (yearElement) {
    const currentYear = new Date().getFullYear();
    yearElement.innerHTML = yearElement.innerHTML.replace('2024', currentYear);
}

// Form validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^\+?[\d\s-]{10,}$/;
    return re.test(phone);
}

// Add input validation for forms
const emailInputs = document.querySelectorAll('input[type="email"]');
emailInputs.forEach(input => {
    input.addEventListener('blur', () => {
        if (input.value && !validateEmail(input.value)) {
            input.style.borderColor = '#ff0000';
            input.classList.add('error');
        } else {
            input.style.borderColor = '#ddd';
            input.classList.remove('error');
        }
    });
});

// Phone number validation if needed
const phoneInputs = document.querySelectorAll('input[type="tel"]');
phoneInputs.forEach(input => {
    input.addEventListener('blur', () => {
        if (input.value && !validatePhone(input.value)) {
            input.style.borderColor = '#ff0000';
            input.classList.add('error');
        } else {
            input.style.borderColor = '#ddd';
            input.classList.remove('error');
        }
    });
});

// Add tooltips for important elements
const tooltipElements = document.querySelectorAll('[data-tooltip]');
tooltipElements.forEach(element => {
    element.addEventListener('mouseenter', (e) => {
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip';
        tooltip.textContent = element.getAttribute('data-tooltip');
        tooltip.style.position = 'absolute';
        tooltip.style.background = '#333';
        tooltip.style.color = '#fff';
        tooltip.style.padding = '5px 10px';
        tooltip.style.borderRadius = '5px';
        tooltip.style.fontSize = '14px';
        tooltip.style.zIndex = '1000';
        
        const rect = element.getBoundingClientRect();
        tooltip.style.top = rect.top - 30 + 'px';
        tooltip.style.left = rect.left + 'px';
        
        document.body.appendChild(tooltip);
        
        element.addEventListener('mouseleave', () => {
            tooltip.remove();
        });
    });
});

// FAQ Accordion functionality
const faqItems = document.querySelectorAll('.faq-item');

faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    
    question.addEventListener('click', () => {
        const isActive = item.classList.contains('active');
        
        // Close all other FAQs
        faqItems.forEach(otherItem => {
            if (otherItem !== item) {
                otherItem.classList.remove('active');
            }
        });
        
        // Toggle current FAQ
        item.classList.toggle('active');
    });
});

// Contact form handling
const mainContactForm = document.getElementById('mainContactForm');
if (mainContactForm) {
    mainContactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(mainContactForm);
        const data = Object.fromEntries(formData);
        
        // Show success message
        alert('Thank you for contacting us! We will respond to your inquiry within 24 hours.');
        mainContactForm.reset();
    });
}

// Initialize tooltips if needed
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Smooth scroll to sections when clicking on navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#') {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    });
});


// Modal functions for membership application
function openForm() {
    const modal = document.getElementById('membershipModal');
    modal.style.display = 'block';
    
    // Prevent body scrolling but allow modal scrolling
    document.body.style.overflow = 'hidden';
    
    // Reset form if needed
    const form = document.getElementById('membershipForm');
    if (form) {
        form.reset();
    }
    
    // Focus on first input for accessibility
    setTimeout(() => {
        const firstInput = document.querySelector('#member_name');
        if (firstInput) {
            firstInput.focus();
        }
    }, 100);
}

function closeForm() {
    const modal = document.getElementById('membershipModal');
    modal.style.display = 'none';
    
    // Restore body scrolling
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('membershipModal');
    if (event.target == modal) {
        closeForm();
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modal = document.getElementById('membershipModal');
        if (modal.style.display === 'block') {
            closeForm();
        }
    }
});

// Handle form submission with validation
document.addEventListener('DOMContentLoaded', function() {
    const membershipForm = document.getElementById('membershipForm');
    if (membershipForm) {
        membershipForm.addEventListener('submit', function(e) {
            const consent = document.getElementById('consent');
            const fileInput = document.getElementById('passport');
            const file = fileInput.files[0];
            
            // Validate file (if provided)
            if (file) {
                // Check file size (10MB max)
                if (file.size > 10 * 1024 * 1024) {
                    e.preventDefault();
                    alert('Passport photo must be less than 10MB. Your file is ' + (file.size / (1024 * 1024)).toFixed(2) + 'MB');
                    return false;
                }
                
                // Check file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!validTypes.includes(file.type)) {
                    e.preventDefault();
                    alert('Please upload a valid image file (JPG, JPEG, or PNG)');
                    return false;
                }
            }
            
            // Validate consent
            if (!consent.checked) {
                e.preventDefault();
                alert('Please agree to join HoneyPlus SACCO by checking the consent box');
                return false;
            }
            
            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            submitBtn.disabled = true;
            
            // Form will submit normally
            return true;
        });
    }
});

// Add real-time file validation
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('passport');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const fileHelpText = document.querySelector('.form-text');
            
            // Create or find error message element
            let errorElement = document.getElementById('file-error');
            if (!errorElement) {
                errorElement = document.createElement('div');
                errorElement.id = 'file-error';
                errorElement.style.marginTop = '5px';
                errorElement.style.fontSize = '12px';
                fileInput.parentNode.appendChild(errorElement);
            }
            
            if (file) {
                const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                
                // Clear previous messages
                errorElement.innerHTML = '';
                
                // Check file size (10MB max)
                if (file.size > 10 * 1024 * 1024) {
                    errorElement.style.color = '#ff4444';
                    errorElement.innerHTML = '❌ File too large: ' + fileSizeMB + 'MB (Max: 10MB)';
                    fileInput.value = ''; // Clear the input
                }
                // Check file type
                else if (!validTypes.includes(file.type)) {
                    errorElement.style.color = '#ff4444';
                    errorElement.innerHTML = '❌ Invalid file type. Please upload JPG, JPEG, or PNG';
                    fileInput.value = ''; // Clear the input
                }
                // File is valid
                else {
                    errorElement.style.color = '#4CAF50';
                    errorElement.innerHTML = '✓ Valid file: ' + fileSizeMB + 'MB';
                    
                    // Update help text to show selected file
                    if (fileHelpText) {
                        fileHelpText.style.color = '#4CAF50';
                        fileHelpText.innerHTML = 'Selected: ' + file.name + ' (' + fileSizeMB + 'MB)';
                    }
                }
            } else {
                // Reset help text when no file is selected
                if (fileHelpText) {
                    fileHelpText.style.color = '#666';
                    fileHelpText.innerHTML = 'Accepted formats: JPG, JPEG, PNG (Max size: 10MB)';
                }
                if (errorElement) {
                    errorElement.innerHTML = '';
                }
            }
        });
    }
});

// Add touch event handling for mobile
document.addEventListener('touchstart', function(event) {
    const modal = document.getElementById('membershipModal');
    if (event.target == modal) {
        closeForm();
    }
});
