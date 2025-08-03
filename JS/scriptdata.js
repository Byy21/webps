document.getElementById('calculateButton').addEventListener('click', function() {
    const name = document.getElementById('name').value.trim();
    const nohp = document.getElementById('phone').value.trim();
    const date = document.getElementById('date').value.trim();
    const startTime = document.getElementById('startTime').value;
    const endTime = document.getElementById('endTime').value;

    if (name && phone && date && startTime && endTime) {
        document.querySelectorAll('.booking-item button').forEach(button => {
            button.disabled = false;
            button.classList.add('active');
        });
    } else {
        alert('Silakan lengkapi semua data terlebih dahulu!');
    }
});

document.querySelectorAll('.booking-item button').forEach(button => {
    button.addEventListener('click', function(event) {
        if (button.disabled) {
            event.preventDefault();
            alert('Silakan lengkapi semua data terlebih dahulu!');
        } else {
            document.getElementById('bookingForm').submit();
            window.location.href = 'success.html'; // Redirect to success page
        }
    });
});