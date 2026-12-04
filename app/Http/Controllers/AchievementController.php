<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    /**
     * Tampilkan etalase galeri prestasi ekskul untuk publik dan siswa.
     */
    public function index(): View
    {
        $achievements = Achievement::with(['extracurricular.instructor', 'students.user'])
            ->latest('achieved_date')
            ->paginate(12);

        return view('achievements.index', compact('achievements'));
    }
}
