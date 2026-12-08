{{-- Skrip formulir untuk semua halaman (dipanggil di layouts/app dan layouts/auth) --}}
<script>
    // Tombol kirim langsung berubah jadi "Memproses..." supaya terlihat sudah ditekan
    // dan tidak ditekan dua kali. Formulir yang dibatalkan lewat confirm() dilewati.
    document.addEventListener('submit', function (event) {
        const tombol = event.submitter || event.target.querySelector('button[type=submit]');

        if (event.defaultPrevented || ! tombol) {
            return;
        }

        tombol.disabled = true;
        tombol.textContent = 'Memproses...';
    });

    // Foto dari ponsel (bisa 3–5 MB) dikecilkan dulu di browser: sisi terpanjang 1600 px, JPEG.
    // Hasilnya menggantikan isi input, jadi yang diunggah foto kecil. Kalau gagal, foto asli dipakai.
    async function kecilkanFoto(input) {
        const file = input.files[0];

        // foto di bawah 1 MB sudah cukup kecil
        if (! file || ! ['image/jpeg', 'image/png'].includes(file.type) || file.size <= 1024 * 1024) {
            return file;
        }

        const tombol = input.form.querySelector('button[type=submit]');
        tombol.disabled = true; // belum bisa dikirim sebelum foto selesai dikecilkan

        try {
            const gambar = await createImageBitmap(file, { imageOrientation: 'from-image' });
            const skala = Math.min(1, 1600 / Math.max(gambar.width, gambar.height));

            const kanvas = document.createElement('canvas');
            kanvas.width = Math.round(gambar.width * skala);
            kanvas.height = Math.round(gambar.height * skala);

            const kuas = kanvas.getContext('2d');
            kuas.fillStyle = '#fff'; // latar putih untuk PNG transparan
            kuas.fillRect(0, 0, kanvas.width, kanvas.height);
            kuas.drawImage(gambar, 0, 0, kanvas.width, kanvas.height);

            const hasil = await new Promise(function (selesai) {
                kanvas.toBlob(selesai, 'image/jpeg', 0.8);
            });

            if (! hasil || hasil.size >= file.size) {
                return file;
            }

            const fotoKecil = new File([hasil], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' });
            const daftar = new DataTransfer();
            daftar.items.add(fotoKecil);
            input.files = daftar.files;

            return fotoKecil;
        } catch (galat) {
            return file;
        } finally {
            tombol.disabled = false;
        }
    }
</script>
