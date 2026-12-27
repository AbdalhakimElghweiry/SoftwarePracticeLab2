<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSectionRequest;
use App\Http\Requests\UpdateSectionRequest;
use App\Models\Section;
use Illuminate\View\View;

/**
 * Manage menu sections (e.g. Starters, Drinks). Anyone can list and view
 * them; creating, editing and deleting require an employee login.
 */
class SectionController extends Controller
{
    /**
     * List all sections.
     */
    public function index(): View
    {
        return view('sections.index', ['sections' => Section::all()]);
    }

    /**
     * Show the "add section" form.
     */
    public function create(): View
    {
        return view('sections.create');
    }

    /**
     * Save a new section. The input is validated by StoreSectionRequest.
     */
    public function store(StoreSectionRequest $request)
    {
        // Insert the record.
        Section::create($request->validated());

        // Back to the list with a success message.
        return redirect()->route('sections.index')
            ->with('success', 'Section created successfully.');
    }

    /**
     * Show one section together with its menu items.
     */
    public function show(Section $section): View
    {
        return view('sections.show', ['section' => $section->load('menuItems')]);
    }

    /**
     * Show the edit form for a section.
     */
    public function edit(Section $section): View
    {
        return view('sections.edit', ['section' => $section]);
    }

    /**
     * Save changes to a section. The input is validated by UpdateSectionRequest.
     */
    public function update(UpdateSectionRequest $request, Section $section)
    {
        // Update the record.
        $section->update($request->validated());

        // Back to the list with a success message.
        return redirect()->route('sections.index')
            ->with('success', 'Section updated successfully.');
    }

    // Task 4: refuse to delete a section that still has menu items.
    public function destroy(Section $section)
    {
        // Stop here if any menu item still belongs to this section.
        if ($section->menuItems()->exists()) {
            return redirect()->route('sections.index')
                ->with('error', 'This section still has menu items. Move or delete them first.');
        }

        // The section is empty, so it is safe to delete.
        $section->delete();

        // Back to the list with a success message.
        return redirect()->route('sections.index')
            ->with('success', 'Section deleted successfully.');
    }
}
