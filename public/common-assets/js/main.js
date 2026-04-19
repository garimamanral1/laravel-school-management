document.addEventListener('DOMContentLoaded', function() {
    // Navbar scroll effect
    // const navbar = document.querySelector('.navbar');
    // window.addEventListener('scroll', function() {
    //     if (window.scrollY > 50) {
    //         navbar.classList.add('scrolled', 'shadow-sm');
    //     } else {
    //         navbar.classList.remove('scrolled', 'shadow-sm');
    //     }
    // });

    // Reveal animations on scroll
    // const revealElements = document.querySelectorAll('.reveal');
    // const revealObserver = new IntersectionObserver((entries) => {
    //     entries.forEach(entry => {
    //         if (entry.isIntersecting) {
    //             entry.target.classList.add('active');
    //             // Optional: stop observing once revealed
    //             // revealObserver.unobserve(entry.target);
    //         }
    //     });
    // }, {
    //     threshold: 0.15,
    //     rootMargin: '0px 0px -50px 0px'
    // });

    // revealElements.forEach(el => revealObserver.observe(el));

    // Dynamic Product Filtering
    const categoryButtons = document.querySelectorAll('.category-btn');
    const productItems = document.querySelectorAll('.product-item');

    if (categoryButtons.length > 0) {
        categoryButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const category = this.getAttribute('data-category');
                
                // Update button states
                categoryButtons.forEach(b => b.classList.remove('active', 'btn-primary'));
                categoryButtons.forEach(b => b.classList.add('btn-outline-primary'));
                this.classList.add('active', 'btn-primary');
                this.classList.remove('btn-outline-primary');

                // Filter items with animation
                productItems.forEach(item => {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    
                    setTimeout(() => {
                        if (category === 'all' || item.getAttribute('data-category') === category) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, 50);
                        } else {
                            item.style.display = 'none';
                        }
                    }, 300);
                });
            });
        });
    }

    // Add to Cart Interactive Feedback
    const cartBtns = document.querySelectorAll('.add-to-cart');
    cartBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
            this.classList.replace('btn-primary', 'btn-success');
            this.classList.replace('btn-outline-primary', 'btn-success');
            
            // Create a small floating icon animation
            const rect = this.getBoundingClientRect();
            const floatingIcon = document.createElement('i');
            floatingIcon.className = 'fas fa-seedling text-success floating-cart-icon';
            floatingIcon.style.cssText = `
                position: fixed;
                top: ${rect.top}px;
                left: ${rect.left + rect.width/2}px;
                z-index: 9999;
                transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
                pointer-events: none;
            `;
            document.body.appendChild(floatingIcon);

            setTimeout(() => {
                floatingIcon.style.transform = 'translateY(-100px) scale(2)';
                floatingIcon.style.opacity = '0';
            }, 10);

            setTimeout(() => {
                this.innerHTML = originalText;
                this.classList.replace('btn-success', 'btn-primary');
                this.classList.replace('btn-success', 'btn-outline-primary');
                floatingIcon.remove();
            }, 2000);
        });
    });

    // Form validation and attractive feedback
    // const forms = document.querySelectorAll('form');
    // forms.forEach(form => {
    //     form.addEventListener('submit', function(e) {
    //         e.preventDefault();
    //         const btn = this.querySelector('button[type="submit"]');
    //         const originalBtnContent = btn.innerHTML;
            
    //         btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
    //         btn.disabled = true;

    //         setTimeout(() => {
    //             btn.innerHTML = '<i class="fas fa-check me-2"></i>Success!';
    //             btn.classList.replace('btn-primary', 'btn-success');
                
    //             // Show a custom success alert (since we aren't using SweetAlert here, but we can mock it)
    //             alert('Form submitted successfully! We will get back to you soon.');
                
    //             setTimeout(() => {
    //                 btn.innerHTML = originalBtnContent;
    //                 btn.classList.replace('btn-success', 'btn-primary');
    //                 btn.disabled = false;
    //                 form.reset();
    //             }, 2000);
    //         }, 1500);
    //     });
    // });
});
