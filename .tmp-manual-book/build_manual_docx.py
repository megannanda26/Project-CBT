from pathlib import Path

from docx import Document
from docx.enum.section import WD_SECTION
from docx.enum.table import WD_ALIGN_VERTICAL, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Pt, RGBColor


OUTPUT = Path('output') / 'word' / 'Manual Book SIM Ekstrakurikuler.docx'
OUTPUT.parent.mkdir(parents=True, exist_ok=True)

NAVY = '123A73'
BLUE = '1C5DA8'
GOLD = 'F4B63F'
INK = '172033'
SLATE = '4A5568'
LIGHT = 'F4F7FB'
LINE = 'D8E1EE'


def set_cell_shading(cell, fill: str) -> None:
    cell_properties = cell._tc.get_or_add_tcPr()
    shading = cell_properties.find(qn('w:shd'))
    if shading is None:
        shading = OxmlElement('w:shd')
        cell_properties.append(shading)
    shading.set(qn('w:fill'), fill)


def set_cell_border(cell, **kwargs) -> None:
    tc_pr = cell._tc.get_or_add_tcPr()
    borders = tc_pr.first_child_found_in('w:tcBorders')
    if borders is None:
        borders = OxmlElement('w:tcBorders')
        tc_pr.append(borders)
    for edge in ('top', 'left', 'bottom', 'right', 'insideH', 'insideV'):
        if edge not in kwargs:
            continue
        edge_data = kwargs[edge]
        tag = 'w:{}'.format(edge)
        element = borders.find(qn(tag))
        if element is None:
            element = OxmlElement(tag)
            borders.append(element)
        for key, value in edge_data.items():
            element.set(qn('w:{}'.format(key)), str(value))


def set_cell_margins(cell, top=100, start=120, bottom=100, end=120) -> None:
    tc = cell._tc
    tc_pr = tc.get_or_add_tcPr()
    margins = tc_pr.first_child_found_in('w:tcMar')
    if margins is None:
        margins = OxmlElement('w:tcMar')
        tc_pr.append(margins)
    for margin_name, value in [('top', top), ('start', start), ('bottom', bottom), ('end', end)]:
        node = margins.find(qn(f'w:{margin_name}'))
        if node is None:
            node = OxmlElement(f'w:{margin_name}')
            margins.append(node)
        node.set(qn('w:w'), str(value))
        node.set(qn('w:type'), 'dxa')


def set_repeat_table_header(row) -> None:
    tr_pr = row._tr.get_or_add_trPr()
    header = OxmlElement('w:tblHeader')
    header.set(qn('w:val'), 'true')
    tr_pr.append(header)


def set_font(run, *, name='Aptos', size=10.5, bold=False, color=INK) -> None:
    run.font.name = name
    run._element.rPr.rFonts.set(qn('w:ascii'), name)
    run._element.rPr.rFonts.set(qn('w:hAnsi'), name)
    run.font.size = Pt(size)
    run.font.bold = bold
    run.font.color.rgb = RGBColor.from_string(color)


def clear_paragraph(paragraph) -> None:
    paragraph._element.clear_content()


def styled_run(paragraph, text, *, size=10.5, bold=False, color=INK, italic=False) -> None:
    run = paragraph.add_run(text)
    set_font(run, size=size, bold=bold, color=color)
    run.font.italic = italic
    return run


def body(document, text: str, *, align=WD_ALIGN_PARAGRAPH.JUSTIFY) -> None:
    paragraph = document.add_paragraph()
    paragraph.alignment = align
    paragraph.paragraph_format.space_after = Pt(8)
    paragraph.paragraph_format.line_spacing = 1.24
    styled_run(paragraph, text)


def heading(document, text: str, level=1) -> None:
    paragraph = document.add_paragraph()
    paragraph.paragraph_format.space_before = Pt(2 if level == 1 else 10)
    paragraph.paragraph_format.space_after = Pt(8 if level == 1 else 5)
    size = 17 if level == 1 else 12
    styled_run(paragraph, text, size=size, bold=True, color=NAVY)


