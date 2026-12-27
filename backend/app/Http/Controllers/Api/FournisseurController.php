<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fournisseur;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class FournisseurController extends Controller
{
    /**
     * Liste les fournisseurs accessibles depuis un site.
     */
    public function index(Request $request)
    {
        $siteId = $request->route('site');

        if (!ctype_digit((string) $siteId) || (int) $siteId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant de site invalide.',
            ], 400);
        }

        $siteId = (int) $siteId;

        if (!Site::where('id', $siteId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Le site demandé n’existe pas.',
            ], 404);
        }

        $fournisseurs = Fournisseur::with([
            'contacts',
        ])
        ->where(function ($query) use ($siteId) {
            $query->whereNull('site_id')
                ->orWhere('site_id', $siteId);
        })
        ->orderBy('raison_sociale')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $fournisseurs,
        ]);
    }

    /**
     * Crée un fournisseur commun ou propre à un site.
     */
    public function store(Request $request)
    {
        $siteId = $request->route('site');

        if (!ctype_digit((string) $siteId) || (int) $siteId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant de site invalide.',
            ], 400);
        }

        $siteId = (int) $siteId;

        if (!Site::where('id', $siteId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Le site demandé n’existe pas.',
            ], 404);
        }

        $administrateurGlobal = $request->user()
            ->roles()
            ->where('roles.code', 'ADMIN')
            ->whereNull('utilisateur_role.site_id')
            ->where('roles.actif', true)
            ->exists();

        if ($request->exists('site_id') && $request->input('site_id') === null && !$administrateurGlobal) {
            return response()->json([
                'success' => false,
                'message' => 'Seul un administrateur global peut créer un fournisseur commun.',
            ], 403);
        }
        
        $validated = $request->validate([
            'site_id' => ['nullable', 'integer', Rule::in([$siteId])],
            'code' => ['required', 'string', 'max:50', 'unique:fournisseurs,code'],
            'raison_sociale' => ['required', 'string', 'max:255'],
            'nom_commercial' => ['nullable', 'string', 'max:255'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'complement_adresse' => ['nullable', 'string', 'max:255'],
            'code_postal' => ['nullable', 'string', 'max:20'],
            'ville' => ['nullable', 'string', 'max:100'],
            'pays' => ['nullable', 'string', 'max:100'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:191'],
            'site_web' => ['nullable', 'string', 'max:255'],
            'numero_fiscal' => ['nullable', 'string', 'max:100'],
            'observations' => ['nullable', 'string'],
            'actif' => ['sometimes', 'boolean'],
        ]);

        $fournisseur = DB::transaction(function () use ($validated, $siteId) {
            $validated['site_id'] = $validated['site_id'] ?? $siteId;

            return Fournisseur::create($validated);
        });

        return response()->json([
            'success' => true,
            'message' => 'Fournisseur créé avec succès.',
            'data' => $fournisseur,
        ], 201);
    }

    /**
     * Modifie un fournisseur.
     */
    public function update(Request $request)
    {
        $siteId = $request->route('site');
        $fournisseurId = $request->route('fournisseur');

        if (!ctype_digit((string) $siteId) || (int) $siteId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant de site invalide.',
            ], 400);
        }

        $siteId = (int) $siteId;

        if (!Site::where('id', $siteId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Le site demandé n’existe pas.',
            ], 404);
        }

        $fournisseur = Fournisseur::find($fournisseurId);

        if (!$fournisseur) {
            return response()->json([
                'success' => false,
                'message' => 'Fournisseur introuvable.',
            ], 404);
        }

        $administrateurGlobal = $request->user()
            ->roles()
            ->where('roles.code', 'ADMIN')
            ->whereNull('utilisateur_role.site_id')
            ->where('roles.actif', true)
            ->exists();

        // Vérifier que le fournisseur est commun ou appartient au site.
        if ($fournisseur->site_id !== null
            && (int) $fournisseur->site_id !== $siteId) {
            return response()->json([
                'success' => false,
                'message' => 'Ce fournisseur n’appartient pas à ce site.',
            ], 403);
        }

        // Seul un administrateur global peut modifier un fournisseur commun.
        if ($fournisseur->site_id === null && !$administrateurGlobal) {
            return response()->json([
                'success' => false,
                'message' => 'Seul un administrateur global peut modifier un fournisseur commun.',
            ], 403);
        }

        $validated = $request->validate([
            'code' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('fournisseurs', 'code')->ignore($fournisseur->id),
            ],
            'raison_sociale' => ['sometimes', 'required', 'string', 'max:255'],
            'nom_commercial' => ['sometimes', 'nullable', 'string', 'max:255'],
            'adresse' => ['sometimes', 'nullable', 'string', 'max:255'],
            'complement_adresse' => ['sometimes', 'nullable', 'string', 'max:255'],
            'code_postal' => ['sometimes', 'nullable', 'string', 'max:20'],
            'ville' => ['sometimes', 'nullable', 'string', 'max:100'],
            'pays' => ['sometimes', 'nullable', 'string', 'max:100'],
            'telephone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'email' => ['sometimes', 'nullable', 'email', 'max:191'],
            'site_web' => ['sometimes', 'nullable', 'string', 'max:255'],
            'numero_fiscal' => ['sometimes', 'nullable', 'string', 'max:100'],
            'observations' => ['sometimes', 'nullable', 'string'],
            'actif' => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($fournisseur, $validated) {
            $fournisseur->update($validated);
        });

        return response()->json([
            'success' => true,
            'message' => 'Fournisseur modifié avec succès.',
            'data' => $fournisseur->fresh(),
        ]);
    }

    /**
     * Supprime un fournisseur.
     */
    public function destroy(Request $request)
    {
        $siteId = $request->route('site');
        $fournisseurId = $request->route('fournisseur');

        if (!ctype_digit((string) $siteId) || (int) $siteId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant de site invalide.',
            ], 400);
        }

        $siteId = (int) $siteId;

        if (!Site::where('id', $siteId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Le site demandé n’existe pas.',
            ], 404);
        }

        $fournisseur = Fournisseur::find($fournisseurId);

        if (!$fournisseur) {
            return response()->json([
                'success' => false,
                'message' => 'Fournisseur introuvable.',
            ], 404);
        }

        $administrateurGlobal = $request->user()
            ->roles()
            ->where('roles.code', 'ADMIN')
            ->whereNull('utilisateur_role.site_id')
            ->where('roles.actif', true)
            ->exists();

        if ($fournisseur->site_id !== null
            && (int) $fournisseur->site_id !== $siteId) {
            return response()->json([
                'success' => false,
                'message' => 'Ce fournisseur n’appartient pas à ce site.',
            ], 403);
        }

        if ($fournisseur->site_id === null && !$administrateurGlobal) {
            return response()->json([
                'success' => false,
                'message' => 'Seul un administrateur global peut supprimer un fournisseur commun.',
            ], 403);
        }

        try {
            $fournisseur->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de supprimer ce fournisseur car il est utilisé dans d’autres données.',
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => 'Fournisseur supprimé avec succès.',
        ]);
    }
}