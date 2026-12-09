<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Support\Validation\FieldRules;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::withCount('users')->get();
        return view('units.index', compact('units'));
    }

    public function create()
    {
        return view('units.create', [
            'action' => route('unit.store'),
            'method' => 'POST',
            'unit' => null,
            'generatedCode' => Unit::generateCode(),
        ]);
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => array_merge(FieldRules::personName(100), [Rule::unique('units', 'name')]),
                'description' => FieldRules::freeText(255, 2, false),
                'is_active' => ['required', 'boolean'],
            ]);
            
            $data['code_unit'] = Unit::generateCode();
            $data['is_active'] = $request->is_active === 'true' || $request->is_active === '1';

            Unit::create($data);
            ToastMagic::success('Success', 'Berhasil Membuat Data Unit !');
            return redirect()->route('data-unit');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Gagal membuat data!');
            return back()->withInput();
        }
    }

    public function edit(Unit $unit)
    {
        return view('units.edit', [
            'action' => route('unit.update', $unit),
            'method' => 'PUT',
            'unit' => $unit,
        ]);
    }

    public function update(Request $request, Unit $unit)
    {
        try {
            $rules = [
                'name' => array_merge(FieldRules::personName(100), [Rule::unique('units', 'name')->ignore($unit->id)]),
                'description' => FieldRules::freeText(255, 2, false),
                'is_active' => ['required', 'boolean'],
            ];

            $validatedData = $request->validate($rules);
            $validatedData['is_active'] = $request->is_active === 'true' || $request->is_active === '1';

            $unit->update($validatedData);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Unit!');

            return redirect()->route('data-unit');
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->all();
            $message = implode("\n", $errors);
            ToastMagic::error('Validasi Gagal', 'Periksa kembali field yang ditandai merah.');

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Terjadi kesalahan saat memperbarui data. Coba lagi!');

            return back()->withInput();
        }
    }

    public function destroy(Request $request, Unit $unit)
    {
        $wantsJson = $request->expectsJson();

        $userCount = $unit->users()->count();
        if ($userCount > 0) {
            $message = 'Unit "' . $unit->name . '" masih digunakan oleh ' . $userCount . ' pengguna.';

            if ($wantsJson) {
                return response()->json(['title' => 'Gagal Menghapus', 'message' => $message], 422);
            }

            ToastMagic::error('Gagal Menghapus', $message);

            return redirect()->route('data-unit');
        }

        $name = $unit->name;
        $unit->delete();

        $message = 'Unit "' . $name . '" Berhasil Dihapus.';

        if ($wantsJson) {
            return response()->json(['title' => 'Berhasil', 'message' => $message]);
        }

        ToastMagic::success('Berhasil', $message);

        return redirect()->route('data-unit');
    }
}