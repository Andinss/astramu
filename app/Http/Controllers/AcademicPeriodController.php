<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AcademicPeriodController extends Controller
{
    public function index()
    {
        $academicPeriods = AcademicPeriod::query()
            ->orderByDesc('academic_year')
            ->orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get();

        $activePeriod = $academicPeriods->firstWhere('is_active', true);

        return view('academic-periods.index', [
            'academicPeriods' => $academicPeriods,
            'totalPeriods'    => $academicPeriods->count(),
            'activePeriods'   => $academicPeriods->where('is_active', true)->count(),
            'inactivePeriods' => $academicPeriods->where('is_active', false)->count(),
            'currentYear'     => $activePeriod->academic_year ?? date('Y'),
        ]);
    }

    public function create()
    {
        return view('academic-periods.create', [
            'action'         => route('academic-period.store'),
            'method'         => 'POST',
            'academicPeriod' => null,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $rules = [
                'name'          => FieldRules::personName(100),
                'academic_year' => ['required', 'integer', 'min:2000', 'max:2100'],
                'start_date'    => FieldRules::date(),
                'semester_type' => FieldRules::label(50),
                'end_date'      => ['required', 'date', 'after_or_equal:start_date'],
                'is_active'     => ['required', 'boolean'],
            ];

            $validatedData = $request->validate($rules);

            // Kalau periode ini di-set aktif, matikan yang lain
            if ($validatedData['is_active']) {
                AcademicPeriod::where('is_active', true)->update(['is_active' => false]);
            }

            AcademicPeriod::create($validatedData);

            ToastMagic::success('Success', 'Berhasil Membuat Data Periode Akademik!');

            return redirect()->route('data-academic-period');

        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();

        } catch (\Exception $e) {
            report($e);
            ToastMagic::error('Error', 'Terjadi kesalahan saat menyimpan data. Coba lagi!');

            return back()->withInput();
        }
    }

    public function show(AcademicPeriod $academicPeriod)
    {
        return view('academic-periods.show', compact('academicPeriod'));
    }

    public function edit(AcademicPeriod $academicPeriod)
    {
        return view('academic-periods.edit', [
            'action'         => route('academic-period.update', $academicPeriod),
            'method'         => 'PUT',
            'academicPeriod' => $academicPeriod,
        ]);
    }

    public function update(Request $request, AcademicPeriod $academicPeriod)
    {
        try {
            $rules = [
                'name'          => FieldRules::personName(100),
                'academic_year' => ['required', 'integer', 'min:2000', 'max:2100'],
                'semester_type' => FieldRules::label(50),
                'start_date'    => FieldRules::date(),
                'end_date'      => ['required', 'date', 'after_or_equal:start_date'],
                'is_active'     => ['required', 'boolean'],
            ];

            $validatedData = $request->validate($rules);

            // Kalau periode ini di-set aktif, matikan yang lain (kecuali dirinya sendiri)
            if ($validatedData['is_active']) {
                AcademicPeriod::where('is_active', true)
                    ->where('id', '!=', $academicPeriod->id)
                    ->update(['is_active' => false]);
            }

            $academicPeriod->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Periode Akademik!');

            return redirect()->route('data-academic-period');

        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();

        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Terjadi kesalahan saat memperbarui data. Coba lagi!');

            return back()->withInput();
        }
    }

    public function destroy(Request $request, AcademicPeriod $academicPeriod)
    {
        // Proteksi: tidak boleh hapus periode yang sedang aktif
        if ($academicPeriod->is_active) {
            $message = 'Periode "' . $academicPeriod->name . '" sedang aktif dan tidak boleh dihapus.';

            if ($request->expectsJson()) {
                return response()->json(['title' => 'Gagal Menghapus', 'message' => $message], 422);
            }

            ToastMagic::error('Gagal Menghapus', $message);

            return redirect()->route('data-academic-period');
        }

        $academicPeriod->delete();

        $message = 'Periode "' . $academicPeriod->name . '" Berhasil Dihapus.';

        if ($request->expectsJson()) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-academic-period');
    }
}
