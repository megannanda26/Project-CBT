from pathlib import Path

from reportlab.lib import colors
from reportlab.lib.enums import TA_CENTER, TA_JUSTIFY, TA_LEFT
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle, getSampleStyleSheet
from reportlab.lib.units import cm
from reportlab.pdfbase.pdfmetrics import stringWidth
from reportlab.pdfgen import canvas
from reportlab.platypus import (
    KeepTogether,
    PageBreak,
    Paragraph,
    Spacer,
    Table,
    TableStyle,
)
from reportlab.platypus.doctemplate import BaseDocTemplate, Frame, PageTemplate


ROOT = Path(__file__).parent.parent
OUTPUT_DIR = ROOT / 'output' / 'pdf'
OUTPUT_DIR.mkdir(parents=True, exist_ok=True)
OUTPUT = OUTPUT_DIR / 'Manual Book SIM Ekstrakurikuler.pdf'

NAVY = colors.HexColor('#123A73')
BLUE = colors.HexColor('#1C5DA8')
GOLD = colors.HexColor('#F4B63F')
INK = colors.HexColor('#172033')
SLATE = colors.HexColor('#4A5568')
LIGHT = colors.HexColor('#F4F7FB')
LINE = colors.HexColor('#D8E1EE')
GREEN = colors.HexColor('#2E8B57')

styles = getSampleStyleSheet()
styles.add(ParagraphStyle(
    name='ManualTitle', parent=styles['Title'], fontName='Helvetica-Bold', fontSize=28,
    leading=32, textColor=NAVY, alignment=TA_CENTER, spaceAfter=10,
))
styles.add(ParagraphStyle(
    name='ManualSubtitle', parent=styles['Normal'], fontName='Helvetica', fontSize=12,
    leading=18, textColor=SLATE, alignment=TA_CENTER,
))
styles.add(ParagraphStyle(
    name='ManualH1', parent=styles['Heading1'], fontName='Helvetica-Bold', fontSize=17,
    leading=22, textColor=NAVY, spaceBefore=2, spaceAfter=11,
))
styles.add(ParagraphStyle(
    name='ManualH2', parent=styles['Heading2'], fontName='Helvetica-Bold', fontSize=12,
    leading=16, textColor=NAVY, spaceBefore=10, spaceAfter=5,
))
styles.add(ParagraphStyle(
    name='ManualBody', parent=styles['Normal'], fontName='Helvetica', fontSize=9.4,
    leading=14, textColor=INK, alignment=TA_JUSTIFY, spaceAfter=8,
))
styles.add(ParagraphStyle(
    name='ManualStep', parent=styles['Normal'], fontName='Helvetica', fontSize=9.2,
    leading=13.5, textColor=INK, leftIndent=14, firstLineIndent=-10, spaceAfter=4,
))
styles.add(ParagraphStyle(
    name='ManualSmall', parent=styles['Normal'], fontName='Helvetica', fontSize=8,
    leading=10.5, textColor=SLATE,
))
styles.add(ParagraphStyle(
    name='ManualLabel', parent=styles['Normal'], fontName='Helvetica-Bold', fontSize=8,
    leading=10, textColor=NAVY, alignment=TA_CENTER,
))


def p(text: str, style: str = 'ManualBody') -> Paragraph:
    return Paragraph(text, styles[style])


def numbered(items: list[str]):
    return [p(f'{index}. {item}', 'ManualStep') for index, item in enumerate(items, start=1)]


def feature_box(title: str, description: str, color: colors.Color = BLUE) -> Table:
    data = [[p(title, 'ManualH2')], [p(description, 'ManualSmall')]]
    table = Table(data, colWidths=[8.0 * cm])
    table.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#EAF1FA')),
        ('BOX', (0, 0), (-1, -1), 0.75, LINE),
        ('LINEBELOW', (0, 0), (-1, 0), 2, color),
        ('LEFTPADDING', (0, 0), (-1, -1), 10),
        ('RIGHTPADDING', (0, 0), (-1, -1), 10),
        ('TOPPADDING', (0, 0), (-1, -1), 8),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 8),
    ]))
    return table


