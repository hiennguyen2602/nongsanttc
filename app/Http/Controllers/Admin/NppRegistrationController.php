<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NppRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NppRegistrationController extends Controller
{
    public function index(): View
    {
        $registrations = NppRegistration::query()
            ->latest()
            ->paginate(20);

        return view('admin.npp-registrations.index', compact('registrations'));
    }

    public function show(NppRegistration $nppRegistration): View
    {
        $nppRegistration->markViewed();

        return view('admin.npp-registrations.show', compact('nppRegistration'));
    }

    public function destroy(NppRegistration $nppRegistration): RedirectResponse
    {
        $nppRegistration->delete();

        return redirect()
            ->route('admin.npp-registrations.index')
            ->with('success', 'Đã xóa đăng ký Nhà phân phối.');
    }
}