def steps(document, items: list[str]) -> None:
    for index, text in enumerate(items, start=1):
        paragraph = document.add_paragraph()
        paragraph.paragraph_format.left_indent = Cm(0.55)
        paragraph.paragraph_format.first_line_indent = Cm(-0.45)
        paragraph.paragraph_format.space_after = Pt(4)
        paragraph.paragraph_format.line_spacing = 1.2
        styled_run(paragraph, f'{index}. ', bold=True, color=NAVY)
        styled_run(paragraph, text)


def note(document, title: str, text: str, accent=BLUE) -> None:
    table = document.add_table(rows=2, cols=1)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = False
    table.columns[0].width = Cm(11.4)
    header = table.cell(0, 0)
    header.width = Cm(11.4)
    set_cell_shading(header, 'EAF1FA')
    set_cell_margins(header, top=100, start=160, bottom=70, end=160)
    set_cell_border(header, top={'val': 'single', 'sz': 8, 'color': accent}, left={'val': 'single', 'sz': 4, 'color': LINE}, right={'val': 'single', 'sz': 4, 'color': LINE})
    clear_paragraph(header.paragraphs[0])
    styled_run(header.paragraphs[0], title, size=12, bold=True, color=NAVY)
    content = table.cell(1, 0)
    content.width = Cm(11.4)
    set_cell_margins(content, top=80, start=160, bottom=100, end=160)
    set_cell_border(content, left={'val': 'single', 'sz': 4, 'color': LINE}, right={'val': 'single', 'sz': 4, 'color': LINE}, bottom={'val': 'single', 'sz': 4, 'color': LINE})
    clear_paragraph(content.paragraphs[0])
    styled_run(content.paragraphs[0], text, size=9.2, color=SLATE)
    document.add_paragraph().paragraph_format.space_after = Pt(2)


def role_table(document) -> None:
    table = document.add_table(rows=1, cols=2)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = False
    table.columns[0].width, table.columns[1].width = Cm(4.0), Cm(11.0)
    headers = ['Peran', 'Fungsi utama']
    for cell, title in zip(table.rows[0].cells, headers):
        cell.width = Cm(4.0) if title == 'Peran' else Cm(11.0)
        set_cell_shading(cell, NAVY)
        set_cell_margins(cell)
        set_cell_border(cell, top={'val': 'single', 'sz': 4, 'color': LINE}, left={'val': 'single', 'sz': 4, 'color': LINE}, bottom={'val': 'single', 'sz': 4, 'color': LINE}, right={'val': 'single', 'sz': 4, 'color': LINE})
        clear_paragraph(cell.paragraphs[0]); cell.paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.CENTER
        styled_run(cell.paragraphs[0], title, size=9, bold=True, color='FFFFFF')
    set_repeat_table_header(table.rows[0])
    rows = [
        ('Administrator', 'Mengelola akun, data ekstrakurikuler, pendaftaran siswa, dan catatan prestasi.'),
        ('Pembina', 'Mengelola agenda kegiatan dan mengisi atau memperbarui presensi siswa pada ekskul binaan.'),
        ('Siswa', 'Memilih ekstrakurikuler, melihat status pendaftaran, memperbarui profil, dan memantau presensi.'),
    ]
    for role, description in rows:
        cells = table.add_row().cells
        for cell, value, bold in [(cells[0], role, True), (cells[1], description, False)]:
            set_cell_margins(cell); set_cell_border(cell, top={'val': 'single', 'sz': 4, 'color': LINE}, left={'val': 'single', 'sz': 4, 'color': LINE}, bottom={'val': 'single', 'sz': 4, 'color': LINE}, right={'val': 'single', 'sz': 4, 'color': LINE})
            cell.vertical_alignment = WD_ALIGN_VERTICAL.CENTER
            clear_paragraph(cell.paragraphs[0]); styled_run(cell.paragraphs[0], value, size=9.3, bold=bold)


