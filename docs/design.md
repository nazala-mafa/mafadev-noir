# Design System mafadev

Design system untuk tema WordPress **Mafadev Noir** (`mafadev-noir`, child theme dari Twenty Twenty-Five; sebelumnya disebut "tema-saya"). mafadev adalah software developer agency yang diposisikan sebagai penyedia solusi digital: aplikasi custom dan implementasi AI untuk klien B2B. Audiensnya adalah pengambil keputusan bisnis, bukan developer.

**Referensi visual:** landing page platform data bergaya gelap dengan aksen merah (gambar referensi tidak disertakan di repo ini). Seluruh arah desain di bawah diturunkan dari referensi itu.

## Brand & Mood

- **Kepribadian:** berani, presisi, bertenaga, modern, percaya diri.
- **Kata kunci mood:** gelap sinematik, kecepatan, ketegasan, premium teknis.
- **Gambaran umum:** latar hampir hitam, teks putih tebal, satu warna aksen merah yang dipakai tegas (kata sorotan di judul, tombol utama, grafik). Cahaya merah lembut (glow) di balik hero dan di tepi kartu memberi kedalaman tanpa bayangan berat.
- **Gaya bahasa:** Bahasa Indonesia yang singkat dan bertenaga. Judul memuat satu kata sorotan berwarna merah ("Dibangun untuk **Kecepatan**"). Fokus pada hasil bisnis, bukan stack teknologi.
- **Mode:** gelap adalah mode utama (default). Mode terang tersedia sebagai pilihan lewat tombol ganti mode dan pilihannya disimpan di `localStorage`. Pengunjung yang belum memilih selalu mendapat mode gelap.

## Warna

Semua warna didefinisikan sebagai token peran. Komponen hanya boleh memakai token, bukan nilai hex langsung.

### Mode Gelap (default)

