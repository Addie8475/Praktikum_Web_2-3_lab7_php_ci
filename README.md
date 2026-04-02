# Praktikum Web 2 Semester 4 - Praktikum 3

## View Layout dan View Cell

### 1. Apa manfaat utama dari penggunaan View Layout dalam pengembangan aplikasi? 

Berdasarkan konsep di modulmu , View Layout itu seperti “template utama” untuk semua halaman.

Intinya:

View Layout = kerangka utama tampilan (header, navbar, footer, dll) yang dipakai berulang.

Manfaat utamanya:

✅ 1. Menghindari duplikasi kode
Kamu gak perlu nulis header/footer di setiap file view. Cukup sekali di layout.

✅ 2. Konsistensi tampilan
Semua halaman otomatis punya struktur yang sama (UI jadi rapi dan profesional).

✅ 3. Lebih mudah maintenance
Kalau mau ubah navbar atau footer → cukup edit 1 file layout, semua halaman ikut berubah.

✅ 4. Struktur kode lebih bersih (clean code)
View jadi fokus ke konten saja, bukan struktur HTML penuh.

✅ 5. Mendukung modular development
Cocok banget buat aplikasi besar atau tim—setiap bagian bisa dikerjakan terpisah.

💡 Analoginya:
Layout itu seperti template PowerPoint, sedangkan view itu isi slide-nya.

### 2. Jelaskan perbedaan antara View Cell dan View biasa.

Ini bagian yang sering bikin bingung, tapi sebenarnya simpel kalau kamu lihat dari fungsi.

🔹 View Biasa

Ciri-ciri:

Dipanggil langsung dari controller

Menampilkan halaman utama

Biasanya berisi konten utama (home, about, dll)

Fungsi:
➡️ Menampilkan halaman secara utuh

🔹 View Cell

Menurut modul :
View Cell digunakan untuk komponen UI yang bisa digunakan ulang.

Ciri-ciri:

Dipanggil di dalam view (bukan controller)

Berbasis class (OOP)

Bisa ambil data sendiri dari model

Cocok untuk bagian kecil seperti sidebar, widget, dll

Fungsi:
➡️ Menampilkan komponen kecil reusable (misalnya: artikel terbaru)