def mock_panel(document, title: str, role: str, menu: list[str], cards: list[tuple[str, str]], note_text: str) -> None:
    table = document.add_table(rows=3, cols=2)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = False
    table.columns[0].width, table.columns[1].width = Cm(4.4), Cm(10.6)
    title_cell = table.cell(0, 0).merge(table.cell(0, 1))
    set_cell_shading(title_cell, NAVY); set_cell_margins(title_cell, top=90, start=130, bottom=90, end=130)
    clear_paragraph(title_cell.paragraphs[0]); styled_run(title_cell.paragraphs[0], title, size=11.5, bold=True, color='FFFFFF')
    menu_cell, cards_cell = table.cell(1, 0), table.cell(1, 1)
    set_cell_shading(menu_cell, LIGHT); set_cell_margins(menu_cell); set_cell_margins(cards_cell)
    clear_paragraph(menu_cell.paragraphs[0]); styled_run(menu_cell.paragraphs[0], 'Menu', size=8.5, bold=True, color=SLATE)
    for item in menu:
        paragraph = menu_cell.add_paragraph(); paragraph.paragraph_format.space_after = Pt(0); styled_run(paragraph, f'• {item}', size=8.5, color=SLATE)
    cards_table = cards_cell.add_table(rows=1, cols=len(cards))
    cards_table.autofit = False
    for cell, (label, value) in zip(cards_table.rows[0].cells, cards):
        set_cell_margins(cell, top=100, start=80, bottom=100, end=80); set_cell_border(cell, top={'val': 'single', 'sz': 4, 'color': LINE}, left={'val': 'single', 'sz': 4, 'color': LINE}, bottom={'val': 'single', 'sz': 4, 'color': LINE}, right={'val': 'single', 'sz': 4, 'color': LINE})
        clear_paragraph(cell.paragraphs[0]); styled_run(cell.paragraphs[0], value, size=9, bold=True, color=NAVY)
        para = cell.add_paragraph(); para.paragraph_format.space_after = Pt(0); styled_run(para, label, size=8, color=SLATE)
    note_cell = table.cell(2, 0).merge(table.cell(2, 1)); set_cell_shading(note_cell, 'FFF8E8'); set_cell_margins(note_cell)
    clear_paragraph(note_cell.paragraphs[0]); styled_run(note_cell.paragraphs[0], note_text, size=8.7, color=SLATE)
    for row in table.rows:
        for cell in row.cells:
            set_cell_border(cell, top={'val': 'single', 'sz': 4, 'color': LINE}, left={'val': 'single', 'sz': 4, 'color': LINE}, bottom={'val': 'single', 'sz': 4, 'color': LINE}, right={'val': 'single', 'sz': 4, 'color': LINE})
    document.add_paragraph().paragraph_format.space_after = Pt(2)


def add_page_number(paragraph) -> None:
    run = paragraph.add_run()
    field_char = OxmlElement('w:fldChar'); field_char.set(qn('w:fldCharType'), 'begin')
    instruction = OxmlElement('w:instrText'); instruction.set(qn('xml:space'), 'preserve'); instruction.text = ' PAGE '
    separate = OxmlElement('w:fldChar'); separate.set(qn('w:fldCharType'), 'separate')
    text = OxmlElement('w:t'); text.text = '1'
    end = OxmlElement('w:fldChar'); end.set(qn('w:fldCharType'), 'end')
    run._r.extend([field_char, instruction, separate, text, end])
    set_font(run, size=8, bold=True, color='FFFFFF')


def setup_footer(section) -> None:
    footer = section.footer
    footer.is_linked_to_previous = False
    table = footer.add_table(rows=1, cols=2, width=Cm(15.0))
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.autofit = False
    table.columns[0].width, table.columns[1].width = Cm(13.9), Cm(1.1)
    left, right = table.rows[0].cells
    clear_paragraph(left.paragraphs[0]); left.paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.LEFT
    styled_run(left.paragraphs[0], 'Manual Book SIM Ekstrakurikuler - SMK Wikrama 2026', size=8, bold=True, color=NAVY)
    clear_paragraph(right.paragraphs[0]); right.paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.CENTER
    set_cell_shading(right, NAVY); set_cell_margins(right, top=45, start=75, bottom=45, end=75)
    add_page_number(right.paragraphs[0])


