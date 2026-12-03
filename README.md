# Mafadev Noir

Tema blok WordPress untuk [mafadev.com](https://mafadev.com): gelap bernuansa noir dengan aksen merah, mode terang opsional. Dibuat oleh **Naz**.

Mafadev Noir adalah *child theme* dari **Twenty Twenty-Five**, jadi tema induk harus terpasang.

## Fitur

- **Mode gelap (default) dan terang.** Pilihan pengunjung disimpan di `localStorage`; tombol ganti mode ada di navbar.
- **Navbar mengambang** di desktop. Di mobile (≤599px) navbar atas disembunyikan dan menu menjadi sidebar dari kanan, dibuka lewat tombol mengambang kanan bawah.
- **Template Portfolio** (`templates/portfolio.html`): hero full width, proyek pilihan, pengalaman & skills, artikel terbaru, dan kontak, dengan animasi muncul saat scroll.
- **Template Portal Berita** (`templates/portal-berita.html`): hero berita utama, sorotan, tile kategori, carousel, feed, dan sidebar. Isinya diambil dari artikel dengan tag tertentu.
- **Design system** terdokumentasi di [`docs/design.md`](docs/design.md), pratinjaunya di [`docs/design-preview.html`](docs/design-preview.html).

## Kebutuhan

- WordPress 6.5 atau lebih baru, PHP 7.4 atau lebih baru.
- Tema induk **Twenty Twenty-Five** terpasang.

## Instalasi

1. Pasang dan biarkan Twenty Twenty-Five ada di `wp-content/themes/`.
2. Salin folder ini ke `wp-content/themes/mafadev-noir/`.
3. Aktifkan di **Appearance > Themes**.

## Memakai template

Template berikut berupa *page template*. Pilih lewat dropdown **Template** di editor halaman:

| Template | Dipakai untuk |
| --- | --- |
| Portfolio (About Me) | Halaman portofolio / landing page |
| Portal Berita | Halaman portal berita |

Header, footer, dan template dapat diubah dari **Appearance > Editor**. Perubahan itu tersimpan di database dan menimpa file tema. Section portal berita adalah blok dinamis (kategori Theme, awalan "Portal:"); susunannya diatur di halaman, tampilannya di `inc/portal-blocks/`. Untuk halaman baru, sisipkan pola **Portal Berita: Halaman Lengkap**.

## Portal Berita: pengaturan tag

Konfigurasi ada di `inc/portal.php`:

| Konstanta | Fungsi |
| --- | --- |
| `MAFADEV_PORTAL_TAGS` | Tag "gerbang". Hanya artikel bertag ini yang tampil di portal (default `berita`). |
| `MAFADEV_PORTAL_HEADLINE` | Tag untuk artikel utama di hero (default `headline`). |
| `MAFADEV_PORTAL_FALLBACK` | `true` = bila belum ada artikel bertag, tampilkan artikel terbaru. Set `false` di produksi. |

Tag lain pada artikel otomatis menjadi pil filter topik: `/berita/?topik=slug-tag`.

## Mengubah data Portfolio

Isi portfolio disimpan di halaman itu sendiri dan diubah langsung di editor blok. Untuk halaman baru: pilih template **Portfolio (About Me)**, lalu sisipkan pola **Portfolio: Halaman Lengkap** (kategori Mafadev Portfolio). Tiap section juga tersedia sebagai pola terpisah. Menambah proyek cukup dengan menduplikasi satu kartu; nomornya otomatis, jumlah proyek di judul section diketik manual.

## Struktur

```
mafadev-noir/
├── style.css              # header tema + CSS dasar, mode gelap/terang, mobile
├── theme.json             # palet, tipografi, gaya blok, page template
├── functions.php          # enqueue, gaya blok, mode terang/gelap
├── inc/portal.php         # konfigurasi dan data portal berita
├── inc/portal-blocks*     # blok dinamis portal (render PHP)
├── parts/header.html      # navbar
├── templates/             # portfolio.html, portal-berita.html
├── patterns/              # about-*.php, portal-berita.php
├── assets/                # about.css/js, portal.css/js
└── docs/                  # design system dan pratinjau
```

## Lisensi

GNU General Public License v2 atau lebih baru. Hak cipta (c) 2026 Naz (Nazala Maslikhan Mafa).

Tema induk Twenty Twenty-Five (c) tim WordPress, juga GPL v2 atau lebih baru.
