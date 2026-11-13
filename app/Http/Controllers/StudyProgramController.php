<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use App\Models\Unit;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudyProgramController extends Controller
{
    public function index()
    {
        $studyPrograms = StudyProgram::with('unit')
            ->orderBy('code')
            ->get();

        return view('study-program.index', [
            'studyPrograms' => $studyPrograms,
            'totalStudyPrograms' => $studyPrograms->count(),
            'activeStudyPrograms' => $studyPrograms->where('is_active', true)->count(),
            'inactiveStudyPrograms' => $studyPrograms->where('is_active', false)->count(),
        ]);
    }

    public function create()
    {
        return view('study-program.create', [
            'action' => route('study-program.store'),
            'method' => 'POST',
            'studyProgram' => null,
            'units' => Unit::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate($this->rules());

            StudyProgram::create($validatedData);

            ToastMagic::success('Success', 'Berhasil Membuat Data Program Studi!');

            return redirect()->route('data-study-program');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());

            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal membuat data program studi!');

            return back()->withInput();
        }
    }

    public function edit(StudyProgram $studyProgram)
    {
        return view('study-program.edit', [
            'action' => route('study-program.update', $studyProgram),
            'method' => 'PUT',
            'studyProgram' => $studyProgram,
            'units' => Unit::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, StudyProgram $studyProgram)
    {
        try {
            $validatedData = $request->validate($this->rules($studyProgram));

            $studyProgram->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Program Studi!');

            return redirect()->route('data-study-program');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());

            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Terjadi kesalahan saat memperbarui data. Coba lagi!');

            return back()->withInput();
        }
    }

    public function destroy(StudyProgram $studyProgram)
    {
        $studyProgram->delete();

        ToastMagic::success('Berhasil', 'Program Studi "' . $studyProgram->name . '" Berhasil Dihapus.');

        return redirect()->route('data-study-program');
    }

    private function rules(?StudyProgram $studyProgram = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('study_programs', 'name')->ignore($studyProgram?->id),
            ],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('study_programs', 'code')->ignore($studyProgram?->id),
            ],
            'unit_id' => ['required', 'uuid', 'exists:units,id'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