document = Document()
section = document.sections[0]
section.page_width, section.page_height = Cm(21), Cm(29.7)
section.top_margin, section.bottom_margin = Cm(1.65), Cm(1.75)
section.left_margin, section.right_margin = Cm(1.8), Cm(1.8)
section.different_first_page_header_footer = True

normal = document.styles['Normal']
normal.font.name = 'Aptos'; normal._element.rPr.rFonts.set(qn('w:ascii'), 'Aptos'); normal._element.rPr.rFonts.set(qn('w:hAnsi'), 'Aptos'); normal.font.size = Pt(10.5)

# Cover
cover_table = document.add_table(rows=1, cols=2)
cover_table.autofit = False
cover_table.columns[0].width, cover_table.columns[1].width = Cm(0.8), Cm(14.2)
set_cell_shading(cover_table.cell(0, 0), NAVY); set_cell_shading(cover_table.cell(0, 1), 'FFFFFF')
cover_content = cover_table.cell(0, 1)
set_cell_margins(cover_content, top=520, start=420, bottom=380, end=280)
clear_paragraph(cover_content.paragraphs[0]); cover_content.paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.CENTER
styled_run(cover_content.paragraphs[0], 'SMK WIKRAMA BOGOR', size=12, bold=True, color='FFFFFF')
set_cell_shading(cover_content, 'FFFFFF')
badge = cover_content.add_paragraph(); badge.alignment = WD_ALIGN_PARAGRAPH.CENTER; badge.paragraph_format.space_after = Pt(48)
run = styled_run(badge, 'SMK WIKRAMA BOGOR', size=11, bold=True, color='FFFFFF')
shading = OxmlElement('w:shd'); shading.set(qn('w:fill'), NAVY); run._r.get_or_add_rPr().append(shading)
title = cover_content.add_paragraph(); title.alignment = WD_ALIGN_PARAGRAPH.CENTER; title.paragraph_format.space_after = Pt(8)
styled_run(title, 'SIM EKSTRAKURIKULER', size=27, bold=True, color=NAVY)
title2 = cover_content.add_paragraph(); title2.alignment = WD_ALIGN_PARAGRAPH.CENTER; title2.paragraph_format.space_after = Pt(14)
styled_run(title2, 'USER MANUAL', size=23, bold=True, color=NAVY)
subtitle = cover_content.add_paragraph(); subtitle.alignment = WD_ALIGN_PARAGRAPH.CENTER; subtitle.paragraph_format.space_after = Pt(100)
styled_run(subtitle, 'Panduan penggunaan sistem informasi manajemen ekstrakurikuler', size=12, color=SLATE)
card = cover_content.add_table(rows=4, cols=1); card.autofit = False; card.columns[0].width = Cm(9.0)
for i, text in enumerate(['Panduan untuk', '• Administrator', '• Pembina Ekstrakurikuler', '• Siswa']):
    cell = card.cell(i, 0); set_cell_shading(cell, 'EAF1FA'); set_cell_margins(cell, top=75, start=160, bottom=75, end=160)
    clear_paragraph(cell.paragraphs[0]); styled_run(cell.paragraphs[0], text, size=11 if i == 0 else 10.5, bold=(i == 0), color=NAVY if i == 0 else INK)
cover_content.add_paragraph().paragraph_format.space_after = Pt(75)
closing = cover_content.add_paragraph(); closing.alignment = WD_ALIGN_PARAGRAPH.CENTER
styled_run(closing, 'Sistem Informasi Manajemen Ekstrakurikuler', size=10, bold=True, color=NAVY)
edition = cover_content.add_paragraph(); edition.alignment = WD_ALIGN_PARAGRAPH.CENTER
styled_run(edition, 'Edisi 2026', size=9, color=NAVY)
document.add_page_break()

setup_footer(section)

