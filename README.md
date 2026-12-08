> Membuat Folder Buku Tamu di dalam htdocs, kemudian membuat file index.php dengan isian sementara yang digunakan untuk pemeriksaan jika Folder Buku Tamu yang dibuat sudah benar dan dapat dibuka melalui localhost.

> MILESTONE MINGGU 9 
Tujuan dan batas :

Proyek ini bertujuan membuat form Buku Tamu Kampus sederhana yang dapat digunakan untuk menerima tiga informasi dari pengunjung, yaitu nama, email, dan pesan.
Pada tahap minggu 9, pengembangan difokuskan pada pembuatan struktur form menggunakan HTML dan pengaturan tampilan menggunakan CSS.
Aplikasi belum melakukan pemrosesan data menggunakan PHP, belum menggunakan database, dan belum menyediakan layanan pengiriman email.

Struktur berkas :

Berkas    |     Fungsi

index.php   Menampilkan form Buku Tamu.
style.css   Mengatur tampilan dan responsivitas form.

Cara menjalankan :
1.Simpan folder proyek dengan nama buku-tamu di dalam htdocs/pwebdasar/.
2.Pastikan Apache pada XAMPP aktif.
3.Buka browser dan akses: http://localhost/pwebdasar/buku-tamu/

Aturan input :
1.Form mempunyai tiga kolom:

Kolom   |   Atribut dan aturan

Nama      |name="nama", wajib diisi, maksimal 80 karakter.
Email     |name="email", tipe email, maksimal 120 karakter.
Pesan     |name="pesan", wajib diisi, maksimal 500 karakter.

Form menggunakan action="proses.php" dan method="post" sebagai persiapan pengiriman data ke halaman penerima.
Atribut required digunakan untuk mewajibkan pengisian, maxlength untuk membatasi panjang input, sedangkan type="email" membantu memeriksa format email melalui browser.

Hasil uji aktual
Pengujian minggu 9 difokuskan pada struktur form, validasi bawaan browser, hubungan label dengan input, navigasi keyboard, dan responsivitas.

ID       ||Pengujian                    ||Hasil yang diharapkan                          ||Hasil aktual

W9-01    |Nama dikosongkan               |Browser menahan pengiriman                            |ya
W9-02    |Email diisi rani               |Browser menolak format email                          |ya
W9-03    |Label diklik                   |Fokus menuju input yang sesuai                        |ya 
W9-04    |Navigasi menggunakan           |Tab Urutan fokus wajar dan indikator fokus terlihat   |ya
W9-05    |Tampilan pada lebar 360 piksel |Form tidak menyebabkan gulir horizontal               |ya

Catatan pembelajaran dan diagnosis
Atribut name merupakan kunci yang digunakan browser ketika mengirimkan nilai form. Sementara itu, id digunakan untuk mengidentifikasi elemen dan menghubungkannya dengan label melalui atribut for.
Dengan demikian, input yang terlihat di browser belum tentu ikut terkirim apabila tidak memiliki atribut name.
Pada tahap ini, proses.php belum dikembangkan sebagai penerima data. Oleh karena itu, fokus pengujian masih pada form dan validasi bawaan browser.

Luaran sementara :
Form Buku Tamu dengan tiga kolom telah dibuat.
Tampilan form diatur menggunakan CSS.
Atribut pengiriman POST telah disiapkan.
Pengujian validasi browser dan tampilan dilakukan.

> MILESTONE MINGGU 10

Pertahankan bagian identitas, tujuan, dan struktur form dari versi sebelumnya. Perbarui bagian struktur berkas, cara menjalankan, hasil pengujian, dan luaran.

Pembaruan struktur berkas :

Berkas              |Fungsi

index.php           |Menampilkan form Buku Tamu.
style.css           |Mengatur tampilan form.
latihan.php         |Latihan variabel, output, dan percabangan PHP.
proses.php          |Halaman penerima awal untuk pengiriman form.
cek-lingkungan.php  |Memeriksa ketersediaan ekstensi PHP, termasuk mbstring.

Pembaruan cara menjalankan "Aplikasi sekarang menggunakan lingkungan server lokal XAMPP."

Kebutuhan: XAMPP, Apache aktif, PHP 8.2.12.

Akses latihan PHP melalui: http://localhost/pwebdasar/buku-tamu/latihan.php
Akses form melalui: http://localhost/pwebdasar/buku-tamu/index.php
Halaman penerima: http://localhost/pwebdasar/buku-tamu/proses.php

Berkas PHP harus diakses melalui localhost agar diproses oleh server PHP, bukan dibuka langsung sebagai berkas lokal.

Hasil uji aktual - Minggu 10:

