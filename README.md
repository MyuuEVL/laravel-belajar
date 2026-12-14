PRD & Alur Proyek: Aplikasi Daftar Tugas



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
 Centang setiap selesai.
[x] Proyek Laravel 13 dibuat dan terhubung ke GitHub
[x] Driver SQLite aktif di Laragon
Fitur tambah dan lihat (kamu)
[x] Model, migration, dan controller Task dibuat
[x] Kolom tabel tasks dan migrate
[x] $fillable di model
[x] Route tasks
[x] index, create, store di controller
[x] View daftar dan tambah tugas
[ ] Coba judul kosong, harus ditolak
[x] Commit dan push
Fitur lanjutan (temanmu)
[ ] Ambil kode terbaru: git pull di folder proyek (kalau belum punya, git clone)
[ ] Siapkan proyek: composer install, lalu php artisan migrate (kalau belum ada .env, dulukan copy .env.example .env dan php artisan key:generate)
[ ] Edit tugas: isi edit dan update di TaskController, buat edit.blade.php, tambah tombol edit
[ ] Hapus tugas: isi destroy, tambah tombol hapus
[ ] Tandai selesai: buat route PATCH dan method yang mengubah is_done
[ ] Commit dan push: git add ., git commit -m "edit, hapus, selesai", git push
Desain tampilan (belum ada, dikerjakan setelah fitur jalan)
[ ] Buat satu layout Blade yang dipakai semua halaman
[ ] Rapikan daftar tugas, form, dan tombol
[ ] Cek tampilan di layar HP
Cek akhir (berdua)
[ ] git pull, lalu coba semua fitur