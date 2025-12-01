// Welcome page JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    // Create additional floating particles dynamically
    const particles = document.querySelector('.particles');
    
    if (particles) {
        for(let i = 0; i < 10; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.width = (Math.random() * 20 + 10) + 'px';
            particle.style.height = particle.style.width;
            particle.style.animationDelay = Math.random() * 20 + 's';
            particles.appendChild(particle);
        }
    }

    // Add enhanced hover effect to feature cards
    const featureCards = document.querySelectorAll('.feature-card');
    featureCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
            this.style.transition = 'all 0.15s ease-in-out';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Add smooth scroll effect for navigation
    const navLinks = document.querySelectorAll('.nav-links a');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Add ripple effect
            const ripple = document.createElement('span');
            ripple.style.position = 'absolute';
            ripple.style.borderRadius = '50%';
            ripple.style.background = 'rgba(25, 135, 84, 0.3)';
            ripple.style.transform = 'scale(0)';
            ripple.style.animation = 'ripple 0.4s linear';
            ripple.style.left = '50%';
            ripple.style.top = '50%';
            ripple.style.marginLeft = '-8px';
            ripple.style.marginTop = '-8px';
            ripple.style.width = '16px';
            ripple.style.height = '16px';
            
            this.style.position = 'relative';
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 400);
        });
    });

    // Add loading animation for login buttons
    const loginButtons = document.querySelectorAll('.btn-login');
    loginButtons.forEach(button => {
        const originalText = button.innerHTML;
        
        button.addEventListener('click', function(e) {
            // Add loading state
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';
            this.style.pointerEvents = 'none';
            
            // Restore after a short delay (for visual feedback)
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.pointerEvents = 'auto';
            }, 800);
        });
    });

    // Add parallax effect to particles based on mouse movement
    document.addEventListener('mousemove', function(e) {
        const particles = document.querySelectorAll('.particle');
        
        particles.forEach((particle, index) => {
            const speed = (index % 3 + 1) * 0.02;
            const x = (e.clientX * speed);
            const y = (e.clientY * speed);
            
            particle.style.transform += ` translate(${x}px, ${y}px)`;
        });
    });

    // Add intersection observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
            }
        });
    }, observerOptions);

    // Observe feature cards for scroll animations
    featureCards.forEach(card => {
        observer.observe(card);
    });
});

// Add CSS for ripple animation
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(3);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
