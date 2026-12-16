<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user && $user->role === 'validator') {
            return redirect()->route('validator.dashboard');
        }

        if ($user && ($user->role === 'data_entry' || ($user->role === 'super_admin' && $request->query('view') === 'data_entry'))) {
            return $this->dataEntry();
        }

        $totalPengguna = User::count();
        $totalPertanyaan = Faq::count();
        $menungguValidasi = Faq::where('status', 'menunggu')->count();
        $dipublikasikan = Faq::where('status', 'terbit')->count();

        $aktivitasTerbaru = ActivityLog::with('user')->latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'totalPengguna',
            'totalPertanyaan',
            'menungguValidasi',
            'dipublikasikan',
            'aktivitasTerbaru'
        ));
    }

    /**
     * Dashboard khusus peran Penyusun Informasi (Data Entry)
     */
    public function dataEntry()
    {
        $totalDraft = Faq::where('status', 'draf')->count();
        $menungguValidasi = Faq::where('status', 'menunggu')->count();
        $perluRevisi = Faq::where('status', 'revisi')->count();
        $categories = Category::orderBy('nama', 'asc')->get();

        return view('dashboard.data_entry', compact(
            'totalDraft',
            'menungguValidasi',
            'perluRevisi',
            'categories'
        ));
    }
}