def ui_mock(title: str, role: str, navigation: list[str], cards: list[tuple[str, str]], note: str) -> Table:
    header = Table([[p(title, 'ManualH2'), p(role, 'ManualLabel')]], colWidths=[11.5 * cm, 3.2 * cm])
    header.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), NAVY),
        ('TEXTCOLOR', (0, 0), (-1, -1), colors.white),
        ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
        ('LEFTPADDING', (0, 0), (-1, -1), 10),
        ('RIGHTPADDING', (0, 0), (-1, -1), 10),
        ('TOPPADDING', (0, 0), (-1, -1), 8),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 8),
    ]))
    menu = '<br/>'.join(f'• {item}' for item in navigation)
    menu_cell = p(f'<b>Menu</b><br/>{menu}', 'ManualSmall')
    card_cells = [[p(f'<b>{value}</b><br/>{label}', 'ManualSmall') for label, value in cards]]
    cards_table = Table(card_cells, colWidths=[(10.1 * cm) / len(cards)] * len(cards))
    cards_table.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.white),
        ('BOX', (0, 0), (-1, -1), 0.5, LINE),
        ('INNERGRID', (0, 0), (-1, -1), 0.5, LINE),
        ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
        ('ALIGN', (0, 0), (-1, -1), 'CENTER'),
        ('LEFTPADDING', (0, 0), (-1, -1), 7),
        ('RIGHTPADDING', (0, 0), (-1, -1), 7),
        ('TOPPADDING', (0, 0), (-1, -1), 12),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 12),
    ]))
    body = Table([[menu_cell, cards_table]], colWidths=[4.6 * cm, 10.1 * cm])
    body.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (0, 0), LIGHT),
        ('BOX', (0, 0), (-1, -1), 0.75, LINE),
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('LEFTPADDING', (0, 0), (-1, -1), 9),
        ('RIGHTPADDING', (0, 0), (-1, -1), 9),
        ('TOPPADDING', (0, 0), (-1, -1), 10),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 10),
    ]))
    note_table = Table([[p(note, 'ManualSmall')]], colWidths=[14.7 * cm])
    note_table.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor('#FFF8E8')),
        ('BOX', (0, 0), (-1, -1), 0.75, colors.HexColor('#F1D597')),
        ('LEFTPADDING', (0, 0), (-1, -1), 9),
        ('RIGHTPADDING', (0, 0), (-1, -1), 9),
        ('TOPPADDING', (0, 0), (-1, -1), 7),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 7),
    ]))
    group = Table([[header], [body], [note_table]], colWidths=[14.7 * cm])
    group.setStyle(TableStyle([
        ('LEFTPADDING', (0, 0), (-1, -1), 0), ('RIGHTPADDING', (0, 0), (-1, -1), 0),
        ('TOPPADDING', (0, 0), (-1, -1), 0), ('BOTTOMPADDING', (0, 0), (-1, -1), 4),
    ]))
    return group


