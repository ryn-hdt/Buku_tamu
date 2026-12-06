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

Nama        name="nama", wajib diisi, maksimal 80 karakter.
Email       name="email", tipe email, maksimal 120 karakter.
Pesan       name="pesan", wajib diisi, maksimal 500 karakter.

Form menggunakan action="proses.php" dan method="post" sebagai persiapan pengiriman data ke halaman penerima.
Atribut required digunakan untuk mewajibkan pengisian, maxlength untuk membatasi panjang input, sedangkan type="email" membantu memeriksa format email melalui browser.

Hasil uji aktual
Pengujian minggu 9 difokuskan pada struktur form, validasi bawaan browser, hubungan label dengan input, navigasi keyboard, dan responsivitas.

ID       ||Pengujian                    ||Hasil yang diharapkan                          ||Hasil aktual

W9-01    Nama dikosongkan               Browser menahan pengiriman                            ya
W9-02    Email diisi rani               Browser menolak format email                          ya
W9-03    Label diklik                   Fokus menuju input yang sesuai                        ya 
W9-04    Navigasi menggunakan           Tab Urutan fokus wajar dan indikator fokus terlihat   ya
W9-05    Tampilan pada lebar 360 piksel Form tidak menyebabkan gulir horizontal               ya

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

index.php           Menampilkan form Buku Tamu.
style.css           Mengatur tampilan form.
latihan.php         Latihan variabel, output, dan percabangan PHP.
proses.php          Halaman penerima awal untuk pengiriman form.
cek-lingkungan.php  Memeriksa ketersediaan ekstensi PHP, termasuk mbstring.

Pembaruan cara menjalankan "Aplikasi sekarang menggunakan lingkungan server lokal XAMPP."

Kebutuhan: XAMPP, Apache aktif, PHP 8.2.12.

Akses latihan PHP melalui: http://localhost/pwebdasar/buku-tamu/latihan.php
Akses form melalui: http://localhost/pwebdasar/buku-tamu/index.php
Halaman penerima: http://localhost/pwebdasar/buku-tamu/proses.php

Berkas PHP harus diakses melalui localhost agar diproses oleh server PHP, bukan dibuka langsung sebagai berkas lokal.

Hasil uji aktual - Minggu 10:

ID      |Pengujian              |Hasil yang diharapkan       |Hasil aktual
W10-01  Jumlah 1, status aktif  Jumlah pesan: 1; Form siap    sesuai
W10-02  Jumlah 3, status aktif  Jumlah pesan: 3; Form siap    sesuai
W10-03  Jumlah 3, status tutup  Jumlah pesan: 3; Form ditutup sesuai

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