PRD & Alur Proyek: Aplikasi Daftar Tugas
Latihan Laravel 13 berdua
PRD
Tujuan: membantu pengguna mencatat dan memantau tugas, sekaligus latihan Laravel dan Git berdua.
Pengguna: pelajar atau mahasiswa.
Fitur utama:
• Menambah tugas (judul, deskripsi, tenggat).
• Melihat daftar tugas.
• Mengedit dan menghapus tugas.
• Menandai tugas selesai.
Belum dibuat di versi pertama: login, notifikasi, aplikasi HP.
Data (tabel tasks): id, title, description, due_date, is_done, created_at, updated_at.
Selesai jika: semua fitur jalan, judul kosong ditolak, dan data tetap ada setelah halaman di-refresh.
Roadmap
Ini yang perlu dibuat. Centang setiap selesai.
[ ] Fitur edit tugas
[ ] Fitur hapus tugas
[ ] Fitur tandai tugas selesai
[ ] Desain halaman daftar, tambah, dan edit
Roadmap Lanjutan (Versi 2)
Kerjakan berurutan dari Tahap 1. Satu tahap = satu commit dan push. Tiap tahap memperkenalkan konsep Laravel baru, tulisan dalam kurung adalah kata kunci yang bisa dicari di dokumentasi.
Tahap 1: Pemantapan dasar
[ ] Pesan sukses setelah tambah, edit, dan hapus (flash message, session)
[ ] Konfirmasi sebelum menghapus tugas
[ ] Halaman detail satu tugas (route show)
[ ] Urutkan tugas berdasarkan tenggat terdekat (orderBy)
[ ] Tampilkan penanda untuk tugas yang lewat tenggat
[ ] Pesan error validasi dalam bahasa Indonesia (messages di validasi)
Tahap 2: Mengelola daftar
[ ] Pencarian tugas berdasarkan judul (query string, where like)
[ ] Filter: semua, belum selesai, selesai
[ ] Pagination, 10 tugas per halaman (paginate)
[ ] Rapikan kode berulang dengan layout Blade dan komponen (@extends, <x-...>)
Tahap 3: Database lebih dalam
[ ] Tambah kolom prioritas (rendah, sedang, tinggi) lewat migration baru
[ ] Tabel kategori dan relasinya dengan tugas (belongsTo, hasMany)
[ ] Filter tugas berdasarkan kategori
[ ] Seeder dan factory untuk data contoh (db:seed)
Tahap 4: Pengguna
[ ] Login dan registrasi memakai starter kit resmi Laravel
[ ] Setiap tugas dimiliki satu pengguna (relasi user_id)
[ ] Pengguna hanya bisa melihat dan mengubah tugasnya sendiri (middleware auth, policy)
Tahap 5: Kualitas
[ ] Tes otomatis untuk tambah, edit, dan hapus tugas (feature test, Pest atau PHPUnit)
[ ] Tes bahwa judul kosong ditolak
[ ] Ekspor daftar tugas ke CSV
[ ] Menyiapkan proyek untuk deploy (.env produksi, php artisan optimize)
Tantangan bebas
[ ] Pengingat tugas yang hampir jatuh tempo (command Artisan dan scheduler)
[ ] Statistik sederhana: jumlah tugas selesai dan belum
[ ] Mode gelap di tampilan