def cover(canvas_obj, doc):
    width, height = A4
    canvas_obj.saveState()
    canvas_obj.setFillColor(colors.white)
    canvas_obj.rect(0, 0, width, height, fill=1, stroke=0)
    canvas_obj.setFillColor(NAVY)
    canvas_obj.rect(0, 0, 2.1 * cm, height, fill=1, stroke=0)
    canvas_obj.setFillColor(GOLD)
    canvas_obj.rect(width - 1.1 * cm, 0, 1.1 * cm, height, fill=1, stroke=0)
    canvas_obj.setStrokeColor(colors.HexColor('#D6E2F3'))
    canvas_obj.setLineWidth(1)
    for offset in range(-4, 20, 2):
        canvas_obj.line(1.6 * cm, (offset + 1) * cm, width - 1.7 * cm, (offset + 8) * cm)
    canvas_obj.setFillColor(NAVY)
    canvas_obj.roundRect(3.2 * cm, height - 5.3 * cm, 10.4 * cm, 1.2 * cm, 0.18 * cm, fill=1, stroke=0)
    canvas_obj.setFillColor(colors.white)
    canvas_obj.setFont('Helvetica-Bold', 11)
    canvas_obj.drawCentredString(width / 2, height - 4.55 * cm, 'SMK WIKRAMA BOGOR')
    canvas_obj.setFillColor(NAVY)
    canvas_obj.setFont('Helvetica-Bold', 31)
    canvas_obj.drawCentredString(width / 2 + 0.4 * cm, height - 8.0 * cm, 'SIM EKSTRAKURIKULER')
    canvas_obj.setFont('Helvetica-Bold', 25)
    canvas_obj.drawCentredString(width / 2 + 0.4 * cm, height - 9.3 * cm, 'USER MANUAL')
    canvas_obj.setFillColor(SLATE)
    canvas_obj.setFont('Helvetica', 12)
    canvas_obj.drawCentredString(width / 2 + 0.4 * cm, height - 10.4 * cm, 'Panduan penggunaan sistem informasi manajemen ekstrakurikuler')
    canvas_obj.setFillColor(colors.HexColor('#EAF1FA'))
    canvas_obj.roundRect(3.1 * cm, 4.0 * cm, 10.7 * cm, 4.3 * cm, 0.25 * cm, fill=1, stroke=0)
    canvas_obj.setFillColor(NAVY)
    canvas_obj.setFont('Helvetica-Bold', 12)
    canvas_obj.drawString(4.0 * cm, 7.35 * cm, 'Panduan untuk')
    canvas_obj.setFont('Helvetica', 11)
    for i, label in enumerate(['Administrator', 'Pembina Ekstrakurikuler', 'Siswa']):
        y = 6.45 * cm - i * 0.85 * cm
        canvas_obj.setFillColor(GOLD)
        canvas_obj.circle(4.35 * cm, y + 0.07 * cm, 0.15 * cm, fill=1, stroke=0)
        canvas_obj.setFillColor(INK)
        canvas_obj.drawString(4.75 * cm, y, label)
    canvas_obj.setFillColor(NAVY)
    canvas_obj.setFont('Helvetica-Bold', 10)
    canvas_obj.drawCentredString(width / 2 + 0.4 * cm, 2.1 * cm, 'Sistem Informasi Manajemen Ekstrakurikuler')
    canvas_obj.setFont('Helvetica', 9)
    canvas_obj.drawCentredString(width / 2 + 0.4 * cm, 1.55 * cm, 'Edisi 2026')
    canvas_obj.restoreState()


def footer(canvas_obj, doc):
    if doc.page == 1:
        return
    width, _ = A4
    canvas_obj.saveState()
    canvas_obj.setStrokeColor(NAVY)
    canvas_obj.setLineWidth(0.6)
    canvas_obj.line(1.7 * cm, 1.2 * cm, width - 1.7 * cm, 1.2 * cm)
    canvas_obj.setFont('Helvetica-Bold', 8)
    canvas_obj.setFillColor(NAVY)
    canvas_obj.drawString(1.7 * cm, 0.7 * cm, 'Manual Book SIM Ekstrakurikuler - SMK Wikrama 2026')
    canvas_obj.setFillColor(NAVY)
    canvas_obj.roundRect(width - 2.5 * cm, 0.43 * cm, 0.8 * cm, 0.55 * cm, 0.08 * cm, fill=1, stroke=0)
    canvas_obj.setFillColor(colors.white)
    canvas_obj.setFont('Helvetica-Bold', 8)
    canvas_obj.drawCentredString(width - 2.1 * cm, 0.63 * cm, str(doc.page - 1))
    canvas_obj.restoreState()


