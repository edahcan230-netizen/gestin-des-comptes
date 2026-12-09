<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use App\Rules\CapitalizedWords;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AgenceController extends Controller
{
    public function index(): View
    {
        return view('agences.index', [
            'agences' => Agence::withCount('comptes')->orderBy('designation')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('agences.create', ['agence' => new Agence]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'alpha_dash', 'unique:agences,code'],
            'designation' => ['required', 'string', 'max:150', 'unique:agences,designation', new CapitalizedWords],
        ], [
            'designation.unique' => 'Cette désignation est déjà utilisée par une autre agence.',
        ]);

        $agence = Agence::create($data);

        return redirect()->route('agences.show', $agence)->with('success', 'Agence créée.');
    }

    public function show(Agence $agence): View
    {
        return view('agences.show', [
            'agence' => $agence->load(['comptes' => fn ($query) => $query->latest()]),
        ]);
    }

    public function edit(Agence $agence): View
    {
        return view('agences.edit', compact('agence'));
    }

    public function update(Request $request, Agence $agence): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'alpha_dash', Rule::unique('agences', 'code')->ignore($agence->code, 'code')],
            'designation' => ['required', 'string', 'max:150', Rule::unique('agences', 'designation')->ignore($agence->code, 'code'), new CapitalizedWords],
        ], [
            'designation.unique' => 'Cette désignation est déjà utilisée par une autre agence.',
        ]);

        if ($agence->comptes()->exists() && $data['code'] !== $agence->code) {
            return back()->withInput()->withErrors(['code' => 'Le code ne peut pas être modifié tant que l’agence possède des comptes.']);
        }

        if ($agence->estCloturee()) {
            return back()->withInput()->withErrors(['agence' => 'Une agence clôturée ne peut plus être modifiée.']);
        }

        $agence->update($data);

        return redirect()->route('agences.show', $agence)->with('success', 'Agence modifiée.');
    }

    public function destroy(Agence $agence): RedirectResponse
    {
        if ($agence->comptes()->exists()) {
            return back()->withErrors(['agence' => 'Une agence ayant des comptes ne peut pas être supprimée. Clôturez-la plutôt.']);
        }

        $agence->delete();

        return redirect()->route('agences.index')->with('success', 'Agence supprimée.');
    }

    public function cloturer(Agence $agence): RedirectResponse
    {
        if ($agence->estCloturee()) {
            return back()->withErrors(['agence' => 'Cette agence est déjà clôturée.']);
        }

        $agence->forceFill(['date_cloture' => now()->toDateString()])->save();

        return back()->with('success', 'Agence clôturée. Elle ne peut plus recevoir de nouveaux comptes.');
    }
}