heading(document, 'KATA PENGANTAR')
body(document, 'Puji syukur ke hadirat Tuhan Yang Maha Esa karena buku panduan pengguna Sistem Informasi Manajemen Ekstrakurikuler ini dapat disusun. Dokumen ini menjadi acuan bagi pengguna dalam mengakses layanan ekstrakurikuler sekolah secara tertib, cepat, dan terdokumentasi.')
body(document, 'Sistem ini membantu sekolah mengelola data ekstrakurikuler, pendaftaran siswa, kegiatan, presensi, dan prestasi. Siswa dapat memilih ekstrakurikuler serta memantau rekap presensi; pembina dapat mengelola agenda dan presensi; administrator mengelola data utama serta melakukan verifikasi pendaftaran.')
body(document, 'Panduan ini disusun berdasarkan fitur yang tersedia pada aplikasi. Langkah-langkah pada setiap bagian menjelaskan tujuan, menu yang dipakai, dan hasil yang diharapkan agar pengguna dapat menjalankan proses sesuai perannya.')
note(document, 'Catatan penggunaan', 'Gunakan akun sesuai peran yang diberikan sekolah. Fitur dan menu yang terlihat dapat berbeda antara Administrator, Pembina, dan Siswa.')
body(document, 'Semoga manual ini memudahkan seluruh pengguna dalam memanfaatkan sistem secara optimal.', align=WD_ALIGN_PARAGRAPH.LEFT)
document.add_page_break()

heading(document, 'DAFTAR ISI')
contents = [('KATA PENGANTAR', '1'), ('DAFTAR ISI', '2'), ('1. Mengenal Aplikasi', '3'), ('2. Akses Umum dan Login', '4'), ('3. Panduan Siswa', '5'), ('4. Panduan Pembina', '7'), ('5. Panduan Administrator', '8'), ('6. Bantuan Penggunaan', '10')]
toc = document.add_table(rows=0, cols=2); toc.autofit = False; toc.columns[0].width, toc.columns[1].width = Cm(13.5), Cm(1.5)
for label, page in contents:
    cells = toc.add_row().cells
    for cell, text, align in [(cells[0], label, WD_ALIGN_PARAGRAPH.LEFT), (cells[1], page, WD_ALIGN_PARAGRAPH.RIGHT)]:
        set_cell_margins(cell, top=65, start=80, bottom=65, end=80); set_cell_border(cell, bottom={'val': 'single', 'sz': 4, 'color': LINE})
        clear_paragraph(cell.paragraphs[0]); cell.paragraphs[0].alignment = align; styled_run(cell.paragraphs[0], text, size=10.2)
body(document, 'Dokumen ini menggunakan istilah administrator untuk pengelola sistem, pembina untuk instructor ekstrakurikuler, dan siswa untuk pengguna peserta.', align=WD_ALIGN_PARAGRAPH.LEFT)
document.add_page_break()

heading(document, '1. MENGENAL APLIKASI')
body(document, 'SIM Ekstrakurikuler adalah aplikasi berbasis web untuk mendukung pengelolaan kegiatan ekstrakurikuler di SMK Wikrama Bogor. Sistem menyediakan halaman umum untuk melihat katalog dan prestasi, serta panel khusus sesuai hak akses pengguna.')
heading(document, 'Pengguna aplikasi', 2); role_table(document)
heading(document, 'Alur utama sistem', 2)
flow = document.add_table(rows=1, cols=4); flow.autofit = False
for cell, text in zip(flow.rows[0].cells, ['Masuk\nGunakan email dan password', 'Pilih peran\nDashboard sesuai akun', 'Kelola proses\nPendaftaran, kegiatan, presensi, atau data utama', 'Keluar\nAkhiri sesi melalui tombol Keluar']):
    set_cell_shading(cell, 'EAF1FA'); set_cell_margins(cell, top=160, start=80, bottom=160, end=80); set_cell_border(cell, top={'val': 'single', 'sz': 4, 'color': LINE}, left={'val': 'single', 'sz': 4, 'color': LINE}, bottom={'val': 'single', 'sz': 4, 'color': LINE}, right={'val': 'single', 'sz': 4, 'color': LINE})
    clear_paragraph(cell.paragraphs[0]); cell.paragraphs[0].alignment = WD_ALIGN_PARAGRAPH.CENTER
    for line_index, line in enumerate(text.split('\n')): styled_run(cell.paragraphs[0], line + ('\n' if line_index == 0 else ''), size=8.5, bold=(line_index == 0), color=NAVY)
