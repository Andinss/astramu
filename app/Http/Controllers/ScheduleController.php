<?php

namespace App\Http\Controllers;

use App\Exports\SchedulesExport;
use App\Exports\ScheduleTemplateExport;
use App\Http\Controllers\Concerns\ValidatesImportFile;
use App\Imports\SchedulesImport;
use App\Models\AcademicPeriod;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\StudyProgram;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ScheduleController extends Controller
{
    use ValidatesImportFile;

    /**
     * Halaman Jadwal: daftar jadwal per tahun ajaran & program studi.
     */
    public function index(Request $request)
    {
        $academicPeriods = AcademicPeriod::query()
            ->orderByDesc('academic_year')
            ->orderByDesc('start_date')
            ->get();

        $activePeriod = $academicPeriods->firstWhere('is_active', true);

        $academicPeriod = $academicPeriods->firstWhere('id', $request->query('period'))
            ?? $activePeriod
            ?? $academicPeriods->first();

        $studyPrograms = StudyProgram::where('is_active', true)->orderBy('name')->get();
        $prodiFilter = $studyPrograms->firstWhere('code', $request->query('prodi'));

        $schedules = Schedule::query()
            ->with(['room', 'studyProgram'])
            ->get()
            ->sortBy(fn (Schedule $schedule) => [
                Schedule::DAY_INDEX[$schedule->day_of_week] ?? 0,
                $schedule->start_time->format('H:i'),
            ])
            ->values();

        return view('schedule.index', [
            'academicPeriods' => $academicPeriods,
            'academicPeriod' => $academicPeriod,
            'studyPrograms' => $studyPrograms,
            'prodiFilter' => $prodiFilter,
            'schedules' => $schedules,
        ]);
    }

    /**
     * Halaman tambah jadwal (halaman terpisah dari daftar).
     */
    public function create(Request $request)
    {
        return view('schedule.create', array_merge(
            $this->formData($request),
            ['generatedCode' => Schedule::generateCode()]
        ));
    }

    /**
     * Halaman ubah jadwal (halaman terpisah dari daftar).
     */
    public function edit(Request $request, Schedule $schedule)
    {
        return view('schedule.edit', array_merge(
            $this->formData($request, $schedule->academic_period_id),
            ['schedule' => $schedule->load(['room', 'studyProgram'])]
        ));
    }

    /**
     * Simpan jadwal baru (form biasa, tanpa AJAX).
     */
    public function store(Request $request)
    {
        try {
            $validated = $this->validatedData($request);

            // Kode diisi otomatis oleh sistem (kolom schedules.code).
            $validated['code'] = Schedule::generateCode();

            $this->ensureNoRoomConflict($validated);

            $schedule = Schedule::create($validated);

            ToastMagic::success('Berhasil', 'Jadwal "'.$validated['course'].'" berhasil ditambahkan.');

            return redirect()->route('data-schedule');
        } catch (ValidationException $e) {
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal menyimpan jadwal. Coba lagi.');

            return back()->withInput();
        }
    }

    /**
     * Perbarui jadwal yang sudah ada.
     */
    public function update(Request $request, Schedule $schedule)
    {
        try {
            $validated = $this->validatedData($request);

            // Kecualikan jadwal ini sendiri dari pengecekan bentrok.
            $this->ensureNoRoomConflict($validated, $schedule);

            $schedule->update($validated);

            ToastMagic::success('Berhasil', 'Jadwal "'.$validated['course'].'" berhasil diperbarui.');

            return redirect()->route('data-schedule');
        } catch (ValidationException $e) {
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Gagal memperbarui jadwal. Coba lagi.');

            return back()->withInput();
        }
    }

    /**
     * Hapus jadwal (tombol .btn-ajax-delete di tabel daftar jadwal).
     */
    public function destroy(Request $request, Schedule $schedule)
    {
        $course = $schedule->course;
        $periodId = $schedule->academic_period_id;
        $prodiCode = $schedule->studyProgram?->code;

        $schedule->delete();

        $message = 'Jadwal "'.$course.'" berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-schedule', [
            'period' => $periodId,
            'prodi' => $prodiCode,
        ]);
    }

    /**
     * Export jadwal — Excel (Unduh) atau halaman cetak/PDF (miror QR-to-PDF
     * di page ruangan). Filter periode ajaran & prodi lewat form modal.
     */
    public function export(Request $request)
    {
        $request->validate(['export_format' => ['nullable', 'in:pdf,excel']]);

        $schedules = $this->baseScheduleQuery($request)->get()
            ->sortBy(fn (Schedule $schedule) => [
                Schedule::DAY_INDEX[$schedule->day_of_week] ?? 0,
                $schedule->start_time->format('H:i'),
            ])
            ->values();

        // PDF → halaman cetak (user cetak ke PDF via browser).
        if (($request->export_format ?? 'pdf') === 'pdf') {
            return response()->view('schedule.print', $this->printContext($request, $schedules));
        }

        return Excel::download(new SchedulesExport($schedules), 'jadwal-'.date('Ymd-His').'.xlsx');
    }

    /**
     * Halaman cetak jadwal (dipakai oleh Export PDF & tombol "Cetak Jadwal (PDF)").
     */
    public function print(Request $request)
    {
        $schedules = $this->baseScheduleQuery($request)->get()
            ->sortBy(fn (Schedule $schedule) => [
                Schedule::DAY_INDEX[$schedule->day_of_week] ?? 0,
                $schedule->start_time->format('H:i'),
            ])
            ->values();

        return response()->view('schedule.print', $this->printContext($request, $schedules));
    }

    /**
     * Unduh template Excel impor jadwal.
     */
    public function template()
    {
        $periods = AcademicPeriod::orderByDesc('academic_year')->get();
        $prodis = StudyProgram::where('is_active', true)->orderBy('code')->get();
        $rooms = Room::where('is_active', true)->orderBy('code')->get();
        $exampleStudents = min(40, (int) ($rooms->first()?->chair_total ?? 0));

        $exampleRow = [
            '',                                             // KODE — sistem generate otomatis
            $periods->first()?->name ?? '',                 // TAHUN AJARAN
            $prodis->first()?->code ?? '',                  // PROGRAM STUDI
            $rooms->first()?->code ?? '',                   // RUANGAN
            'Dasar Algoritma',                              // MATA KULIAH
            'Dr. Siti Rahayu',                              // DOSEN
            'senin',                                        // HARI
            '08:00',                                        // JAM MULAI
            '09:40',                                        // JAM SELESAI
            $exampleStudents,                               // JUMLAH MAHASISWA
        ];

        return Excel::download(
            new ScheduleTemplateExport($periods, $prodis, $rooms, $exampleRow),
            'template-import-jadwal.xlsx'
        );
    }

    /**
     * Validasi file import jadwal tanpa menyimpan ke database.
     */
    public function validateImport(Request $request)
    {
        return $this->validateImportFile($request, SchedulesImport::class);
    }

    /**
     * Import jadwal dari Excel/CSV — validasi per baris, simpan baris valid,
     * kumpulkan error baris yang gagal.
     */
    public function import(Request $request)
    {
        $request->validate(['import_file' => FieldRules::importFile()]);

        $import = new SchedulesImport;
        Excel::import($import, $request->file('import_file'));

        $errorCount = count($import->errors);

        if ($errorCount > 0) {
            $errors = array_slice($import->errors, 0, 5);
            $message = "Berhasil diimpor: {$import->imported} baris. Gagal: {$errorCount} baris.";
            if ($errorCount > count($errors)) {
                $message .= "\n...dan ".($errorCount - count($errors)).' baris lainnya.';
            }
            $message .= "\n".implode("\n", $errors);
            ToastMagic::warning('Import Jadwal', $message);
        } else {
            ToastMagic::success('Berhasil', "Berhasil diimpor {$import->imported} baris jadwal.");
        }

        return redirect()->route('data-schedule');
    }

    /**
     * Data pendukung form tambah/ubah jadwal.
     */
    private function formData(Request $request, ?string $periodId = null): array
    {
        $academicPeriods = AcademicPeriod::query()
            ->orderByDesc('academic_year')
            ->orderByDesc('start_date')
            ->get();

        $activePeriod = $academicPeriods->firstWhere('is_active', true);

        $academicPeriod = $academicPeriods->firstWhere('id', $periodId)
            ?? $academicPeriods->firstWhere('id', $request->query('period'))
            ?? $activePeriod
            ?? $academicPeriods->first();

        return [
            'academicPeriods' => $academicPeriods,
            'academicPeriod' => $academicPeriod,
            'activePeriod' => $activePeriod,
            'studyPrograms' => StudyProgram::where('is_active', true)->orderBy('name')->get(),
            'rooms' => Room::where('is_active', true)->orderBy('code')->get(),
        ];
    }

    /**
     * Aturan validasi yang dipakai saat tambah & ubah jadwal.
     */
    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'academic_period_id' => ['required', 'exists:academic_periods,id'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'course' => FieldRules::label(150),
            'lecturer' => FieldRules::personName(150),
            'day_of_week' => ['required', 'in:'.implode(',', Schedule::DAYS)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'number_of_students' => FieldRules::number(1, 10000),
        ]);

        $room = Room::find($validated['room_id']);

        if ($room && (int) $validated['number_of_students'] > (int) $room->chair_total) {
            throw ValidationException::withMessages([
                'number_of_students' => 'Jumlah mahasiswa ('.$validated['number_of_students']
                    .') melebihi kapasitas ruangan '.$room->code.' ('.$room->chair_total.' kursi).',
            ]);
        }

        return $validated;
    }

    /**
     * Tolak bentrok ruangan: tahun ajaran + ruangan + hari sama,
     * rentang jam tabrakan (overlap). Jadwal yang sedang diubah
     * (jika ada) tidak ikut dibandingkan.
     *
     * @throws ValidationException
     */
    private function ensureNoRoomConflict(array $validated, ?Schedule $ignore = null): void
    {
        $conflict = Schedule::hasRoomConflict($validated, $ignore);

        if ($conflict) {
            throw ValidationException::withMessages([
                'room_id' => 'Ruangan '.($conflict->room?->code ?? '-')
                    .' sudah dipakai '.ucfirst($conflict->day_of_week)
                    .' pukul '.$conflict->start_time->format('H:i').'–'.$conflict->end_time->format('H:i')
                    .' ('.$conflict->course.').',
            ]);
        }
    }

    /**
     * Query dasar jadwal yang dipakai oleh export & print
     * (filter tahun ajaran & prodi dari form modal).
     */
    private function baseScheduleQuery(Request $request): Builder
    {
        return Schedule::query()
            ->with(['academicPeriod', 'studyProgram', 'room'])
            ->when($request->input('period_id'), fn ($query, $v) => $query->where('academic_period_id', $v))
            ->when($request->input('prodi'), fn ($query, $v) => $query->whereHas('studyProgram', fn ($q) => $q->where('code', $v)));
    }

    /**
     * Data view halaman cetak (export PDF & tombol "Cetak Jadwal (PDF)").
     */
    private function printContext(Request $request, Collection $schedules): array
    {
        $periodId = $request->input('period_id');
        $prodiCode = $request->input('prodi');

        return [
            'schedules' => $schedules,
            'academicPeriod' => $periodId ? AcademicPeriod::find($periodId) : null,
            'prodiFilter' => $prodiCode ? StudyProgram::where('code', $prodiCode)->first() : null,
        ];
    }
}
