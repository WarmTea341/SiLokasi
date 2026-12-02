<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Assessment;
use App\Models\BordaResult;
use App\Models\Criterion;
use App\Models\FinalDecision;
use App\Models\TopsisResult;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $statistics = [
            'users' => User::count(),
            'alternatives' => Alternative::count(),
            'criteria' => Criterion::count(),
            'assessments' => Assessment::count(),
            'topsis' => TopsisResult::count(),
            'votes' => Vote::count(),
            'borda' => BordaResult::count(),
            'decisions' => FinalDecision::count(),
        ];

        $criteria = Criterion::orderBy('code')->get();

        $ranking = BordaResult::with('alternative')
            ->orderBy('rank')
            ->limit(5)
            ->get();

        $weightCheck = DB::table('v_criteria_weight_check')->first();

        $roleLabels = [
            'anggota' => 'Staf Pemasaran',
            'koordinator' => 'Manajer Operasional',
            'ketua' => 'Pemilik Usaha',
        ];

        return view('dashboard.index', compact(
            'statistics',
            'criteria',
            'ranking',
            'weightCheck',
            'roleLabels'
        ));
    }
}