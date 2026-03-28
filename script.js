document.addEventListener('DOMContentLoaded', function() {
    // Auto-fill room type when clicking on room cards
    const roomCards = document.querySelectorAll('.room-card');
    const roomTypeSelect = document.getElementById('roomtype');
    
    roomCards.forEach(card => {
        card.addEventListener('click', function() {
            const roomType = this.getAttribute('data-room');
            roomTypeSelect.value = roomType;
            
            // Add visual feedback
            roomCards.forEach(c => c.style.transform = 'translateY(0)');
            this.style.transform = 'translateY(-5px)';
            
            // Scroll to form
            document.querySelector('.booking-form').scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
    
    // Date validation - checkout must be after checkin
    const checkin = document.getElementById('checkin');
    const checkout = document.getElementById('checkout');
    
    checkin.addEventListener('change', function() {
        checkout.min = this.value;
        
        if (new Date(checkout.value) < new Date(this.value)) {
            checkout.value = this.value;
        }
    });
    
    // Form submission animation
    const form = document.getElementById('bookingForm');
    
    form.addEventListener('submit', function(e) {
        const btn = this.querySelector('.btn-submit');
        btn.innerHTML = 'Processing <i class="fas fa-spinner fa-spin"></i>';
        btn.disabled = true;
    });
    
    // Heartbeat animation for the heart icon
    const heartIcon = document.querySelector('.btn-submit .fa-heart');
    
    setInterval(() => {
        heartIcon.style.transform = 'scale(1.2)';
        setTimeout(() => {
            heartIcon.style.transform = 'scale(1)';
        }, 300);
    }, 2000);
});