// Photo slider functionality
let currentSlide = 0;
const totalSlides = 3;

function showSlide(index) {
    const container = document.getElementById('slidesContainer');
    const translateX = -index * 33.333;
    container.style.transform = `translateX(${translateX}%)`;
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    showSlide(currentSlide);
}

// Auto-slide every 4 seconds
setInterval(nextSlide, 4000);

// Initialize slider
document.addEventListener('DOMContentLoaded', function() {
    showSlide(0);
});

// Smooth scrolling function
function scrollToLeaders() {
    document.getElementById('leaders').scrollIntoView({
        behavior: 'smooth'
    });
}

// Toggle mobile menu
function toggleMenu() {
    const navMenu = document.getElementById('navMenu');
    navMenu.classList.toggle('active');
}

// Open appointment modal
function openAppointment(position, leaderName) {
    document.getElementById('leaderPosition').value = position;
    document.getElementById('leaderName').value = leaderName;
    document.getElementById('appointmentModal').style.display = 'block';
    
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date').min = today;
    
    // Clear previous form data
    document.getElementById('appointmentForm').reset();
    document.getElementById('leaderPosition').value = position;
    document.getElementById('leaderName').value = leaderName;
    clearErrors();
}

// Close modal function
function closeModal() {
    document.getElementById('appointmentModal').style.display = 'none';
    clearErrors();
}

// Clear error messages
function clearErrors() {
    const errors = document.querySelectorAll('.error');
    errors.forEach(error => error.textContent = '');
}

// Validate form
function validateForm() {
    clearErrors();
    let isValid = true;
    
    const name = document.getElementById('clientName').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const date = document.getElementById('date').value;
    const time = document.getElementById('time').value;
    const purpose = document.getElementById('purpose').value.trim();
    
    // Name validation
    if (name.length < 2) {
        document.getElementById('nameError').textContent = 'Name must be at least 2 characters';
        isValid = false;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        document.getElementById('emailError').textContent = 'Please enter a valid email address';
        isValid = false;
    }
    
    // Phone validation
    if (phone.length < 10) {
        document.getElementById('phoneError').textContent = 'Phone number must be at least 10 digits';
        isValid = false;
    }
    
    // Date validation
    if (!date) {
        document.getElementById('dateError').textContent = 'Please select a date';
        isValid = false;
    }
    
    // Time validation
    if (!time) {
        document.getElementById('timeError').textContent = 'Please select a time';
        isValid = false;
    }
    
    // Purpose validation
    if (purpose.length < 10) {
        document.getElementById('purposeError').textContent = 'Purpose must be at least 10 characters';
        isValid = false;
    }
    
    return isValid;
}

// Form submission handler - FIXED
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('appointmentForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.querySelector('.submit-btn');
            submitBtn.textContent = 'Submitting...';
            submitBtn.disabled = true;
            
            // Create form data
            const formData = new FormData();
            formData.append('client_name', document.getElementById('clientName').value);
            formData.append('email', document.getElementById('email').value);
            formData.append('phone', document.getElementById('phone').value);
            formData.append('leader', document.getElementById('leaderName').value);
            formData.append('position', document.getElementById('leaderPosition').value);
            formData.append('date', document.getElementById('date').value);
            formData.append('time', document.getElementById('time').value);
            formData.append('purpose', document.getElementById('purpose').value);
            
            // Submit to server
            fetch('process_appointment.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Appointment submitted successfully!');
                    closeModal();
                    form.reset();
                } else {
                    alert('❌ Error: ' + data.message);
                }
            })
            .catch(error => {
                alert('❌ Submission failed. Please try again.');
            })
            .finally(() => {
                submitBtn.textContent = 'Submit Appointment Request';
                submitBtn.disabled = false;
            });
        });
    }
});

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('appointmentModal');
    if (event.target === modal) {
        closeModal();
    }
}












