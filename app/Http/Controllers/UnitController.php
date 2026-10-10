<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::all();
        return view('units.index', compact('units'));
    }
    public function create()
    {
        return view('units.create', [
            'action' => route('unit.store'),
            'method' => 'POST',
            'unit' => null,
        ]);
    }

    public function store(Request $request)
    {
        //  dd($request->all());
        try {
            $data = $request->validate([
                'name' => 'required',
                'code_unit' => 'required',
                'description' => 'nullable|string|max:255',
                'is_active' => 'required',
            ]);

            Unit::create($data);
            ToastMagic::success('Success', 'Berhasil Membuat Data Unit !');
            return redirect()->route('data-unit');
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

    public function update(Request $request, $id)
    {
        try {
            $unit = Unit::findOrFail($id);

            $rules = [
                'name' => 'required|string|max:50|unique:units,name,' . $id,
                'code_unit' => 'required|string|max:50|unique:units,code_unit,' . $id,
                'description' => 'nullable|string|max:150',
                'is_active' => 'required',
            ];

            $validatedData = $request->validate($rules);

            $unit->update([
                'name' => $validatedData['name'],
                'code_unit' => $validatedData['code_unit'],
                'description' => $validatedData['description'] ?? null,
                'is_active' => $validatedData['is_active'],
            ]);

            ToastMagic::success('Success', 'Berhasil Memperbarui Data Unit!');

            return redirect()->route('data-unit');
        } catch (ValidationException $e) {
            $errors = $e->validator->errors()->all();
            $message = implode("\n", $errors);
            ToastMagic::error('Validasi Gagal', $message);

            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            ToastMagic::error('Error', 'Terjadi kesalahan saat memperbarui data. Coba lagi!');

            return back()->withInput();
        }
    }

    public function destroy(Unit $unit)
    {
        $userCount = $unit->users()->count();
        if ($userCount > 0) {
            ToastMagic::error('Gagal Menghapus', 'Peran "' . $unit->name . '" masih digunakan oleh ' . $userCount . ' pengguna.');

            return redirect()->route('data-role');
        }

        $unit->delete();

        ToastMagic::success('Berhasil', 'Unit "' . $unit->name . '" Berhasil Dihapus.');

        return redirect()->route('data-unit');
    }
}