document.add_page_break()

heading(document, '2. AKSES UMUM DAN LOGIN')
body(document, 'Halaman umum dapat diakses tanpa login. Gunakan navigasi Beranda untuk melihat ringkasan sistem, Prestasi untuk melihat galeri prestasi ekstrakurikuler, dan Ekstrakurikuler untuk melihat katalog kegiatan yang tersedia.')
heading(document, 'Login pengguna', 2)
steps(document, ['Buka halaman Portal Masuk pada navigasi aplikasi.', 'Masukkan alamat email dan password yang terdaftar.', 'Centang pilihan ingat saya bila diperlukan, lalu pilih tombol Masuk.', 'Sistem mengarahkan pengguna ke Dashboard Administrator, Dashboard Pembina, atau Dashboard Siswa sesuai peran akun.'])
mock_panel(document, 'Portal Masuk', 'Semua peran', ['Beranda', 'Prestasi', 'Ekstrakurikuler', 'Portal Masuk'], [('Email', 'Masukkan'), ('Password', 'Masukkan'), ('Aksi', 'Masuk')], 'Jika login gagal, pastikan email dan password benar. Hubungi administrator sekolah apabila akun belum dibuat atau tidak dapat diakses.')
heading(document, 'Logout', 2); steps(document, ['Pilih tombol Keluar pada bagian kanan atas halaman.', 'Konfirmasi keluar ketika dialog konfirmasi ditampilkan.', 'Sistem menutup sesi dan mengarahkan pengguna kembali ke halaman login.'])
document.add_page_break()

heading(document, '3. PANDUAN SISWA')
body(document, 'Setelah masuk, siswa memperoleh menu Dashboard Siswa, Presensi Saya, dan Pilihan Ekskul. Data profil dapat diperbarui dari halaman dashboard.')
mock_panel(document, 'Dashboard Siswa', 'Siswa', ['Dashboard Siswa', 'Presensi Saya', 'Pilihan Ekskul'], [('Status', 'Pendaftaran'), ('Ekskul', 'Aktif / Menunggu'), ('Presensi', 'Rekap')], 'Dashboard menunjukkan ringkasan status pendaftaran dan informasi ekstrakurikuler yang sedang atau akan diikuti.')
heading(document, 'Memilih ekstrakurikuler', 2)
steps(document, ['Buka menu Pilihan Ekskul.', 'Gunakan filter kategori bila ingin mempersempit pilihan.', 'Baca nama, pembina, jadwal, kategori, dan deskripsi pada kartu ekstrakurikuler.', 'Pilih Daftar Ekstrakurikuler Ini pada kegiatan yang diinginkan.', 'Status pendaftaran menjadi pending sampai administrator memverifikasi pengajuan.'])
heading(document, 'Pembatalan dan pengajuan keluar', 2)
steps(document, ['Saat status masih pending, gunakan tombol pembatalan pada halaman Pilihan Ekskul jika ingin membatalkan pengajuan.', 'Jika sudah diterima, gunakan pengajuan keluar dari dashboard. Status akan menjadi exit request dan menunggu keputusan administrator.'])
document.add_page_break()

heading(document, '3.1 PRESENSI DAN PROFIL SISWA')
body(document, 'Menu Presensi Saya menyediakan rekap kehadiran pada setiap kegiatan ekskul. Ringkasan menampilkan total presensi serta jumlah status hadir, izin, sakit, dan alpa.')
mock_panel(document, 'Rekap Kehadiran Presensi', 'Siswa', ['Dashboard Siswa', 'Presensi Saya', 'Pilihan Ekskul'], [('Total', 'Semua presensi'), ('Hadir', 'Kehadiran'), ('Lainnya', 'Izin / sakit / alpa')], 'Daftar presensi menampilkan kegiatan, tanggal, status, dan catatan yang dicatat oleh pembina.')
heading(document, 'Memperbarui profil', 2)
steps(document, ['Pada dashboard, buka bagian pengaturan atau profil siswa.', 'Perbarui kelas dan nomor telepon. Foto profil dapat diunggah dalam format JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 2 MB.', 'Untuk mengganti password, masukkan password saat ini, password baru, dan konfirmasi password baru.', 'Simpan perubahan. Sistem memperbarui profil dan, bila diisi, password akun.'])
note(document, 'Perhatian', 'Siswa hanya dapat mendaftar ke satu ekstrakurikuler aktif. Pengajuan baru tidak dapat dilakukan apabila siswa masih berstatus diterima pada ekskul lain.', accent='2E8B57')
document.add_page_break()

