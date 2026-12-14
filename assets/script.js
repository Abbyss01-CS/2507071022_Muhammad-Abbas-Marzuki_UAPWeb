// Konfirmasi sebelum menghapus data
document.querySelectorAll('.btn-hapus').forEach(function (tombol) {
    tombol.addEventListener('click', function (e) {
        if (!confirm('Yakin ingin menghapus data peserta ini?')) {
            e.preventDefault();
        }
    });
});
