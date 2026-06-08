<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Step;
use App\Models\User;
use App\Models\StepCompletion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Helper to get or login the default test user for seamless preview.
     */
    protected function getTestUser()
    {
        if (Auth::check()) {
            return Auth::user();
        }

        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'xp' => 0
            ]
        );

        Auth::login($user);
        return $user;
    }

    /**
     * Display the course main page.
     */
    public function index($slug = null)
    {
        $user = $this->getTestUser();

        // Get all topics with steps
        $topics = Topic::with('steps')->orderBy('order')->get();

        // Count total steps
        $allSteps = Step::orderBy('order')->get();
        $totalSteps = $allSteps->count();

        // Get active step
        $activeStep = null;
        if ($slug) {
            $activeStep = Step::where('slug', $slug)->first();
        }

        if (!$activeStep) {
            $activeStep = $allSteps->first();
        }

        // Get completed step IDs for current user
        $completedStepIds = StepCompletion::where('user_id', $user->id)
            ->pluck('step_id')
            ->toArray();

        $completedCount = count($completedStepIds);

        // Progress percentage
        $progressPercent = $totalSteps > 0 ? round(($completedCount / $totalSteps) * 100) : 0;

        // Find previous and next steps
        $prevStep = null;
        $nextStep = null;

        foreach ($allSteps as $index => $step) {
            if ($step->id === $activeStep->id) {
                $prevStep = $allSteps[$index - 1] ?? null;
                $nextStep = $allSteps[$index + 1] ?? null;
                break;
            }
        }

        return view('course.index', compact(
            'user',
            'topics',
            'activeStep',
            'completedStepIds',
            'completedCount',
            'totalSteps',
            'progressPercent',
            'prevStep',
            'nextStep'
        ));
    }

    /**
     * Complete step via AJAX or form.
     */
    public function complete(Request $request, Step $step)
    {
        $user = $this->getTestUser();

        // Check if already completed
        $alreadyCompleted = StepCompletion::where('user_id', $user->id)
            ->where('step_id', $step->id)
            ->exists();

        $addedXp = 0;

        if (!$alreadyCompleted) {
            // Record completion
            StepCompletion::create([
                'user_id' => $user->id,
                'step_id' => $step->id,
                'completed_at' => now(),
            ]);

            // Add XP
            $addedXp = $step->xp_reward;
            $user->increment('xp', $addedXp);
        }

        // Re-calculate stats
        $totalSteps = Step::count();
        $completedCount = StepCompletion::where('user_id', $user->id)->count();
        $progressPercent = $totalSteps > 0 ? round(($completedCount / $totalSteps) * 100) : 0;

        // Get next step slug for redirection/navigation
        $allSteps = Step::orderBy('order')->get();
        $nextStep = null;
        foreach ($allSteps as $index => $s) {
            if ($s->id === $step->id) {
                $nextStep = $allSteps[$index + 1] ?? null;
                break;
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Step completed successfully!',
                'added_xp' => $addedXp,
                'total_xp' => $user->xp,
                'completed_count' => $completedCount,
                'total_steps' => $totalSteps,
                'progress_percent' => $progressPercent,
                'next_step_url' => $nextStep ? route('course.show', $nextStep->slug) : null,
            ]);
        }

        if ($nextStep) {
            return redirect()->route('course.show', $nextStep->slug)
                ->with('toast', "+{$addedXp} XP ⚡ Step Selesai!");
        }

        return redirect()->back()->with('toast', "+{$addedXp} XP ⚡ Semua Step Selesai!");
    }

    /**
     * Reset user progress for testing.
     */
    public function reset()
    {
        $user = $this->getTestUser();

        // Delete completions
        StepCompletion::where('user_id', $user->id)->delete();

        // Reset XP
        $user->update(['xp' => 0]);

        return redirect()->route('course.index')
            ->with('toast', 'Progress belajar berhasil di-reset!');
    }
}
