// Konfirmasi SweetAlert2 sebelum form hapus dikirim
document.querySelectorAll('form.delete').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const result = await Swal.fire({
            icon: 'warning', title: 'Hapus data ini?', text: 'Data yang dihapus tidak bisa dikembalikan.',
            showCancelButton: true, confirmButtonText: 'Ya, Hapus!', cancelButtonText: 'Batal', confirmButtonColor: '#dc3545'
        });
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
// Tombol Lihat: tampilkan detail satu data
document.querySelectorAll('.view').forEach((button) => {
    button.addEventListener('click', () => {
        const box = document.createElement('dl');
        Object.entries(JSON.parse(button.dataset.detail)).forEach(([label, value]) => {
            const dt = document.createElement('dt');
            const dd = document.createElement('dd');
            dt.textContent = label;
            dd.textContent = value;
            box.append(dt, dd);
        });
        Swal.fire({ title: 'Detail data', html: box, confirmButtonText: 'Tutup' });
    });
});
