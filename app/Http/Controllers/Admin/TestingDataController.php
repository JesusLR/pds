<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestCaseItem;
use App\Models\TestExecution;
use App\Models\TestModule;
use Illuminate\View\View;

class TestingDataController extends Controller
{
    public function modules(): View
    {
        $modules = TestModule::query()->latest()->get();
        $totalModules = $modules->count();
        $highPriority = $modules->where('priority', 'alta')->count();
        $coverage = $this->coveragePercentage();

        return view('admin.modules', [
            'modules' => $modules,
            'totalModules' => $totalModules,
            'highPriority' => $highPriority,
            'coverage' => $coverage,
        ]);
    }

    public function cases(): View
    {
        $cases = TestCaseItem::query()
            ->with('module:id,name')
            ->latest()
            ->get();

        return view('admin.cases', [
            'cases' => $cases,
        ]);
    }

    public function executions(): View
    {
        $executions = TestExecution::query()
            ->with('module:id,name')
            ->orderByDesc('executed_at')
            ->orderByDesc('id')
            ->limit(30)
            ->get();

        return view('admin.executions', [
            'executions' => $executions,
        ]);
    }

    protected function coveragePercentage(): int
    {
        $totalExecutions = TestExecution::query()->count();

        if ($totalExecutions === 0) {
            return 0;
        }

        $approvedExecutions = TestExecution::query()
            ->where('result', 'aprobado')
            ->count();

        return (int) round(($approvedExecutions / $totalExecutions) * 100);
    }
}