class ManualDoc(BaseDocTemplate):
    def __init__(self, filename):
        super().__init__(filename, pagesize=A4, leftMargin=1.7 * cm, rightMargin=1.7 * cm, topMargin=1.6 * cm, bottomMargin=1.8 * cm)
        frame = Frame(self.leftMargin, self.bottomMargin, self.width, self.height, id='normal')
        self.addPageTemplates([PageTemplate(id='manual', frames=[frame], onPage=first_or_footer)])


def first_or_footer(canvas_obj, doc):
    if doc.page == 1:
        cover(canvas_obj, doc)
    else:
        footer(canvas_obj, doc)


story = [Spacer(1, 1), PageBreak()]

story += [
    p('KATA PENGANTAR', 'ManualH1'),
    p('Puji syukur ke hadirat Tuhan Yang Maha Esa karena buku panduan pengguna Sistem Informasi Manajemen Ekstrakurikuler ini dapat disusun. Dokumen ini menjadi acuan bagi pengguna dalam mengakses layanan ekstrakurikuler sekolah secara tertib, cepat, dan terdokumentasi.'),
    p('Sistem ini membantu sekolah mengelola data ekstrakurikuler, pendaftaran siswa, kegiatan, presensi, dan prestasi. Siswa dapat memilih ekstrakurikuler serta memantau rekap presensi; pembina dapat mengelola agenda dan presensi; administrator mengelola data utama serta melakukan verifikasi pendaftaran.'),
    p('Panduan ini disusun berdasarkan fitur yang tersedia pada aplikasi. Langkah-langkah pada setiap bagian menjelaskan tujuan, menu yang dipakai, dan hasil yang diharapkan agar pengguna dapat menjalankan proses sesuai perannya.'),
    Spacer(1, 0.35 * cm),
    feature_box('Catatan penggunaan', 'Gunakan akun sesuai peran yang diberikan sekolah. Fitur dan menu yang terlihat dapat berbeda antara Administrator, Pembina, dan Siswa.'),
    Spacer(1, 0.5 * cm),
    p('Semoga manual ini memudahkan seluruh pengguna dalam memanfaatkan sistem secara optimal.', 'ManualBody'),
    PageBreak(),
]

toc_rows = [
    ['KATA PENGANTAR', '1'], ['DAFTAR ISI', '2'], ['1. Mengenal Aplikasi', '3'],
    ['2. Akses Umum dan Login', '4'], ['3. Panduan Siswa', '5'],
    ['4. Panduan Pembina', '7'], ['5. Panduan Administrator', '8'], ['6. Bantuan Penggunaan', '10'],
]
story += [p('DAFTAR ISI', 'ManualH1')]
toc = Table([[p(a, 'ManualBody'), p(b, 'ManualBody')] for a, b in toc_rows], colWidths=[13.5 * cm, 1.2 * cm])
toc.setStyle(TableStyle([
    ('LINEBELOW', (0, 0), (-1, -1), 0.4, LINE), ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
    ('ALIGN', (1, 0), (1, -1), 'RIGHT'), ('LEFTPADDING', (0, 0), (-1, -1), 8),
    ('RIGHTPADDING', (0, 0), (-1, -1), 8), ('TOPPADDING', (0, 0), (-1, -1), 5),
    ('BOTTOMPADDING', (0, 0), (-1, -1), 5),
]))
story += [toc, Spacer(1, 0.5 * cm), p('Dokumen ini menggunakan istilah <b>administrator</b> untuk pengelola sistem, <b>pembina</b> untuk instructor ekstrakurikuler, dan <b>siswa</b> untuk pengguna peserta.', 'ManualSmall'), PageBreak()]

