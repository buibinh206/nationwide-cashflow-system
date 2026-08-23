<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Vault;
use Illuminate\Http\Request;

class VaultController extends Controller
{
    public function create(Branch $branch)
    {
        return view('admin.vaults.create', compact('branch'));
    }

    public function store(Request $request, Branch $branch)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:vaults',
            'name' => 'required|string|max:255',
            'min_cash_limit' => 'required|numeric|min:0',
            'max_cash_limit' => 'required|numeric|min:0|gte:min_cash_limit',
        ]);

        $branch->vaults()->create($request->all());

        return redirect()->route('admin.branches.show', $branch)->with('success', 'Thêm kho quỹ thành công.');
    }

    public function edit(Branch $branch, Vault $vault)
    {
        return view('admin.vaults.edit', compact('branch', 'vault'));
    }

    public function update(Request $request, Branch $branch, Vault $vault)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:vaults,code,' . $vault->id,
            'name' => 'required|string|max:255',
            'min_cash_limit' => 'required|numeric|min:0',
            'max_cash_limit' => 'required|numeric|min:0|gte:min_cash_limit',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $vault->update($data);

        return redirect()->route('admin.branches.show', $branch)->with('success', 'Cập nhật kho quỹ thành công.');
    }

    public function destroy(Branch $branch, Vault $vault)
    {
        $vault->delete();
        return redirect()->route('admin.branches.show', $branch)->with('success', 'Đã xóa kho quỹ thành công.');
    }
}
