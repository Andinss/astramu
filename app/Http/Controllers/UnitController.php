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
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:255',
                'is_active' => 'required',
            ]);
            
            $data['code_unit'] = Unit::generateCode();
            $data['is_active'] = $request->is_active === 'true' || $request->is_active === '1';

            Unit::create($data);
            ToastMagic::success('Success', 'Berhasil Membuat Data Unit !');
            return redirect()->route('data-unit');
        } catch (ValidationException $e) {
            $message = implode("\n", $e->validator->errors()->all());
            ToastMagic::error('Validasi Gagal', $message);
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
                'name' => 'required|string|max:50|unique:units,name,' . $unit->id,
                'description' => 'nullable|string|max:150',
                'is_active' => 'required',
            ];

            $validatedData = $request->validate($rules);
            $validatedData['is_active'] = $request->is_active === 'true' || $request->is_active === '1';

            $unit->update($validatedData);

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
            ToastMagic::error('Gagal Menghapus', 'Unit "' . $unit->name . '" masih digunakan oleh ' . $userCount . ' pengguna.');

            return redirect()->route('data-unit');
        }

        $unit->delete();

        ToastMagic::success('Berhasil', 'Unit "' . $unit->name . '" Berhasil Dihapus.');

        return redirect()->route('data-unit');
    }
}