- **Primary** (#E11D2E): Merah brand. Tombol utama, kata sorotan, grafik, ikon aktif.
- **Primary Hover** (#F0364A): Hover/pressed untuk elemen primary.
- **Primary Deep** (#8F0F1B): Merah gelap untuk glow, gradien, dan area grafik.
- **Accent** (#FF4D5E): Merah terang untuk teks sorotan dan eyebrow di atas latar gelap (kontras lebih tinggi dari Primary sebagai teks).
- **Background** (#050505): Latar halaman.
- **Surface** (#0E0E10): Kartu, panel, header mengambang.
- **Surface Raised** (#16161A): Elemen di dalam kartu (tile, tag, input).
- **Border** (#2A1A1D): Garis tepi dengan semburat merah.
- **Border Neutral** (#2A2A2E): Garis tepi netral untuk pemisah biasa.
- **Text** (#FFFFFF): Judul dan teks isi utama.
- **Text Muted** (#A1A1AA): Teks sekunder, keterangan, label sumbu grafik.
- **On Primary** (#FFFFFF): Teks di atas latar primary.

### Mode Terang

- **Primary** (#D91A2B)
- **Primary Hover** (#B91422)
- **Primary Deep** (#F8D7DA): Tint merah lembut untuk glow dan area grafik.
- **Accent** (#C8102E): Teks sorotan di atas latar terang.
- **Background** (#FFFFFF)
- **Surface** (#F7F5F5)
- **Surface Raised** (#EFEBEB)
- **Border** (#EBD9DB)
- **Border Neutral** (#E4E4E7)
- **Text** (#0A0A0B)
- **Text Muted** (#5F5A5C)
- **On Primary** (#FFFFFF)

### Warna Semantik

Merah adalah warna brand, jadi status **Error** tidak boleh dibedakan hanya lewat warna. Selalu sertakan ikon "✕" dan pesan teks. Setiap status punya tiga token: **warna utama** (ikon, garis tepi), **tint** (latar alert), dan teks memakai token **Text** pada mode yang sama.

| Status | Gelap: utama | Gelap: tint | Terang: utama | Terang: tint | Pemakaian |
| --- | --- | --- | --- | --- | --- |
| Success | #22C55E | #07210F | #15803D | #DCFCE7 | Form terkirim, status "Connected", indikator naik |
| Warning | #F59E0B | #2B1A03 | #B45309 | #FEF3C7 | Peringatan, perlu perhatian |
| Error | #F87171 | #2A0E10 | #B91C1C | #FEE2E2 | Validasi gagal, galat |
| Info | #60A5FA | #0B1B3A | #1D4ED8 | #DBEAFE | Catatan, informasi netral |

### Aturan pemakaian

- Merah dipakai hemat: satu tombol utama per tampilan, satu kata sorotan per judul, dan elemen data utama. Jangan mewarnai seluruh halaman merah.
- Maksimal satu kartu "fitur sorotan" berlatar penuh Primary per baris kartu (seperti kartu pertama pada referensi); teks di dalamnya putih.
- Teks di atas Background/Surface memakai Text atau Text Muted (memenuhi WCAG AA di kedua mode).
- Kata sorotan merah di atas latar gelap memakai Accent, bukan Primary, bila ukurannya di bawah 24px.
- Jangan memakai hitam murni (#000) selain sebagai Background gelap #050505, dan jangan memakai abu-abu terang di atas putih.

## Efek Cahaya (Glow)

- **Glow hero:** dua gradien radial Primary Deep dengan opasitas 35-45% di belakang hero, tersebar di sisi kiri dan kanan, memudar ke transparan pada radius sekitar 40%. Contoh: `radial-gradient(circle at 20% 25%, rgba(225,29,46,.38), transparent 42%), radial-gradient(circle at 80% 25%, rgba(225,29,46,.30), transparent 40%)`.
- **Glow kartu:** garis tepi `Border` ditambah `box-shadow: 0 0 24px rgba(225,29,46,.10)`; saat hover naik ke `.18`.
- **Mode terang:** glow diganti tint Primary Deep dengan opasitas lebih rendah (maks 20%) dan tanpa box-shadow berwarna.
- Glow bersifat dekoratif; jangan menaruh teks kecil tepat di atas area glow terang.

## Tipografi

- **Font judul dan isi:** Inter, bobot 400, 500, 600, 700, 800.
- **Font mono:** JetBrains Mono, bobot 400, 500 (kode, label data, tag).
- Judul memakai `letter-spacing: -0.02em` agar rapat dan tegas.

| Peran | Font | Ukuran | Bobot | Tinggi baris |
| --- | --- | --- | --- | --- |
| Display (H1) | Inter | clamp(36px, 7vw, 64px) | 800 | 1.05 |
| H2 | Inter | clamp(28px, 4vw, 40px) | 700 | 1.15 |
| H3 | Inter | 20px | 600 | 1.3 |
| Isi | Inter | 16px | 400 | 1.6 |
| Lead | Inter | 18px | 400 | 1.6 |
| Kecil | Inter | 14px | 400 | 1.5 |
| Eyebrow | Inter | 12px | 600 | 1.4, huruf kapital, letter-spacing 0.1em, warna Accent |
| Angka statistik | Inter | 32-40px | 600 | 1.1 |
| Kode / label data | JetBrains Mono | 13-14px | 400 | 1.6 |

- **Kata sorotan:** satu kata kunci di judul dibungkus kelas `text-highlight`, berwarna Accent. Jangan menyorot lebih dari satu frasa pendek.
- Lebar baris maksimum: isi 65ch, lead 52ch, judul hero 18ch (center).

## Jarak

- **Satuan dasar:** 4px.
- **Skala:** 4, 8, 12, 16, 20, 24, 32, 48, 64, 96.
- **Gutter halaman:** 16px di mobile, 24px di desktop.
- **Lebar konten maksimum:** 1100px (layout lebar 1200px).
- **Jarak antar seksi:** 64px; hero memakai 96px di atas dan 64px di bawah.

## Layout

- Mobile-first. Breakpoint: 640px, 768px, 1024px, 1280px.
- Hero di tengah: badge, judul, lead, dua tombol (primary + outline), lalu baris kartu statistik.
- Seksi fitur: dua kolom di desktop (teks kiri, panel dashboard/ilustrasi kanan), satu kolom di mobile.
- Grid kartu: `repeat(auto-fit, minmax(260px, 1fr))` dengan gap 16-20px.
- Tidak boleh ada scroll horizontal di lebar berapa pun.

## Komponen

Nilai warna ditulis sebagai token; ambil nilainya dari mode yang aktif.

- **Header mengambang:** baris header berbentuk kotak membulat (radius 16px), garis 1px `Border`, latar `Surface` semi-transparan dengan `backdrop-filter: blur(12px)`, jarak 16px dari tepi atas. Logo di kiri, navigasi di tengah, tombol "Masuk" (outline pil) dan CTA (primary pil) di kanan.
- **Tombol (pil):** radius 99px, padding 12px 24px, Inter 16px bobot 600, dengan ikon panah "→" opsional di kanan.
  - Primary: latar `Primary`, teks `On Primary`, hover `Primary Hover`.
  - Outline: transparan, garis 1px `Border Neutral`, teks `Text`, hover latar `Surface Raised`. Boleh memakai ikon di kiri (mis. kalender).
  - Fokus: outline 2px `Accent` dengan offset 2px.
- **Badge/pil info:** radius 99px, garis 1px `Border`, latar `Surface`, teks Kecil, ikon di kiri dan chevron "›" di kanan (mis. "Rilis baru").
- **Kartu:** latar `Surface`, garis 1px `Border`, radius 16px, padding 20-24px, glow kartu. Judul H3, deskripsi Kecil berwarna `Text Muted`.
- **Kartu fitur sorotan:** latar penuh `Primary`, teks `On Primary`, radius 16px; elemen data di dalamnya memakai hitam/putih, bukan merah.
- **Kartu statistik:** ikon dalam lingkaran `Surface Raised`, label `Text Muted`, angka besar `Text`, dan delta "↗ 32% vs 7 hari terakhir" (Success untuk naik, Error + ikon untuk turun).
- **Tag/kontrol kecil:** bentuk pil, latar `Surface Raised`, garis `Border Neutral`, ikon berwarna `Accent`, teks Kecil.
- **Input:** latar `Surface Raised`, garis 1px `Border Neutral`, radius 12px, padding 12px 14px; fokus: garis `Primary` dengan ring 2px. Status error memakai garis Error + ikon "✕" + pesan teks di bawahnya.
- **Alert / banner:** latar tint status, garis kiri 4px warna utama status, ikon + teks, radius 12px, padding 12px 16px.
- **Blok kode:** latar `Surface Raised`, garis 1px `Border Neutral`, radius 12px, JetBrains Mono; nomor baris `Text Muted`; kata kunci SQL/sintaks memakai `Accent`.
- **Grafik:** garis dan area memakai `Primary` dengan gradien ke transparan; sumbu `Text Muted`; maksimal dua seri (merah + abu-abu).
- **Tautan:** `Text` dengan garis bawah tipis `Border Neutral`; hover berubah ke `Accent`. Tautan di dalam artikel boleh langsung berwarna `Accent`.
- **Blok CTA:** latar `Surface` dengan glow merah, judul memakai kata sorotan, satu tombol Primary + satu Outline, radius 20px.
- **Tombol ganti mode:** ikon matahari/bulan di header, `aria-label` "Ganti mode terang/gelap", target sentuh minimal 44px.

## Elevasi

- Dasarnya datar; kedalaman dibuat oleh garis tepi, glow merah lembut, dan perbedaan Surface vs Surface Raised, bukan bayangan hitam.
- **Hover kartu (gelap):** glow naik ke `0 0 28px rgba(225,29,46,.18)` dan garis tepi mengarah ke `Primary` 40%.
- **Overlay (menu, modal):** latar `Surface`, garis `Border`, bayangan `0 16px 40px rgba(0,0,0,.6)`.
- **Mode terang:** pakai `0 4px 12px rgba(10,10,11,.08)` untuk hover kartu dan `0 12px 32px rgba(10,10,11,.14)` untuk overlay.

## Bentuk

- Radius: 12px (input, blok kode), 16px (kartu, header), 20px (blok CTA), 99px (tombol, badge, tag).

## Gerak

- Transisi: 150-200ms ease-out untuk warna, latar, glow. Pergantian mode memakai transisi warna 200ms.
- Hormati `prefers-reduced-motion`: matikan animasi yang tidak esensial.

## Panduan

### Lakukan

- Buka halaman dengan satu judul tegas berisi satu kata sorotan merah, satu kalimat lead, dan dua tombol.
- Tampilkan bukti angka (statistik, grafik, studi kasus) dalam kartu bergaya dashboard.
- Pakai ruang gelap yang lega; satu gagasan per seksi.
- Uji setiap halaman di kedua mode sebelum rilis.

### Jangan

- Jangan memakai merah untuk lebih dari satu aksi utama per tampilan.
- Jangan menambah warna aksen lain (biru, hijau, ungu) di luar token semantik.
- Jangan memakai bayangan hitam pekat atau efek neon berlebihan.
- Jangan menyampaikan status Error hanya dengan warna merah.
- Jangan memakai lebih dari dua keluarga font dalam satu tampilan (mono hanya untuk kode dan label data).

## Catatan Implementasi (WordPress)

- Tema: child dari `twentytwentyfive` (block theme). Palet di `theme.json` (`settings.color.palette`) berisi nilai **mode gelap** sebagai default; mode terang dioverride di `style.css` lewat `:root[data-theme="light"]`.
- Slug warna: `base`, `contrast`, `primary`, `primary-hover`, `primary-deep`, `accent`, `surface`, `surface-raised`, `border`, `border-neutral`, `muted`, `on-primary`, serta `success`, `success-tint`, `warning`, `warning-tint`, `error`, `error-tint`, `info`, `info-tint`. Alias bawaan induk `accent-1` sampai `accent-6` dipetakan ke palet ini.
- Gaya blok: Tombol (bawaan = pil primary, `is-style-outline` = pil outline), Group `is-style-card` (kartu), Group `is-style-card-featured` (kartu sorotan merah), Group `is-style-hero-glow` (latar glow hero).
- Kelas utilitas: `text-highlight` (kata sorotan), `eyebrow` (label kecil kapital), `alert-success|warning|error|info`.
- Mode: skrip di `<head>` membaca `localStorage` (`mafadev-mode`) sebelum render; tanpa pilihan tersimpan, mode gelap dipakai.
- Muat font Inter dan JetBrains Mono dengan `display=swap`.
- Pratinjau visual: `docs/design-preview.html`.