heading(document, '4. PANDUAN PEMBINA')
body(document, 'Pembina mengakses Dashboard Pembina dan menu Kegiatan & Presensi. Sistem membatasi data yang dapat dikelola hanya pada ekstrakurikuler yang dibina oleh akun pembina tersebut.')
mock_panel(document, 'Dashboard Pembina', 'Pembina', ['Dashboard', 'Kegiatan & Presensi'], [('Ekskul', 'Binaan'), ('Siswa', 'Terdaftar'), ('Kegiatan', 'Agenda')], 'Gunakan tombol Kelola Kegiatan & Presensi untuk menuju daftar agenda ekstrakurikuler binaan.')
heading(document, 'Mengelola kegiatan', 2)
steps(document, ['Buka menu Kegiatan & Presensi, lalu pilih tambah kegiatan.', 'Pilih ekstrakurikuler binaan, isi judul kegiatan, tanggal kegiatan, dan deskripsi bila diperlukan.', 'Pilih Simpan & Lanjut ke Presensi untuk menyimpan agenda dan membuka lembar presensi.', 'Dari daftar kegiatan, gunakan aksi edit untuk mengubah agenda atau hapus untuk menghapus kegiatan yang tidak digunakan.'])
heading(document, 'Mengisi presensi', 2)
steps(document, ['Buka tombol Presensi pada kegiatan yang dipilih.', 'Sistem menampilkan siswa dengan status pendaftaran accepted pada ekskul yang sesuai.', 'Pilih status hadir, izin, sakit, atau alpa dan isi catatan bila diperlukan.', 'Pilih Simpan Data Presensi. Data yang sudah ada akan diperbarui, sedangkan data baru akan dibuat.', 'Gunakan menu ekspor pada kegiatan bila membutuhkan berkas Excel presensi.'])
document.add_page_break()

heading(document, '5. PANDUAN ADMINISTRATOR')
body(document, 'Administrator mempunyai akses terhadap dashboard dan seluruh data utama. Menu administrator mencakup Kelola Ekstrakurikuler, Pendaftaran Siswa, Kelola Prestasi, dan Kelola Akun.')
mock_panel(document, 'Dashboard Administrator', 'Administrator', ['Dashboard', 'Kelola Ekstrakurikuler', 'Pendaftaran Siswa', 'Kelola Prestasi', 'Kelola Akun'], [('Ekskul', 'Total'), ('Siswa', 'Total'), ('Pembina', 'Total')], 'Dashboard menampilkan statistik ringkas, grafik siswa aktif per ekstrakurikuler, dan distribusi status pendaftaran.')
heading(document, 'Kelola ekstrakurikuler', 2)
steps(document, ['Buka Kelola Ekstrakurikuler untuk melihat daftar data kegiatan.', 'Gunakan tombol tambah untuk memasukkan nama, kategori, jadwal, pembina, deskripsi, dan gambar opsional.', 'Gunakan filter kategori, jadwal, atau pembina untuk menemukan data tertentu.', 'Gunakan aksi edit untuk memperbarui data dan hapus untuk menghapus data yang sudah tidak digunakan.'])
heading(document, 'Verifikasi pendaftaran siswa', 2)
steps(document, ['Buka Pendaftaran Siswa untuk melihat pengajuan siswa.', 'Gunakan filter status atau ekstrakurikuler bila diperlukan.', 'Pilih setujui untuk mengubah status pengajuan menjadi accepted, atau tolak untuk mengubahnya menjadi rejected.', 'Untuk exit request, persetujuan akan mengeluarkan siswa dari ekskul dan mengembalikan statusnya menjadi pending.'])
document.add_page_break()

