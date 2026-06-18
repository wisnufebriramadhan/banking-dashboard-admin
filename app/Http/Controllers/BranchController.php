<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BranchController extends Controller
{
    private function checkAccess()
    {
        if (session('user_role') !== 'ROLE_SUPER_ADMIN') {
            abort(403, 'Unauthorized');
        }
    }

    public function index()
    {
        $branchModel = new Branch();
        $branches = $branchModel->getRows();
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        $this->checkAccess();
        return view('admin.branches.create');
    }

    public function store(Request $request)
    {
        $this->checkAccess();
        $response = Http::withToken(session('spring_boot_token'))
            ->post(config('services.springboot.url') . '/admin/branches', $request->only(['name', 'branchCode']));

        if ($response->successful()) {
            return redirect('/admin/branches')->with('success', 'Branch created successfully');
        }

        return back()->with('error', 'Failed to create branch');
    }
}