story += [
    p('1. MENGENAL APLIKASI', 'ManualH1'),
    p('SIM Ekstrakurikuler adalah aplikasi berbasis web untuk mendukung pengelolaan kegiatan ekstrakurikuler di SMK Wikrama Bogor. Sistem menyediakan halaman umum untuk melihat katalog dan prestasi, serta panel khusus sesuai hak akses pengguna.'),
    p('Pengguna aplikasi', 'ManualH2'),
]
roles = Table([
    [p('<b>Peran</b>', 'ManualLabel'), p('<b>Fungsi utama</b>', 'ManualLabel')],
    [p('<b>Administrator</b>', 'ManualBody'), p('Mengelola akun, data ekstrakurikuler, pendaftaran siswa, dan catatan prestasi.', 'ManualBody')],
    [p('<b>Pembina</b>', 'ManualBody'), p('Mengelola agenda kegiatan dan mengisi atau memperbarui presensi siswa pada ekskul binaan.', 'ManualBody')],
    [p('<b>Siswa</b>', 'ManualBody'), p('Memilih ekstrakurikuler, melihat status pendaftaran, memperbarui profil, dan memantau presensi.', 'ManualBody')],
])
roles.setStyle(TableStyle([
    ('BACKGROUND', (0, 0), (-1, 0), NAVY), ('TEXTCOLOR', (0, 0), (-1, 0), colors.white),
    ('BACKGROUND', (0, 1), (-1, -1), colors.white), ('GRID', (0, 0), (-1, -1), 0.5, LINE),
    ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'), ('LEFTPADDING', (0, 0), (-1, -1), 8),
    ('RIGHTPADDING', (0, 0), (-1, -1), 8), ('TOPPADDING', (0, 0), (-1, -1), 6),
    ('BOTTOMPADDING', (0, 0), (-1, -1), 6),
]))
story += [roles, Spacer(1, 0.35 * cm), p('Alur utama sistem', 'ManualH2')]
flow = Table([[p('<b>Masuk</b><br/>Gunakan email dan password', 'ManualLabel'), p('<b>Pilih peran</b><br/>Dashboard sesuai akun', 'ManualLabel'), p('<b>Kelola proses</b><br/>Pendaftaran, kegiatan, presensi, atau data utama', 'ManualLabel'), p('<b>Keluar</b><br/>Akhiri sesi melalui tombol Keluar', 'ManualLabel')]], colWidths=[3.65 * cm] * 4)
flow.setStyle(TableStyle([
    ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor('#EAF1FA')), ('GRID', (0, 0), (-1, -1), 0.5, LINE),
    ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'), ('ALIGN', (0, 0), (-1, -1), 'CENTER'),
    ('TOPPADDING', (0, 0), (-1, -1), 14), ('BOTTOMPADDING', (0, 0), (-1, -1), 14),
]))
story += [flow, PageBreak()]

story += [
    p('2. AKSES UMUM DAN LOGIN', 'ManualH1'),
    p('Halaman umum dapat diakses tanpa login. Gunakan navigasi Beranda untuk melihat ringkasan sistem, Prestasi untuk melihat galeri prestasi ekstrakurikuler, dan Ekstrakurikuler untuk melihat katalog kegiatan yang tersedia.'),
    p('Login pengguna', 'ManualH2'),
]
story += numbered([
    'Buka halaman <b>Portal Masuk</b> pada navigasi aplikasi.',
    'Masukkan alamat email dan password yang terdaftar.',
    'Centang pilihan ingat saya bila diperlukan, lalu pilih tombol <b>Masuk</b>.',
    'Sistem mengarahkan pengguna ke Dashboard Administrator, Dashboard Pembina, atau Dashboard Siswa sesuai peran akun.',
])
story += [
    ui_mock('Portal Masuk', 'Semua peran', ['Beranda', 'Prestasi', 'Ekstrakurikuler', 'Portal Masuk'], [('Email', 'Masukkan'), ('Password', 'Masukkan'), ('Aksi', 'Masuk')], 'Jika login gagal, pastikan email dan password benar. Hubungi administrator sekolah apabila akun belum dibuat atau tidak dapat diakses.'),
    p('Logout', 'ManualH2'),
]
story += numbered(['Pilih tombol <b>Keluar</b> pada bagian kanan atas halaman.', 'Konfirmasi keluar ketika dialog konfirmasi ditampilkan.', 'Sistem menutup sesi dan mengarahkan pengguna kembali ke halaman login.'])
story += [PageBreak()]

