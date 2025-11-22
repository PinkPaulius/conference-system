// import './bootstrap'; // not needed for this assignment

import 'bootstrap';
import Swal from 'sweetalert2';

window.Swal = Swal;

document.addEventListener('DOMContentLoaded', () => {
    // Confirm delete for any form with data-delete="true"
    document.querySelectorAll('form[data-delete="true"]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            Swal.fire({
                title: form.dataset.title || 'Ar tikrai?',
                text: form.dataset.text || 'Šio veiksmo atšaukti negalėsite.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Taip, trinti',
                cancelButtonText: 'Atšaukti'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });

    // Show success flash message if present (we'll add it in the layout later)
    const flash = document.querySelector('meta[name="flash-message"]');
    if (flash && flash.content) {
        Swal.fire({
            icon: 'success',
            title: flash.content,
            timer: 1800,
            showConfirmButton: false,
        });
    }
});
