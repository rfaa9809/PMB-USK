import './bootstrap';
import Swal from 'sweetalert2';

window.Swal = Swal;

// Auto-hide alert after 3 seconds
window.addEventListener('DOMContentLoaded', (event) => {
    const alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    }
});