story += [
    p('3. PANDUAN SISWA', 'ManualH1'),
    p('Setelah masuk, siswa memperoleh menu Dashboard Siswa, Presensi Saya, dan Pilihan Ekskul. Data profil dapat diperbarui dari halaman dashboard.'),
    ui_mock('Dashboard Siswa', 'Siswa', ['Dashboard Siswa', 'Presensi Saya', 'Pilihan Ekskul'], [('Status', 'Pendaftaran'), ('Ekskul', 'Aktif / Menunggu'), ('Presensi', 'Rekap')], 'Dashboard menunjukkan ringkasan status pendaftaran dan informasi ekstrakurikuler yang sedang atau akan diikuti.'),
    p('Memilih ekstrakurikuler', 'ManualH2'),
]
story += numbered([
    'Buka menu <b>Pilihan Ekskul</b>.',
    'Gunakan filter kategori bila ingin mempersempit pilihan.',
    'Baca nama, pembina, jadwal, kategori, dan deskripsi pada kartu ekstrakurikuler.',
    'Pilih <b>Daftar Ekstrakurikuler Ini</b> pada kegiatan yang diinginkan.',
    'Status pendaftaran menjadi <b>pending</b> sampai administrator memverifikasi pengajuan.',
])
story += [p('Pembatalan dan pengajuan keluar', 'ManualH2')]
story += numbered([
    'Saat status masih pending, gunakan tombol pembatalan pada halaman Pilihan Ekskul jika ingin membatalkan pengajuan.',
    'Jika sudah diterima, gunakan pengajuan keluar dari dashboard. Status akan menjadi <b>exit request</b> dan menunggu keputusan administrator.',
])
story += [PageBreak()]

story += [
    p('3.1 PRESENSI DAN PROFIL SISWA', 'ManualH1'),
    p('Menu Presensi Saya menyediakan rekap kehadiran pada setiap kegiatan ekskul. Ringkasan menampilkan total presensi serta jumlah status hadir, izin, sakit, dan alpa.'),
    ui_mock('Rekap Kehadiran Presensi', 'Siswa', ['Dashboard Siswa', 'Presensi Saya', 'Pilihan Ekskul'], [('Total', 'Semua presensi'), ('Hadir', 'Kehadiran'), ('Lainnya', 'Izin / sakit / alpa')], 'Daftar presensi menampilkan kegiatan, tanggal, status, dan catatan yang dicatat oleh pembina.'),
    p('Memperbarui profil', 'ManualH2'),
]
story += numbered([
    'Pada dashboard, buka bagian pengaturan atau profil siswa.',
    'Perbarui kelas dan nomor telepon. Foto profil dapat diunggah dalam format JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 2 MB.',
    'Untuk mengganti password, masukkan password saat ini, password baru, dan konfirmasi password baru.',
    'Simpan perubahan. Sistem memperbarui profil dan, bila diisi, password akun.',
])
story += [feature_box('Perhatian', 'Siswa hanya dapat mendaftar ke satu ekstrakurikuler aktif. Pengajuan baru tidak dapat dilakukan apabila siswa masih berstatus diterima pada ekskul lain.', GREEN), PageBreak()]

