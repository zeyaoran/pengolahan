// ===== script.js : konfirmasi sebelum form Reset Data dikirim =====
document.addEventListener('DOMContentLoaded', function () {
    // Cari form yang punya atribut data-konfirmasi
    var daftarForm = document.querySelectorAll('form[data-konfirmasi]');
    daftarForm.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            // Tampilkan konfirmasi; jika Batal, form tidak dikirim
            if (!window.confirm(form.getAttribute('data-konfirmasi'))) {
                event.preventDefault();
            }
        });
    });
});
