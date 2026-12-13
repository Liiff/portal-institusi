<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', StudyProgram::class);
        $q = trim((string) $request->query('q', ''));

        $studyPrograms = StudyProgram::query()
            ->when($q !== '', fn ($query) => $query->whereLike('name', "%{$q}%")->orWhereLike('department', "%{$q}%")->orWhereLike('description', "%{$q}%"))
            ->orderBy('department')->orderBy('sort_order')
            ->paginate(10)->withQueryString();

        return view('admin.study-programs.index', compact('studyPrograms', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', StudyProgram::class);

        return view('admin.study-programs.create', ['studyProgram' => new StudyProgram]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::create($request->validated() + ['sort_order' => $request->input('sort_order', 0)]);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil disimpan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        $this->authorize('update', $studyProgram);

        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update($request->validated());

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('delete', $studyProgram);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