story += [
    p('4. PANDUAN PEMBINA', 'ManualH1'),
    p('Pembina mengakses Dashboard Pembina dan menu Kegiatan & Presensi. Sistem membatasi data yang dapat dikelola hanya pada ekstrakurikuler yang dibina oleh akun pembina tersebut.'),
    ui_mock('Dashboard Pembina', 'Pembina', ['Dashboard', 'Kegiatan & Presensi'], [('Ekskul', 'Binaan'), ('Siswa', 'Terdaftar'), ('Kegiatan', 'Agenda')], 'Gunakan tombol Kelola Kegiatan & Presensi untuk menuju daftar agenda ekstrakurikuler binaan.'),
    p('Mengelola kegiatan', 'ManualH2'),
]
story += numbered([
    'Buka menu <b>Kegiatan & Presensi</b>, lalu pilih tambah kegiatan.',
    'Pilih ekstrakurikuler binaan, isi judul kegiatan, tanggal kegiatan, dan deskripsi bila diperlukan.',
    'Pilih <b>Simpan & Lanjut ke Presensi</b> untuk menyimpan agenda dan membuka lembar presensi.',
    'Dari daftar kegiatan, gunakan aksi edit untuk mengubah agenda atau hapus untuk menghapus kegiatan yang tidak digunakan.',
])
story += [p('Mengisi presensi', 'ManualH2')]
story += numbered([
    'Buka tombol <b>Presensi</b> pada kegiatan yang dipilih.',
    'Sistem menampilkan siswa dengan status pendaftaran accepted pada ekskul yang sesuai.',
    'Pilih status hadir, izin, sakit, atau alpa dan isi catatan bila diperlukan.',
    'Pilih <b>Simpan Data Presensi</b>. Data yang sudah ada akan diperbarui, sedangkan data baru akan dibuat.',
    'Gunakan menu ekspor pada kegiatan bila membutuhkan berkas Excel presensi.',
])
story += [PageBreak()]

story += [
    p('5. PANDUAN ADMINISTRATOR', 'ManualH1'),
    p('Administrator mempunyai akses terhadap dashboard dan seluruh data utama. Menu administrator mencakup Kelola Ekstrakurikuler, Pendaftaran Siswa, Kelola Prestasi, dan Kelola Akun.'),
    ui_mock('Dashboard Administrator', 'Administrator', ['Dashboard', 'Kelola Ekstrakurikuler', 'Pendaftaran Siswa', 'Kelola Prestasi', 'Kelola Akun'], [('Ekskul', 'Total'), ('Siswa', 'Total'), ('Pembina', 'Total')], 'Dashboard menampilkan statistik ringkas, grafik siswa aktif per ekstrakurikuler, dan distribusi status pendaftaran.'),
    p('Kelola ekstrakurikuler', 'ManualH2'),
]
story += numbered([
    'Buka <b>Kelola Ekstrakurikuler</b> untuk melihat daftar data kegiatan.',
    'Gunakan tombol tambah untuk memasukkan nama, kategori, jadwal, pembina, deskripsi, dan gambar opsional.',
    'Gunakan filter kategori, jadwal, atau pembina untuk menemukan data tertentu.',
    'Gunakan aksi edit untuk memperbarui data dan hapus untuk menghapus data yang sudah tidak digunakan.',
])
story += [p('Verifikasi pendaftaran siswa', 'ManualH2')]
story += numbered([
    'Buka <b>Pendaftaran Siswa</b> untuk melihat pengajuan siswa.',
    'Gunakan filter status atau ekstrakurikuler bila diperlukan.',
    'Pilih setujui untuk mengubah status pengajuan menjadi accepted, atau tolak untuk mengubahnya menjadi rejected.',
    'Untuk exit request, persetujuan akan mengeluarkan siswa dari ekskul dan mengembalikan statusnya menjadi pending.',
])
story += [PageBreak()]