heading(document, '5.1 PRESTASI DAN AKUN')
heading(document, 'Kelola Prestasi', 2)
steps(document, ['Buka menu Kelola Prestasi lalu pilih Catat Prestasi Baru.', 'Pilih ekstrakurikuler, isi nama kejuaraan, tingkat, peringkat, tanggal perolehan, deskripsi, dan foto dokumentasi bila ada.', 'Simpan data agar prestasi dapat tampil pada galeri publik.', 'Gunakan filter ekstrakurikuler, tingkat, atau peringkat untuk memudahkan pencarian data prestasi.'])
heading(document, 'Kelola akun', 2)
steps(document, ['Buka menu Kelola Akun untuk menambah atau mengelola akun siswa dan pembina.', 'Untuk akun siswa manual, isi nama, email, NIS, kelas, jenis kelamin, dan nomor telepon. Sistem membuat akun dan profil siswa sekaligus.', 'Untuk akun pembina, isi nama dan email. Password awal pembina adalah password123; ubah sesuai kebijakan sekolah setelah login.', 'Gunakan fitur reset password untuk mengatur ulang password siswa ke NIS atau pembina ke password awal.', 'Gunakan halaman impor jika perlu menambahkan banyak akun dari file Excel. Unduh template terlebih dahulu agar kolom file sesuai format sistem.'])
note(document, 'Keamanan akun', 'Jangan membagikan password akun kepada pihak lain. Administrator perlu meminta pengguna mengganti password awal setelah akun digunakan pertama kali.', accent='B45309')
document.add_page_break()

heading(document, '6. BANTUAN PENGGUNAAN')
heading(document, 'Masalah umum', 2)
help_data = [('Kondisi', 'Tindakan yang disarankan'), ('Tidak bisa login', 'Periksa kembali email dan password. Bila tetap gagal, minta administrator memeriksa akun atau melakukan reset password.'), ('Menu tidak tampil', 'Pastikan akun masuk dengan peran yang benar. Setiap peran memiliki menu dan akses yang berbeda.'), ('Pendaftaran belum aktif', 'Tunggu verifikasi administrator. Status pending berarti pengajuan sudah terkirim tetapi belum disetujui.'), ('Siswa tidak ada di presensi', 'Pastikan siswa sudah diterima pada ekstrakurikuler yang sama dengan kegiatan yang sedang dibuka.'), ('Unggah gambar gagal', 'Gunakan JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 2 MB.')]
table = document.add_table(rows=0, cols=2); table.autofit = False; table.columns[0].width, table.columns[1].width = Cm(4.0), Cm(11.0)
for row_index, (condition, action) in enumerate(help_data):
    cells = table.add_row().cells
    for cell, value in zip(cells, [condition, action]):
        set_cell_margins(cell); set_cell_border(cell, top={'val': 'single', 'sz': 4, 'color': LINE}, left={'val': 'single', 'sz': 4, 'color': LINE}, bottom={'val': 'single', 'sz': 4, 'color': LINE}, right={'val': 'single', 'sz': 4, 'color': LINE})
        if row_index == 0: set_cell_shading(cell, NAVY)
        clear_paragraph(cell.paragraphs[0]); styled_run(cell.paragraphs[0], value, size=9, bold=(row_index == 0), color='FFFFFF' if row_index == 0 else INK)
set_repeat_table_header(table.rows[0])
heading(document, 'Penutup', 2)
body(document, 'Manual ini dapat digunakan sebagai panduan operasional awal. Perubahan fitur atau kebijakan sekolah dapat memerlukan pembaruan pada isi panduan ini.')
end = document.add_paragraph(); end.alignment = WD_ALIGN_PARAGRAPH.CENTER; end.paragraph_format.space_before = Pt(36)
styled_run(end, 'SIM Ekstrakurikuler - SMK Wikrama Bogor', size=12, color=SLATE)

document.save(OUTPUT)
print(OUTPUT)
