<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSectionRequest;
use App\Http\Requests\UpdateSectionRequest;
use App\Models\Section;
use Illuminate\View\View;

class SectionController extends Controller
{
    public function index(): View
    {
        return view('sections.index', ['sections' => Section::all()]);
    }

    public function create(): View
    {
        return view('sections.create');
    }

    public function store(StoreSectionRequest $request)
    {
        Section::create($request->validated());

        return redirect()->route('sections.index')
            ->with('success', 'Section created successfully.');
    }

    public function show(Section $section): View
    {
        return view('sections.show', ['section' => $section->load('menuItems')]);
    }

    public function edit(Section $section): View
    {
        return view('sections.edit', ['section' => $section]);
    }

    public function update(UpdateSectionRequest $request, Section $section)
    {
        $section->update($request->validated());

        return redirect()->route('sections.index')
            ->with('success', 'Section updated successfully.');
    }

    // Task 4: refuse to delete a section that still has menu items.
    public function destroy(Section $section)
    {
        if ($section->menuItems()->exists()) {
            return redirect()->route('sections.index')
                ->with('error', 'This section still has menu items. Move or delete them first.');
        }

        $section->delete();

        return redirect()->route('sections.index')
            ->with('success', 'Section deleted successfully.');
    }
}
