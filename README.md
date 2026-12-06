> Membuat Folder Buku Tamu di dalam htdocs, kemudian membuat file index.php dengan isian sementara yang digunakan untuk pemeriksaan jika Folder Buku Tamu yang dibuat sudah benar dan dapat dibuka melalui localhost.

> Tujuan dan batas :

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