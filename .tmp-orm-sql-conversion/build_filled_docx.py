from pathlib import Path

from docx import Document
from docx.oxml.ns import qn
from docx.shared import Pt


base = Path(__file__).parent
source = base / 'reference.docx'
output = base.parent / 'Tugas Konversi ORM Laravel ke Query SQL Mentah Terisi.docx'
document = Document(source)


def set_paragraph(index: int, text: str, *, code: bool = False) -> None:
    paragraph = document.paragraphs[index]
    paragraph.clear()
    paragraph.paragraph_format.space_after = Pt(4 if code else 6)
    run = paragraph.add_run(text)

    if code:
        run.font.name = 'Consolas'
        run._element.rPr.rFonts.set(qn('w:ascii'), 'Consolas')
        run._element.rPr.rFonts.set(qn('w:hAnsi'), 'Consolas')
        run.font.size = Pt(8.5)


set_paragraph(29, 'Nama / Rombel: ........................................')

# Proses 1
set_paragraph(31, 'app/Http/Controllers/Instructor/AttendanceController.php, method show')
set_paragraph(33, """$students = Student::where('extracurricular_id', $activity->extracurricular_id)
    ->where('registration_status', 'accepted')
    ->orderBy('full_name')
    ->get();""", code=True)
set_paragraph(35, """SELECT id, user_id, nis, full_name, grade_class, gender, phone_number,
       extracurricular_id, registration_status, registered_at, created_at, updated_at
FROM students
WHERE extracurricular_id = ?
  AND registration_status = ?
ORDER BY full_name ASC;

Binding: [$activity->extracurricular_id, 'accepted']""", code=True)
set_paragraph(37, 'Query ORM mengambil siswa yang sudah diterima pada ekskul kegiatan tersebut. Versi SQL menggunakan dua placeholder agar ID ekskul dan status tidak disambung langsung ke string query.')

# Proses 2
set_paragraph(39, 'app/Http/Controllers/DashboardController.php, method student')
set_paragraph(41, """$student = Student::where('user_id', $user->id)
    ->with('extracurricular')
    ->first();""", code=True)
set_paragraph(43, """SELECT students.id, students.user_id, students.nis, students.full_name,
       students.grade_class, students.registration_status,
       extracurriculars.id AS extracurricular_id,
       extracurriculars.name AS extracurricular_name,
       extracurriculars.schedule AS extracurricular_schedule
FROM students
LEFT JOIN extracurriculars
    ON extracurriculars.id = students.extracurricular_id
WHERE students.user_id = ?
LIMIT 1;

Binding: [$user->id]""", code=True)
set_paragraph(45, 'Relasi Student belongsTo Extracurricular dikonversi menjadi LEFT JOIN pada students.extracurricular_id = extracurriculars.id. LEFT JOIN dipakai karena kolom extracurricular_id boleh bernilai NULL, sehingga data siswa tetap tampil meskipun belum memilih ekskul.')

# Proses 3
set_paragraph(47, 'app/Http/Controllers/Student/AttendanceController.php, method index')
set_paragraph(49, """$attendances = Attendance::where('student_id', $student->id)
    ->with(['activity.extracurricular'])
    ->latest()
    ->paginate(10);""", code=True)
set_paragraph(51, """SELECT attendances.id, attendances.status, attendances.notes,
       attendances.created_at AS attendance_created_at,
       activities.id AS activity_id, activities.title AS activity_title,
       activities.activity_date,
       extracurriculars.id AS extracurricular_id,
       extracurriculars.name AS extracurricular_name
FROM attendances
INNER JOIN activities
    ON activities.id = attendances.activity_id
INNER JOIN extracurriculars
    ON extracurriculars.id = activities.extracurricular_id
WHERE attendances.student_id = ?
ORDER BY attendances.created_at DESC
LIMIT ? OFFSET ?;

Binding: [$student->id, 10, ($page - 1) * 10]""", code=True)
set_paragraph(53, 'Relasi Attendance belongsTo Activity dan Activity belongsTo Extracurricular digabungkan dengan dua INNER JOIN. Kolom penghubungnya adalah attendances.activity_id = activities.id dan activities.extracurricular_id = extracurriculars.id; LIMIT dan OFFSET mempertahankan pagination 10 data per halaman.')

# Proses 4
set_paragraph(55, 'app/Http/Controllers/Admin/UserController.php, method store (cabang role student)')
set_paragraph(57, """DB::transaction(function () use ($validated) {
    $user = User::create([
        'name' => $validated['name'],
        'email' => strtolower(trim($validated['email'])),
        'password' => Hash::make($validated['nis']),
        'role' => 'student',
    ]);

    Student::create([
        'user_id' => $user->id,
        'nis' => $validated['nis'],
        'full_name' => $validated['name'],
        'grade_class' => $validated['grade_class'],
        'gender' => $validated['gender'],
        'phone_number' => $validated['phone_number'] ?? null,
        'registration_status' => 'pending',
    ]);
});""", code=True)
set_paragraph(59, """START TRANSACTION;

INSERT INTO users (name, email, password, role, created_at, updated_at)
VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

-- SQLite: ambil ID users yang baru dibuat pada koneksi transaksi yang sama.
SELECT last_insert_rowid() AS user_id;

INSERT INTO students (user_id, nis, full_name, grade_class, gender,
                      phone_number, registration_status, created_at, updated_at)
VALUES (?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

COMMIT;
-- Jika salah satu INSERT gagal: ROLLBACK;

Binding INSERT users: [$validated['name'], strtolower(trim($validated['email'])),
                       Hash::make($validated['nis']), 'student']
Binding INSERT students: [$userId, $validated['nis'], $validated['name'],
                          $validated['grade_class'], $validated['gender'],
                          $validated['phone_number'] ?? null, 'pending']""", code=True)
set_paragraph(61, 'Kedua INSERT wajib berhasil bersama-sama: akun pada tabel users dibuat lebih dulu, lalu profil pada tabel students memakai ID akun tersebut. Jika INSERT profil gagal, ROLLBACK membatalkan INSERT akun sehingga tidak ada akun siswa tanpa profil; password sudah di-hash oleh Laravel sebelum menjadi nilai binding.')

# Proses 5
set_paragraph(63, 'app/Http/Controllers/DashboardController.php, method instructor')
set_paragraph(65, """$extracurriculars = $user->extracurriculars()
    ->withCount(['students', 'activities'])
    ->get();""", code=True)
set_paragraph(67, """SELECT extracurriculars.id, extracurriculars.name, extracurriculars.category,
       extracurriculars.description, extracurriculars.schedule,
       COUNT(DISTINCT students.id) AS students_count,
       COUNT(DISTINCT activities.id) AS activities_count
FROM extracurriculars
LEFT JOIN students
    ON students.extracurricular_id = extracurriculars.id
LEFT JOIN activities
    ON activities.extracurricular_id = extracurriculars.id
WHERE extracurriculars.user_id = ?
GROUP BY extracurriculars.id, extracurriculars.name, extracurriculars.category,
         extracurriculars.description, extracurriculars.schedule;

Binding: [$user->id]""", code=True)
set_paragraph(69, 'Query ini menghasilkan daftar ekskul yang dibina pengguna beserta jumlah siswa dan kegiatan, setara dengan withCount(). COUNT(DISTINCT ...) mencegah jumlah membesar akibat dua LEFT JOIN, sedangkan GROUP BY mengelompokkan hasil untuk setiap ekstrakurikuler dan LEFT JOIN tetap menampilkan ekskul yang belum memiliki siswa atau kegiatan.')

document.save(output)
print(output)