ID      |Pengujian              |Hasil yang diharapkan       |Hasil aktual
W10-01  |Jumlah 1, status aktif  |Jumlah pesan: 1; Form siap    |sesuai
W10-02  |Jumlah 3, status aktif  |Jumlah pesan: 3; Form siap    |sesuai
W10-03  |Jumlah 3, status tutup  |Jumlah pesan: 3; Form ditutup |sesuai

Catatan pembelajaran dan diagnosis:
Pada minggu 10, PHP mulai digunakan untuk mempelajari variabel, output menggunakan echo, dan percabangan if-else.
Pengujian memperlihatkan bahwa perubahan nilai variabel dapat memengaruhi hasil percabangan. Ketika status bernilai aktif, kondisi terpenuhi dan pesan Form siap ditampilkan. Ketika status diubah menjadi tutup, kondisi tidak terpenuhi sehingga bagian else dijalankan.
Meletakkan file di dalam htdocs saja belum cukup untuk menjalankan PHP. Apache harus aktif, alamat URL harus benar, dan permintaan harus diproses oleh server.
Pada tahap ini, proses.php baru disiapkan sebagai halaman penerima. Pembacaan data menggunakan $_POST belum menjadi kemampuan yang diselesaikan.

Pemeriksaan lingkungan:

Versi PHP: 8.2.12
Ekstensi mbstring: Tersedia
Apache: Berjalan

Luaran sementara:

PHP berhasil disiapkan pada lingkungan lokal.
Latihan variabel dan percabangan diselesaikan.
Halaman penerima proses.php dibuat.
Lingkungan PHP dan mbstring diperiksa.

> MILESTONE MINGGU 11

Perbarui bagian tujuan, struktur berkas, aturan input, hasil pengujian, dan penjelasan teknis.

Pembaruan tujuan:
Aplikasi sekarang tidak hanya menampilkan form, tetapi juga membaca data yang dikirim pengguna menggunakan metode POST.
Halaman proses.php dikembangkan untuk membaca nama, email, dan pesan, membersihkan spasi di tepi input, serta menampilkan hasil dengan pengamanan output HTML.

Pembaruan aturan input dan pemrosesan. Data form dipasangkan dengan kunci POST sebagai berikut:

Atribut name  |Kunci PHP
nama          $_POST["nama"]
email         $_POST["email"]
pesan         $_POST["pesan"]

Sebelum ditampilkan, data diproses menggunakan:
- is_string() untuk memeriksa bentuk data.
- trim() untuk membuang spasi di awal dan akhir.
- htmlspecialchars() untuk mengamankan output HTML.

Encoding output menggunakan:
ENT_QUOTES | ENT_SUBSTITUTE
dengan karakter encoding UTF-8.

Halaman penerima juga memeriksa metode permintaan. Permintaan selain POST ditolak menggunakan HTTP 405.

Hasil uji aktual - Minggu 11

ID      |Pengujian                                   |Hasil yang diharapkan       |Hasil aktual
W11-01  |Mengirim nama Rani                           |Nama: Rani                    |Tampil
W11-02  |Nama dengan spasi tepi                       |Spasi dihapus setelah trim    |Dihilangkan
W11-03  |Membuka penerima dengan GET                  |HTTP 405                      |Ditolak
W11-04  |Mengubah name menjadi nama_lengkap sementara |Kunci nama tidak ditemukan    |Kosong
W11-05  |Mengirim ketiga kolom                        |Ketiga nilai tampil           |Semua Tampil
W11-06  |Mengirim <b>Halo</b>                         |Tag tampil sebagai teks biasa |Teks biasa
W11-07  |Mengirim pesan dua baris                     |Baris baru tetap dipertahankan |Baris di pertahankan
W11-08  |GET langsung ke proses.php                   |HTTP 405                       |405


Catatan pembelajaran dan diagnosis:

Perbedaan trim() dan htmlspecialchars() terletak pada tujuan penggunaannya.

trim() digunakan untuk membersihkan spasi di awal dan akhir input. Sementara itu, htmlspecialchars() digunakan ketika data akan ditampilkan dalam konteks HTML agar karakter khusus tidak diperlakukan sebagai elemen HTML aktif.
Sebagai contoh, input <b>Halo</b> harus ditampilkan sebagai tulisan biasa. Hal ini menunjukkan bahwa data pengguna tidak langsung dimasukkan ke dalam HTML tanpa proses encoding.
CSS juga menggunakan white-space: pre-wrap pada bagian pesan agar baris baru yang dimasukkan pengguna tetap terlihat.

Pada tahap ini, aplikasi sudah dapat menerima dan menampilkan data. Namun, validasi kelayakan isi secara lengkap masih perlu dikembangkan pada minggu 12.
Setelah pengujian perubahan atribut name, seluruh atribut harus dikembalikan ke kondisi yang benar.