story += [
    p('5.1 PRESTASI DAN AKUN', 'ManualH1'),
    p('Kelola Prestasi', 'ManualH2'),
]
story += numbered([
    'Buka menu <b>Kelola Prestasi</b> lalu pilih <b>Catat Prestasi Baru</b>.',
    'Pilih ekstrakurikuler, isi nama kejuaraan, tingkat, peringkat, tanggal perolehan, deskripsi, dan foto dokumentasi bila ada.',
    'Simpan data agar prestasi dapat tampil pada galeri publik.',
    'Gunakan filter ekstrakurikuler, tingkat, atau peringkat untuk memudahkan pencarian data prestasi.',
])
story += [p('Kelola akun', 'ManualH2')]
story += numbered([
    'Buka menu <b>Kelola Akun</b> untuk menambah atau mengelola akun siswa dan pembina.',
    'Untuk akun siswa manual, isi nama, email, NIS, kelas, jenis kelamin, dan nomor telepon. Sistem membuat akun dan profil siswa sekaligus.',
    'Untuk akun pembina, isi nama dan email. Password awal pembina adalah password123; ubah sesuai kebijakan sekolah setelah login.',
    'Gunakan fitur reset password untuk mengatur ulang password siswa ke NIS atau pembina ke password awal.',
    'Gunakan halaman impor jika perlu menambahkan banyak akun dari file Excel. Unduh template terlebih dahulu agar kolom file sesuai format sistem.',
])
story += [feature_box('Keamanan akun', 'Jangan membagikan password akun kepada pihak lain. Administrator perlu meminta pengguna mengganti password awal setelah akun digunakan pertama kali.', colors.HexColor('#B45309')), PageBreak()]

story += [
    p('6. BANTUAN PENGGUNAAN', 'ManualH1'),
    p('Masalah umum', 'ManualH2'),
]
help_rows = [
    [p('<b>Kondisi</b>', 'ManualLabel'), p('<b>Tindakan yang disarankan</b>', 'ManualLabel')],
    [p('Tidak bisa login', 'ManualBody'), p('Periksa kembali email dan password. Bila tetap gagal, minta administrator memeriksa akun atau melakukan reset password.', 'ManualBody')],
    [p('Menu tidak tampil', 'ManualBody'), p('Pastikan akun masuk dengan peran yang benar. Setiap peran memiliki menu dan akses yang berbeda.', 'ManualBody')],
    [p('Pendaftaran belum aktif', 'ManualBody'), p('Tunggu verifikasi administrator. Status pending berarti pengajuan sudah terkirim tetapi belum disetujui.', 'ManualBody')],
    [p('Siswa tidak ada di presensi', 'ManualBody'), p('Pastikan siswa sudah diterima pada ekstrakurikuler yang sama dengan kegiatan yang sedang dibuka.', 'ManualBody')],
    [p('Unggah gambar gagal', 'ManualBody'), p('Gunakan JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 2 MB.', 'ManualBody')],
]
help_table = Table(help_rows, colWidths=[4.2 * cm, 10.6 * cm])
help_table.setStyle(TableStyle([
    ('BACKGROUND', (0, 0), (-1, 0), NAVY), ('TEXTCOLOR', (0, 0), (-1, 0), colors.white),
    ('GRID', (0, 0), (-1, -1), 0.5, LINE), ('VALIGN', (0, 0), (-1, -1), 'TOP'),
    ('LEFTPADDING', (0, 0), (-1, -1), 8), ('RIGHTPADDING', (0, 0), (-1, -1), 8),
    ('TOPPADDING', (0, 0), (-1, -1), 6), ('BOTTOMPADDING', (0, 0), (-1, -1), 6),
]))
story += [help_table, Spacer(1, 0.45 * cm), p('Penutup', 'ManualH2'), p('Manual ini dapat digunakan sebagai panduan operasional awal. Perubahan fitur atau kebijakan sekolah dapat memerlukan pembaruan pada isi panduan ini.'), Spacer(1, 1.1 * cm), p('SIM Ekstrakurikuler - SMK Wikrama Bogor', 'ManualSubtitle')]

document = ManualDoc(str(OUTPUT))
document.build(story)
print(OUTPUT)
