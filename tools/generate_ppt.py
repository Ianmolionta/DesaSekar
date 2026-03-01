from pptx import Presentation
from pptx.util import Pt
from datetime import date

prs = Presentation()

# Slide 1 - Title
slide_layout = prs.slide_layouts[0]
slide = prs.slides.add_slide(slide_layout)
title = slide.shapes.title
subtitle = slide.placeholders[1]

title.text = "Website Desa Sekar"
subtitle.text = f"Sistem Informasi Desa\nTanggal: {date.today().strftime('%d %B %Y')}"

# Slide 2 - Fitur Utama
slide_layout = prs.slide_layouts[1]
slide = prs.slides.add_slide(slide_layout)
slide.shapes.title.text = "Fitur Utama"

body = slide.shapes.placeholders[1].text_frame
body.text = "Ringkasan fitur yang tersedia pada website:"

p = body.add_paragraph()
p.text = "• Berita (Article) — admin dapat menambah, mengedit, publish"
p.level = 1

p = body.add_paragraph()
p.text = "• Pengumuman (Announcement) — pengumuman aktif ditampilkan ke user"
p.level = 1

p = body.add_paragraph()
p.text = "• Potensi Desa (Potential) — data potensi dan deskripsi"
p.level = 1

p = body.add_paragraph()
p.text = "• Struktur Pemerintahan — daftar perangkat desa"
p.level = 1

p = body.add_paragraph()
p.text = "• Data Umum Desa — statistik dan informasi desa"
p.level = 1

# Slide 3 - Implementasi & Cara Menguji
slide_layout = prs.slide_layouts[1]
slide = prs.slides.add_slide(slide_layout)
slide.shapes.title.text = "Implementasi & Cara Menguji"

body = slide.shapes.placeholders[1].text_frame
body.text = "Teknologi dan lokasi berkas penting:"

p = body.add_paragraph()
p.text = "• Backend: Laravel (routes/web.php)"
p.level = 1

p = body.add_paragraph()
p.text = "• Views: resources/views/*.blade.php (berita, potensi, profil, home)"
p.level = 1

p = body.add_paragraph()
p.text = "• Models: app/Models (Article, Announcement, Potential, VillageData, GovernmentStructure)"
p.level = 1

p = body.add_paragraph()
p.text = "Cara menjalankan skrip ini (di lingkungan dev Anda):"
p.level = 0

p = body.add_paragraph()
p.text = "1) Pasang dependensi: pip install python-pptx"
p.level = 1

p = body.add_paragraph()
p.text = "2) Jalankan: python tools/generate_ppt.py"
p.level = 1

p = body.add_paragraph()
p.text = "3) File hasil: Desa_Site_Presentation.pptx di folder proyek"
p.level = 1

# Save file
prs.save('Desa_Site_Presentation.pptx')
print('Desa_Site_Presentation.pptx dibuat di folder kerja saat ini.')
