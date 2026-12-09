<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use App\Models\Client;
use App\Models\Compte;
use App\Models\CompteCourant;
use App\Models\CompteEpargne;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompteController extends Controller
{
    public function index(): View
    {
        return view('comptes.index', [
            'comptes' => Compte::with(['agence', 'clients'])
                ->latest('date_creation')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('comptes.create', [
            'compte' => new Compte,
            'agences' => Agence::whereNull('date_cloture')->orderBy('designation')->get(),
            'clients' => Client::where('actif', true)->orderBy('nom')->orderBy('prenom')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCompte($request, true);

        $compte = DB::transaction(function () use ($data) {
            $client = Client::whereKey($data['client_id'])->where('actif', true)->firstOrFail();
            $agence = Agence::whereKey($data['agence_code'])->whereNull('date_cloture')->firstOrFail();
            $compteClass = $data['type'] === Compte::TYPE_COURANT ? CompteCourant::class : CompteEpargne::class;

            $compte = $compteClass::create([
                'numero_compte' => $data['numero_compte'],
                'agence_code' => $agence->code,
                'date_creation' => $data['date_creation'],
                'actif' => true,
                'date_cloture' => null,
                'solde' => 0,
                'autorise_pret' => $data['type'] === Compte::TYPE_COURANT ? $data['autorise_pret'] : null,
                'taux' => $data['type'] === Compte::TYPE_EPARGNE ? $data['taux'] : null,
            ]);

            $compte->clients()->attach($client->id, ['titulaire_principal' => true]);

            return $compte;
        });

        return redirect()->route('comptes.show', $compte)->with('success', 'Compte créé avec son titulaire principal.');
    }

    public function show(Compte $compte): View
    {
        return view('comptes.show', [
            'compte' => $compte->load([
                'agence',
                'clients',
                'prets' => fn ($query) => $query->latest(),
                'operations.pret',
                'operations' => fn ($query) => $query->latest(),
            ]),
            'clientsDisponibles' => Client::where('actif', true)
                ->whereDoesntHave('comptes', fn ($query) => $query->where('comptes.id', $compte->id))
                ->orderBy('nom')->orderBy('prenom')->get(),
        ]);
    }

    public function edit(Compte $compte): View
    {
        if (! $compte->actif) {
            return redirect()->route('comptes.show', $compte)->withErrors(['compte' => 'Un compte clôturé ne peut plus être modifié.']);
        }

        return view('comptes.edit', [
            'compte' => $compte,
            'agences' => Agence::whereNull('date_cloture')->orderBy('designation')->get(),
        ]);
    }

    public function update(Request $request, Compte $compte): RedirectResponse
    {
        if (! $compte->actif) {
            return back()->withErrors(['compte' => 'Un compte clôturé ne peut plus être modifié.']);
        }

        $data = $request->validate([
            'numero_compte' => ['required', 'string', 'max:30', Rule::unique('comptes', 'numero_compte')->ignore($compte->id)],
            'agence_code' => ['required', 'string', Rule::exists('agences', 'code')->whereNull('date_cloture')],
            'date_creation' => ['required', 'date'],
            'autorise_pret' => [$compte instanceof CompteCourant ? 'required' : 'nullable', 'boolean'],
            'taux' => [$compte instanceof CompteEpargne ? 'required' : 'nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $compte->update([
            'numero_compte' => $data['numero_compte'],
            'agence_code' => $data['agence_code'],
            'date_creation' => $data['date_creation'],
            'autorise_pret' => $compte instanceof CompteCourant ? $data['autorise_pret'] : null,
            'taux' => $compte instanceof CompteEpargne ? $data['taux'] : null,
        ]);

        return redirect()->route('comptes.show', $compte)->with('success', 'Compte modifié.');
    }

    public function destroy(Compte $compte): RedirectResponse
    {
        $compte->delete();

        return redirect()->route('comptes.index')->with('success', 'Compte supprimé.');
    }

    public function ajouterTitulaire(Request $request, Compte $compte): RedirectResponse
    {
        if (! $compte->actif) {
            return back()->withErrors(['compte' => 'Impossible d’ajouter un titulaire à un compte clôturé.']);
        }

        $data = $request->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'titulaire_principal' => ['nullable', 'boolean'],
        ]);
        $demanderPrincipal = $request->boolean('titulaire_principal');

        DB::transaction(function () use ($data, $compte, $demanderPrincipal) {
            $compteVerrouille = Compte::query()->lockForUpdate()->findOrFail($compte->id);
            $client = Client::whereKey($data['client_id'])->where('actif', true)->firstOrFail();

            if ($compteVerrouille->clients()->whereKey($client->id)->exists()) {
                abort(422, 'Ce client est déjà titulaire de ce compte.');
            }

            $ancienPrincipal = $compteVerrouille->clients()
                ->wherePivot('titulaire_principal', true)
                ->first();
            $nouveauPrincipal = $ancienPrincipal === null || $demanderPrincipal;

            if ($ancienPrincipal !== null && $nouveauPrincipal) {
                $compteVerrouille->clients()->updateExistingPivot(
                    $ancienPrincipal->id,
                    ['titulaire_principal' => false]
                );
            }

            $compteVerrouille->clients()->attach($client->id, ['titulaire_principal' => $nouveauPrincipal]);
        });

        return redirect()->route('comptes.show', $compte)->with('success', 'Titulaire ajouté.');
    }

    public function cloturer(Compte $compte): RedirectResponse
    {
        if (! $compte->actif) {
            return back()->withErrors(['compte' => 'Ce compte est déjà clôturé.']);
        }

        $compte->cloturer();

        return back()->with('success', 'Compte clôturé.');
    }

    public function operation(Request $request, Compte $compte): RedirectResponse
    {
        $data = $request->validate([
            'montant' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:1000000000000'],
            'type' => ['nullable', Rule::in(['pret', 'remboursement'])],
        ]);

        if ($compte instanceof CompteCourant) {
            if (($data['type'] ?? 'pret') === 'remboursement') {
                $remboursement = $request->validate([
                    'pret_id' => ['required', 'integer', Rule::exists('prets', 'id')->where('compte_id', $compte->id)],
                ]);

                $compte->rembourser((int) $remboursement['pret_id'], (float) $data['montant']);
            } else {
                $compte->preter((float) $data['montant']);
            }
        } elseif ($compte instanceof CompteEpargne) {
            if (($data['type'] ?? null) !== null) {
                abort(422, 'Les remboursements ne sont disponibles que sur un compte courant.');
            }

            $compte->epargner((float) $data['montant']);
        } else {
            abort(422, 'Type de compte inconnu.');
        }

        return back()->with('success', 'Opération enregistrée.');
    }

    private function validateCompte(Request $request, bool $creation): array
    {
        return $request->validate([
            'numero_compte' => ['required', 'string', 'max:30', 'unique:comptes,numero_compte'],
            'type' => ['required', Rule::in([Compte::TYPE_COURANT, Compte::TYPE_EPARGNE])],
            'agence_code' => ['required', 'string', Rule::exists('agences', 'code')->whereNull('date_cloture')],
            'date_creation' => ['required', 'date'],
            'client_id' => [$creation ? 'required' : 'nullable', 'integer', Rule::exists('clients', 'id')->where('actif', true)],
            'autorise_pret' => [$request->input('type') === Compte::TYPE_COURANT ? 'required' : 'nullable', 'boolean'],
            'taux' => [$request->input('type') === Compte::TYPE_EPARGNE ? 'required' : 'nullable', 'numeric', 'min:0', 'max:100'],
        ]);
    }
}
