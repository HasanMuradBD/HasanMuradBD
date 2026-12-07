<?php
namespace App\Http\Controllers;

use App\Models\Test;
use App\Models\TestAttempt;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PracticeTestController extends Controller
{
    private const MODULE_ORDER = ['listening', 'reading', 'writing', 'speaking'];

    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $tests = Test::where('is_active', true)
            ->whereIn('module', self::MODULE_ORDER)
            ->orderBy('set_number')
            ->get(['id', 'title', 'series', 'set_number', 'module', 'duration_minutes', 'total_questions']);

        // Best (highest) band the user has achieved per test.
        $bestBands = TestAttempt::where('user_id', $userId)
            ->where('status', 'completed')
            ->whereNotNull('overall_band')
            ->selectRaw('test_id, MAX(overall_band) as band')
            ->groupBy('test_id')
            ->pluck('band', 'test_id');

        // Group: series → set_number → [modules]
        $seriesMap = [];
        foreach ($tests as $t) {
            $seriesName = $t->series ?: 'IELTS Practice';
            $setNo      = $t->set_number ?: 1;

            $seriesMap[$seriesName][$setNo][$t->module] = [
                'test_id'          => $t->id,
                'title'            => $t->title,
                'duration_minutes' => $t->duration_minutes,
                'total_questions'  => $t->total_questions,
                'band'             => isset($bestBands[$t->id]) ? (float) $bestBands[$t->id] : null,
            ];
        }

        // Shape into ordered arrays for the front end.
        $series = [];
        foreach ($seriesMap as $seriesName => $sets) {
            ksort($sets);
            $setList = [];
            foreach ($sets as $setNo => $modules) {
                $bands = array_values(array_filter(array_map(fn ($m) => $m['band'], $modules), fn ($b) => $b !== null));
                $overall = count($bands) ? round(array_sum($bands) / count($bands) * 2) / 2 : null;

                $moduleList = [];
                foreach (self::MODULE_ORDER as $mod) {
                    $moduleList[] = [
                        'module'    => $mod,
                        'available' => isset($modules[$mod]),
                        'test_id'   => $modules[$mod]['test_id'] ?? null,
                        'band'      => $modules[$mod]['band'] ?? null,
                    ];
                }

                $setList[] = [
                    'set_number' => $setNo,
                    'label'      => "Test {$setNo}",
                    'overall'    => $overall,
                    'modules'    => $moduleList,
                ];
            }
            $series[] = ['name' => $seriesName, 'sets' => $setList];
        }

        return Inertia::render('PracticeTests', ['series' => $series]);
    }
}
