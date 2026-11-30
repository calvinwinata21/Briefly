<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBriefRequest;
use App\Models\Brief;
use App\Models\User;
use App\Services\AiAgentOrchestrator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BriefController extends Controller
{
    /**
     * Display the brief submission form.
     */
    public function create(): View
    {
        return view('requester.create-brief');
    }

    /**
     * Store a new brief and trigger AI Agent Orchestration.
     */
    public function store(StoreBriefRequest $request, AiAgentOrchestrator $orchestrator): RedirectResponse
    {
        $user = Auth::user();
        $division = $request->input('division') ?: ($user?->division ?: 'Acara');

        $brief = Brief::create([
            'user_id' => $user?->id ?? 3,
            'division' => $division,
            'event_title' => $request->input('event_title'),
            'raw_brief_text' => $request->input('raw_brief_text'),
            'tone' => $request->input('tone', 'casual_energetic'),
            'status' => 'pending',
        ]);

        $result = $orchestrator->process($brief);

        if ($result['status'] === 'incomplete_data') {
            return redirect()->route('requester.history')
                ->with('warning', "Brief ditolak karena data tidak lengkap: {$result['message']}");
        }

        return redirect()->route('requester.history')
            ->with('success', 'Brief berhasil diproses oleh Agen AI! Draf kini diteruskan ke Lead Designer untuk peninjauan (HITL).');
    }

    /**
     * Display the brief revision form with previous rejected draft context.
     */
    public function revise(Brief $brief): View
    {
        $brief->load(['latestDraft', 'user']);

        return view('requester.create-brief', [
            'reviseBrief' => $brief,
        ]);
    }

    /**
     * Submit revised brief and re-run AI Agent Orchestration.
     */
    public function submitRevision(StoreBriefRequest $request, Brief $brief, AiAgentOrchestrator $orchestrator): RedirectResponse
    {
        $brief->update([
            'event_title' => $request->input('event_title'),
            'raw_brief_text' => $request->input('raw_brief_text'),
            'tone' => $request->input('tone', $brief->tone ?? 'casual_energetic'),
            'status' => 'pending',
        ]);

        $result = $orchestrator->process($brief);

        if ($result['status'] === 'incomplete_data') {
            return redirect()->route('requester.show', $brief)
                ->with('warning', "Revisi brief ditolak karena data masih tidak lengkap: {$result['message']}");
        }

        return redirect()->route('requester.show', $brief)
            ->with('success', 'Revisi brief berhasil diproses oleh Agen AI! Draf telah diperbarui dan diteruskan ke Lead Designer untuk peninjauan (HITL).');
    }

    /**
     * Display history of briefs for monitoring status.
     */
    public function index(): View
    {
        $user = Auth::user();

        $query = Brief::with(['mediaDrafts', 'user'])->latest();

        if ($user && $user->role === 'requester') {
            $query->where('user_id', $user->id);
        }

        $briefs = $query->paginate(10);

        return view('requester.history', compact('briefs'));
    }

    /**
     * Display specific brief details.
     */
    public function show(Brief $brief): View
    {
        $brief->load(['mediaDrafts.reviewer', 'user']);

        return view('requester.show-brief', compact('brief'));
    }

    /**
     * Remove the specified brief and its associated drafts from history.
     */
    public function destroy(Brief $brief): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role === 'requester' && $brief->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus brief ini.');
        }

        $title = $brief->event_title;
        $brief->delete();

        return redirect()->route('requester.history')
            ->with('success', "Riwayat brief \"{$title}\" berhasil dihapus.");
    }

    /**
     * Clear all brief history for the current scope.
     */
    public function destroyAll(): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $query = Brief::query();
        if ($user && $user->role === 'requester') {
            $query->where('user_id', $user->id);
        }

        $briefs = $query->get();
        $count = $briefs->count();

        foreach ($briefs as $brief) {
            $brief->delete();
        }

        return redirect()->route('requester.history')
            ->with('success', "Berhasil menghapus seluruh riwayat brief ({$count} data).");
    }
}
