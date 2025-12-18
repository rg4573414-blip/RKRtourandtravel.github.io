
        document.addEventListener('DOMContentLoaded', function() {
            const onlineBtn = document.getElementById('online-btn');
            const offlineBtn = document.getElementById('offline-btn');
            const onlineFields = document.querySelectorAll('#online-fields');
            const offlineInfo = document.getElementById('offline-info');
            const submitBtn = document.getElementById('submit-btn');
            const bookingForm = document.getElementById('booking-form');
            
            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date').setAttribute('min', today);
            
            // Online booking button click
            onlineBtn.addEventListener('click', function() {
                onlineBtn.classList.add('active');
                offlineBtn.classList.remove('active');
                
                // Show online fields
                onlineFields.forEach(field => {
                    field.style.display = 'block';
                });
                
                // Hide offline info
                offlineInfo.classList.add('hidden');
                
                // Change button text
                submitBtn.textContent = 'Book Now';
            });
            
            // Offline booking button click
            offlineBtn.addEventListener('click', function() {
                offlineBtn.classList.add('active');
                onlineBtn.classList.remove('active');
                
                // Hide online fields
                onlineFields.forEach(field => {
                    field.style.display = 'none';
                });
                
                // Show offline info
                offlineInfo.classList.remove('hidden');
                
                // Change button text
                submitBtn.textContent = 'Get Directions';
            });
            
            // Form submission
            bookingForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                if (onlineBtn.classList.contains('active')) {
                    // Online booking submission
                    const destination = document.getElementById('destination').value;
                    const date = document.getElementById('date').value;
                    const people = document.getElementById('people').value;
                    const name = document.getElementById('name').value;
                    const email = document.getElementById('email').value;
                    const phone = document.getElementById('phone').value;
                    
                    if (!destination || !date || !people || !name || !email || !phone) {
                        alert('Please fill in all required fields for online booking.');
                        return;
                    }
                    
                    // In a real application, you would send this data to a server
                    alert(Thank you ${name}! Your booking for ${people} people to ${destination} on ${date} has been received. We will contact you at ${email} or ${phone} to confirm.);
                    
                    // Reset form
                    bookingForm.reset();
                } else {
                    // Offline booking - redirect to maps or show address
                    alert('Please visit our office at: 123 Travel Street, City Center. We look forward to assisting you with your booking!');
                }
            });
        });
    