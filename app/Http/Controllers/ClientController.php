<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Rules\CapitalizedWords;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        return view('clients.index', [
            'clients' => Client::withCount('comptes')->orderBy('nom')->orderBy('prenom')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('clients.create', ['client' => new Client]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'numero' => ['required', 'string', 'max:30', 'unique:clients,numero'],
            'nom' => ['required', 'string', 'max:100', new CapitalizedWords],
            'prenom' => ['required', 'string', 'max:100', new CapitalizedWords],
            'lieu_naissance' => ['required', 'string', 'max:150', new CapitalizedWords],
            'date_naissance' => ['required', 'date', 'before:today'],
            'date_inscrit' => ['required', 'date'],
        ]);

        $client = Client::create($data + ['actif' => true, 'date_desactivation' => null]);

        return redirect()->route('clients.show', $client)->with('success', 'Client créé et actif.');
    }

    public function show(Client $client): View
    {
        return view('clients.show', ['client' => $client->load('comptes.agence')]);
    }

    public function edit(Client $client): View
    {
        if (! $client->actif) {
            return redirect()->route('clients.show', $client)->withErrors(['client' => 'Un client désactivé ne peut plus être modifié.']);
        }

        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        if (! $client->actif) {
            return back()->withErrors(['client' => 'Un client désactivé ne peut plus être modifié.']);
        }

        $data = $request->validate([
            'numero' => ['required', 'string', 'max:30', Rule::unique('clients', 'numero')->ignore($client->id)],
            'nom' => ['required', 'string', 'max:100', new CapitalizedWords],
            'prenom' => ['required', 'string', 'max:100', new CapitalizedWords],
            'lieu_naissance' => ['required', 'string', 'max:150', new CapitalizedWords],
            'date_naissance' => ['required', 'date', 'before:today'],
            'date_inscrit' => ['required', 'date'],
        ]);

        $client->update($data);

        return redirect()->route('clients.show', $client)->with('success', 'Client modifié.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        if ($client->comptes()->exists()) {
            return back()->withErrors(['client' => 'Un client lié à un compte ne peut pas être supprimé. Désactivez-le plutôt.']);
        }

        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client supprimé.');
    }

    public function desactiver(Client $client): RedirectResponse
    {
        if (! $client->actif) {
            return back()->withErrors(['client' => 'Ce client est déjà désactivé.']);
        }

        $client->desactiver();

        return back()->with('success', 'Client désactivé.');
    }
}
