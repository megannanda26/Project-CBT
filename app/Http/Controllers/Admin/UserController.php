<?php

namespace App\Http\Controllers\Admin;

use App\Exports\UserImportTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\InstructorsImport;
use App\Imports\StudentsImport;
use App\Models\Extracurricular;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\Failure;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Tampilkan daftar akun pengguna Siswa & Instruktur (HTML & server-side DataTables JSON).
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax() || $request->wantsJson()) {
            $query = User::query()
                ->with(['student.enrollments.extracurricular', 'extracurriculars:id,user_id,name'])
                ->withCount('extracurriculars')
                ->whereIn('role', ['student', 'instructor']);

            if (in_array($request->input('role'), ['student', 'instructor'], true)) {
                $query->where('role', $request->input('role'));
            }

            if ($request->filled('grade_class')) {
                $query->whereHas('student', fn ($q) => $q->where('grade_class', $request->input('grade_class')));
            }

            if ($request->filled('extracurricular_id')) {
                $extracurricularId = (int) $request->input('extracurricular_id');

                // Siswa anggota ekskul + instruktur pembina ekskul tersebut.
                $query->where(function ($q) use ($extracurricularId): void {
                    $q->whereHas('student.extracurriculars', fn ($sq) => $sq->whereKey($extracurricularId))
                        ->orWhereHas('extracurriculars', fn ($eq) => $eq->whereKey($extracurricularId));
                });
            }

            return DataTables::eloquent($query)
                ->addIndexColumn()
                ->addColumn('name_with_nis', function (User $user): string {
                    $html = '<div class="font-bold text-slate-900">'.e($user->name).'</div>';

                    if ($user->student) {
                        $html .= '<div class="text-xs text-slate-500 font-mono mt-0.5">NIS: '.e($user->student->nis).'</div>';
                    }

                    return $html;
                })
                ->addColumn('grade_class', fn (User $user): string => $user->student?->grade_class ?? '-')
                ->addColumn('extracurricular_name', function (User $user): string {
                    if ($user->student) {
                        $names = $user->student->enrollments
                            ->where('registration_status', '!=', 'rejected')
                            ->map(fn ($enrollment) => $enrollment->extracurricular?->name)
                            ->filter()
                            ->unique()
                            ->values();

                        return $names->isNotEmpty() ? $names->join(', ') : 'Belum memilih';
                    }

                    if ($user->role === 'instructor') {
                        return $user->extracurriculars->pluck('name')->join(', ') ?: '-';
                    }

                    return '-';
                })
                ->addColumn('gender', fn (User $user): string => match ($user->student?->gender) {
                    'L' => 'Laki-laki',
                    'P' => 'Perempuan',
                    default => '-',
                })
                ->addColumn('role_badge', function (User $user): string {
                    return match ($user->role) {
                        'student' => '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/60">Siswa</span>',
                        'instructor' => '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60">Instruktur</span>',
                        default => '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200/60">👑 '.e(ucfirst($user->role)).'</span>',
                    };
                })
                ->addColumn('action', function (User $user): string {
                    $resetTarget = $user->role === 'student' && $user->student
                        ? 'NIS ('.$user->student->nis.')'
                        : 'default (password123)';

                    $confirmReset = htmlspecialchars(
                        (string) json_encode("Apakah Anda yakin ingin mereset password untuk {$user->name}?\n\nPassword akan direset ke: {$resetTarget}?", JSON_UNESCAPED_UNICODE),
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $confirmDelete = htmlspecialchars(
                        (string) json_encode('Apakah Anda yakin ingin menghapus akun '.$user->name.'? Seluruh data terkait akan ikut terhapus.', JSON_UNESCAPED_UNICODE),
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $btnReset = '<form action="'.route('admin.users.reset-password', $user->id).'" method="POST" '
                        .'onsubmit="return confirm('.$confirmReset.')" class="inline">'
                        .csrf_field()
                        .'<button type="submit" title="Reset Password" class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium rounded-lg text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/80 transition-colors">'
                        .'<svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" /></svg>'
                        .'Reset PW</button></form>';

                    $btnDelete = '<form action="'.route('admin.users.destroy', $user->id).'" method="POST" '
                        .'onsubmit="return confirm('.$confirmDelete.')" class="inline">'
                        .csrf_field().method_field('DELETE')
                        .'<button type="submit" title="Hapus Akun" class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium rounded-lg text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 transition-colors">'
                        .'<svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>'
                        .'Hapus</button></form>';

                    return '<div class="flex items-center justify-center space-x-2">'.$btnReset.$btnDelete.'</div>';
                })
                ->rawColumns(['name_with_nis', 'role_badge', 'action'])
                ->filter(function ($query) use ($request): void {
                    $search = $request->input('search.value');

                    if (blank($search)) {
                        return;
                    }

                    $query->where(function ($q) use ($search): void {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhereHas('student', function ($sq) use ($search): void {
                                $sq->where('nis', 'like', "%{$search}%")
                                    ->orWhere('full_name', 'like', "%{$search}%")
                                    ->orWhere('grade_class', 'like', "%{$search}%");
                            });
                    });
                })
                ->toJson();
        }

        $role = in_array($request->get('role'), ['student', 'instructor'], true)
            ? $request->get('role')
            : null;

        $counts = [
            'all' => User::whereIn('role', ['student', 'instructor'])->count(),
            'student' => User::where('role', 'student')->count(),
            'instructor' => User::where('role', 'instructor')->count(),
        ];

        $gradeClasses = Student::query()
            ->whereNotNull('grade_class')
            ->where('grade_class', '!=', '')
            ->distinct()
            ->orderBy('grade_class')
            ->pluck('grade_class');

        $extracurriculars = Extracurricular::orderBy('name')->get(['id', 'name']);

        return view('admin.users.index', compact('role', 'counts', 'gradeClasses', 'extracurriculars'));
    }

    /**
     * Tampilkan form pembuatan akun baru secara manual.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Simpan akun baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $role = $request->input('role');

        if ($role === 'student') {
            $validated = $request->validate([
                'role' => ['required', 'in:student,instructor'],
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'nis' => ['required', 'string', 'max:20', 'unique:students,nis'],
                'grade_class' => ['required', 'string', 'max:50'],
                'gender' => ['required', 'in:L,P'],
                'phone_number' => ['nullable', 'string', 'max:20'],
            ], [
                'name.required' => 'Nama lengkap wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.unique' => 'Email ini sudah terdaftar.',
                'nis.required' => 'NIS siswa wajib diisi.',
                'nis.unique' => 'NIS ini sudah terdaftar.',
                'grade_class.required' => 'Kelas wajib diisi.',
                'gender.required' => 'Jenis kelamin wajib dipilih.',
            ]);

            DB::transaction(function () use ($validated) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => strtolower(trim($validated['email'])),
                    'password' => Hash::make($validated['nis']), // Password otomatis = NIS
                    'role' => 'student',
                ]);

                $student = Student::create([
                    'user_id' => $user->id,
                    'nis' => $validated['nis'],
                    'full_name' => $validated['name'],
                    'grade_class' => $validated['grade_class'],
                    'gender' => $validated['gender'],
                    'phone_number' => $validated['phone_number'] ?? null,
                ]);

                $student->enrollMandatoryPramuka();
            });

            return redirect()->route('admin.users.index')
                ->with('success', "Akun siswa {$validated['name']} berhasil dibuat! Password default otomatis adalah NIS: {$validated['nis']}.");
        }

        // Akun Instruktur
        $validated = $request->validate([
            'role' => ['required', 'in:student,instructor'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ], [
            'name.required' => 'Nama instruktur wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make('password123'), // Password default = password123
            'role' => 'instructor',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Akun instruktur {$validated['name']} berhasil dibuat! Password default adalah: password123.");
    }

    /**
     * Reset password akun ke default (NIS untuk siswa, password123 untuk instruktur).
     */
    public function resetPassword(User $user): RedirectResponse
    {
        if ($user->role === 'student') {
            $student = $user->student;
            $newPassword = $student ? $student->nis : 'password123';

            $user->update([
                'password' => Hash::make($newPassword),
            ]);

            return back()->with('success', "Password untuk siswa {$user->name} berhasil direset ke NIS: {$newPassword}.");
        }

        $user->update([
            'password' => Hash::make('password123'),
        ]);

        return back()->with('success', "Password untuk instruktur {$user->name} berhasil direset ke default: password123.");
    }

    /**
     * Hapus akun pengguna.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$name} berhasil dihapus.");
    }

    /**
     * Tampilkan halaman import Excel.
     */
    public function importForm(): View
    {
        $extracurriculars = Extracurricular::orderBy('name')->get(['id', 'name']);

        return view('admin.users.import', compact('extracurriculars'));
    }

    /**
     * Proses file Excel yang diunggah.
     */
    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'type' => ['required', 'in:student,instructor'],
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
            'extracurricular_id' => ['nullable', 'integer', 'exists:extracurriculars,id'],
            'grade_level' => ['required_if:type,student', 'in:X,XI'],
        ], [
            'type.required' => 'Pilih jenis akun yang akan diimpor.',
            'file.required' => 'Pilih file Excel yang akan diunggah.',
            'file.mimes' => 'File harus berformat .xlsx, .xls, atau .csv.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
            'extracurricular_id.integer' => 'Ekstrakurikuler yang dipilih tidak valid.',
            'extracurricular_id.exists' => 'Ekstrakurikuler yang dipilih tidak valid.',
            'grade_level.required_if' => 'Kelas wajib dipilih untuk akun siswa.',
            'grade_level.in' => 'Kelas hanya boleh X atau XI.',
        ]);

        $type = $request->input('type');
        $file = $request->file('file');

        if ($type === 'student') {
            $extracurricularId = $request->integer('extracurricular_id') ?: null;
            $extracurricular = $extracurricularId
                ? Extracurricular::find($extracurricularId)
                : null;

            if ($request->input('grade_level') === 'X' && $extracurricular?->category === Extracurricular::CATEGORY_PRODUKTIF) {
                return back()
                    ->withInput()
                    ->withErrors(['extracurricular_id' => 'Siswa kelas X tidak dapat didaftarkan ke ekstrakurikuler Produktif (khusus kelas XI).']);
            }

            $extracurricularName = $extracurricular?->name;

            $import = new StudentsImport($extracurricularId, $request->input('grade_level'));
            Excel::import($import, $file);

            $failureList = $this->buildImportFailures($import);
            $successCount = $import->getRowCount();

            if ($failureList !== []) {
                return back()
                    ->with('import_failures', $failureList)
                    ->with('warning', "{$successCount} akun siswa berhasil diimpor. Terdapat ".count($failureList).' baris yang dilewati karena gagal diproses.');
            }

            $enrollmentInfo = $extracurricularName
                ? " dan langsung terdaftar di ekstrakurikuler {$extracurricularName}"
                : '';

            return redirect()->route('admin.users.index')
                ->with('success', "Seluruh data ({$successCount} akun siswa) berhasil diimpor{$enrollmentInfo}! Password default masing-masing siswa adalah NIS-nya.");
        }

        // Instruktur
        $import = new InstructorsImport;
        Excel::import($import, $file);

        $failureList = $this->buildImportFailures($import);
        $successCount = $import->getRowCount();

        if ($failureList !== []) {
            return back()
                ->with('import_failures', $failureList)
                ->with('warning', "{$successCount} akun instruktur berhasil diimpor. Terdapat ".count($failureList).' baris yang dilewati karena gagal diproses.');
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Seluruh data ({$successCount} akun instruktur) berhasil diimpor! Password default adalah: password123.");
    }

    /**
     * Gabungkan kegagalan validasi dan kegagalan database menjadi satu laporan.
     *
     * @return list<array{row: int, attribute: string, errors: list<string>, values: array<string, mixed>}>
     */
    private function buildImportFailures(StudentsImport|InstructorsImport $import): array
    {
        $validationFailures = collect($import->failures())->map(fn (Failure $failure): array => [
            'row' => $failure->row(),
            'attribute' => $failure->attribute(),
            'errors' => $failure->errors(),
            'values' => $failure->values(),
        ]);

        return $validationFailures
            ->concat($import->getRuntimeFailures())
            ->sortBy('row')
            ->values()
            ->all();
    }

    /**
     * Unduh file template Excel.
     */
    public function template(Request $request): BinaryFileResponse
    {
        $type = $request->get('type', 'student');
        if (! in_array($type, ['student', 'instructor'])) {
            $type = 'student';
        }

        $filename = ($type === 'instructor' ? 'Template-Import-Instruktur' : 'Template-Import-Siswa').'.xlsx';

        return Excel::download(new UserImportTemplateExport($type), $filename);
    }
}
