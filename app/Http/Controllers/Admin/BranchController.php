<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::withCount('vaults')->orderBy('created_at', 'desc')->get();
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        return view('admin.branches.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:branches',
            'name' => 'required|string|max:255',
            'type' => 'required|in:CN,PGD',
            'image_url' => 'nullable|string|max:2048',
            'image_file' => 'nullable|image|max:5120', // Max 5MB
            'province' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'hotline' => 'nullable|string|max:255',
        ]);

        $data = $request->all();

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('branches', 'public');
            $data['image_url'] = '/storage/' . $path;
        }

        Branch::create($data);

        return redirect()->route('admin.branches.index')->with('success', 'Thêm chi nhánh/PGD thành công.');
    }

    public function show(Branch $branch)
    {
        $branch->load('vaults');
        return view('admin.branches.show', compact('branch'));
    }

    public function edit(Branch $branch)
    {
        return view('admin.branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:branches,code,' . $branch->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:CN,PGD',
            'image_url' => 'nullable|string|max:2048',
            'image_file' => 'nullable|image|max:5120',
            'province' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'hotline' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        
        if ($request->hasFile('image_file')) {
            // Optionally delete old file here if it exists in storage
            $path = $request->file('image_file')->store('branches', 'public');
            $data['image_url'] = '/storage/' . $path;
        }

        $branch->update($data);

        return redirect()->route('admin.branches.index')->with('success', 'Cập nhật chi nhánh thành công.');
    }

    public function destroy(Branch $branch)
    {
        // Actually we might just toggle is_active instead of hard delete, 
        // but for a resource controller destroy is fine, let's hard delete or maybe toggle.
        // I will do a hard delete for simplicity, but if it has relations, they cascade.
        $branch->delete();
        return redirect()->route('admin.branches.index')->with('success', 'Đã xóa chi nhánh thành công.');
    }
}
