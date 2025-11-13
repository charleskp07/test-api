<?php

namespace App\Http\Controllers\Api\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompetitionController extends Controller
{
    public function index()
    {
        try {
            // Récupérer l'utilisateur connecté
            $user = Auth::user();

            // Récupérer uniquement les compétitions qu'il a créées
            $competitions = Competition::with('user')
                ->where('user_id', $user->id)->orderBy('name', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Liste des compétitions créées par cet utilisateur récupérée avec succès',
                'data' => $competitions
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des compétitions',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function store(Request $request)
    {

        $file = $request->file('image');

        if ($file)
            $path = $file->store('competitions/image', 'public');


        $data = [
            'user_id' => Auth::user()->id,
            'image' => $file ? $path : null,
            'name' => $request->name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'vote_value' => $request->vote_value,
        ];


        try {

            $competition = Competition::create($data);

            return response()->json([
                'status' => true,
                'message' => 'Compétition créée avec succès',
                'data' => $competition
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Erreur lors de la création',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function show(string $id)
    {
        $competition = Competition::with('user')->find($id);


        if (!$competition) {
            return response()->json([
                'status' => false,
                'message' => 'Compétition non trouvée'
            ], 404);
        }

        try {

            return response()->json([
                'status' => true,
                'message' => 'Compétition trouvée avec succès',
                'data' => $competition
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Erreur lors de la récupération',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function update(Request $request, string $id)
    {
        $competition = Competition::find($id);

        $data = [
            'user_id' => Auth::user()->id,
            'name' => $request->name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'vote_value' => $request->vote_value,
        ];

        if (isset($path))
            $data['image'] = $path;

        try {

            $competition->update($data);

            return response()->json([
                'message' => 'Compétition mise à jour avec succès !',
                'data'    => $competition->load('user')
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'error'   => 'Erreur lors de la mise à jour de la compétition.',
                'details' => $th->getMessage(),
            ], 500);
        }

    }


    public function destroy(string $id)
    {
        $competition = Competition::findOrFail($id);

        try {

            $competition->delete();

            return response()->json([
                'message' => 'Compétition supprimée avec succès !'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => 'Erreur lors de la suppression de la compétition.',
                'details' => $th->getMessage(),
            ], 500);
        }
    }

}