Luaran sementara:
Pembacaan tiga input melalui POST.
Pembersihan spasi menggunakan trim().
Pengamanan output menggunakan htmlspecialchars().
Penolakan metode selain POST.
Pemeliharaan baris baru pada pesan.


>MILESTONE MINGGU 12
## Validasi Server

Pada minggu 12, sistem dikembangkan dengan menambahkan validasi
pada sisi server menggunakan PHP.

Aturan validasi:
- Nama wajib diisi dan maksimal 80 karakter.
- Email harus memiliki format yang valid dan maksimal 120 karakter.
- Pesan wajib diisi dan maksimal 500 karakter.

Validasi dilakukan setelah data dibaca dari POST dan dibersihkan
menggunakan trim().

Pemeriksaan panjang teks menggunakan mb_strlen(), sedangkan
validasi format email menggunakan filter_var().

Jika terdapat kesalahan, sistem menampilkan daftar pesan
kesalahan dan memberikan HTTP status 422. Jika seluruh isian
memenuhi aturan, sistem menampilkan data yang diterima.

## Alat Bantu Pengujian

File data-uji.php digunakan untuk menghasilkan data dengan
panjang karakter tertentu.

Data yang dihasilkan:
- Nama: 80 dan 81 karakter.
- Pesan: 500 dan 501 karakter.
- Email: 120 dan 121 karakter.

Cara menggunakan:
1. Jalankan Apache melalui XAMPP.
2. Buka http://localhost/pwebdasar/buku-tamu/data-uji.php.
3. Salin data sesuai kebutuhan pengujian.
4. Tempelkan data pada kolom form yang sesuai.
5. Jalankan pengujian validasi melalui form buku tamu.

File ini hanya digunakan sebagai alat bantu pengujian dan
bukan bagian wajib dari fungsi utama aplikasi.

## Pengujian Validasi Server

Pengujian dilakukan untuk memastikan bahwa PHP dapat menolak
data yang tidak memenuhi aturan validasi.

Selama pengujian, atribut novalidate ditambahkan sementara
pada form agar browser tidak menghentikan pengiriman data
sebelum diterima oleh server.

Atribut maxlength juga dilepas sementara ketika menguji
batas panjang karakter.

Setelah pengujian selesai, seluruh atribut form dikembalikan
ke kondisi semula.

Pengujian meliputi:
- Nama kosong atau hanya berisi spasi.
- Email dengan format tidak valid.
- Pesan kosong.
- Batas panjang nama 80 dan 81 karakter.
- Batas panjang pesan 500 dan 501 karakter.
- Batas panjang email 120 dan 121 karakter.
- Pengujian teks menyerupai HTML.
- Pengujian akses langsung menggunakan metode GET.

| ID | Pengujian | Hasil yang diharapkan | Hasil aktual | Status |
| W12-01 | Data normal | Berhasil, HTTP 200 | Data berhasil diterima. Nama, email, dan pesan ditampilkan. HTTP 200. | L |
| W12-02 | Nama hanya spasi | Ditolak, HTTP 422 | Muncul pesan: "Nama wajib diisi, maksimal 80 karakter." HTTP 422. | L |
| W12-03 | Email rani@ | Ditolak, HTTP 422 | Muncul pesan: "Email belum valid atau terlalu panjang." HTTP 422. | L |
| W12-04 | Pesan kosong | Ditolak, HTTP 422 | Muncul pesan: "Pesan wajib diisi, maksimal 500 karakter." HTTP 422. | L |
| W12-05A | Nama 80 karakter | Diterima | Data diterima karena masih sesuai batas maksimal. | L |
| W12-05B | Nama 81 karakter | Ditolak | Muncul pesan kesalahan nama. HTTP 422. | L |
| W12-06A | Pesan 500 karakter | Diterima | 	Data diterima karena masih sesuai batas maksimal. | L |
| W12-06B | Pesan 501 karakter | Ditolak | Muncul pesan kesalahan pesan. HTTP 422. | L |
| W12-07A | Email 120 karakter | Diterima | Data diterima karena masih sesuai batas maksimal. | L |
| W12-07B | Email 121 karakter | Ditolak | Muncul pesan kesalahan email. HTTP 422. | L |
| W12-08 | Pesan `<b>Halo</b>` | Ditampilkan sebagai teks | Teks <b>Halo</b> ditampilkan secara literal, tidak menjadi tulisan tebal. | L |
| W12-09 | GET langsung ke proses.php | Ditolak, HTTP 405 | Muncul pesan "Gunakan form untuk mengirim data." HTTP 405. | L |

keterangan :
L: Lulus
G: Gagal