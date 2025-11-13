<?php

namespace App\Http\Controllers\Api\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidateController extends Controller
{
    public function index()
    {
        try {

            $user = Auth::user();

            $candidates = Candidate::whereHas('competition', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->with('competition')->orderBy('last_name', 'asc')->get();

            return response()->json([
                'success' => true,
                'message' => 'Liste des candidats récupérée avec succès',
                'data' => $candidates
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des candidats',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    public function store(Request $request)
    {
        $file = $request->file('photo');

        if ($file)
            $path = $file->store('candidates/photo', 'public');

        $data = [
            'competition_id' => $request->competition_id,
            'photo' => $file ? $path : null,
            'photo' => $request->photo,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'height' => $request->height,
            'weight' => $request->weight,
            'nationality' => $request->nationality,
            'accumulated_vote' => $request->accumulated_vote ? $request->accumulated_vote : 0,
            'description' => $request->description,
        ];


        try {

            $candidate = Candidate::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Candidat créée avec succès',
                'data' => $candidate
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    public function show(string $id)
    {
        $candidate = Candidate::find($id);


        if (!$candidate) {
            return response()->json([
                'success' => false,
                'message' => 'Candidat non trouvée'
            ], 404);
        }

        try {

            return response()->json([
                'success' => true,
                'message' => 'Candidat trouvée avec succès',
                'data' => $candidate
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    public function update(Request $request, string $id)
    {
        $candidate = Candidate::find($id);

        if (!$candidate) {
            return response()->json([
                'message' => 'Candidat(e) non trouvée'
            ]);
        }

        $data = [
            'competition_id' => $request->competition_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'height' => $request->height,
            'weight' => $request->weight,
            'nationality' => $request->nationality,
            'accumulated_vote' => $request->accumulated_vote ? $request->accumulated_vote : $candidate->accumulated_vote,
            'description' => $request->description,
        ];

        if (isset($path))
            $data['photo'] = $path;


        try {

            $candidate->update($data);

            return response()->json([
                'message' => 'Candidat mise à jour avec succès !',
                'data'    => $candidate
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'error'   => 'Erreur lors de la mise à jour de la Candidat.',
                'details' => $th->getMessage(),
            ], 500);
        }
    }



    public function destroy(string $id)
    {
        $candidate = Candidate::find($id);
        if (!$candidate) {
            return response()->json(['message' => 'candidat(e) non trouvé(e)']);
        }

        try {

            $candidate->delete();

            return response()->json([
                'message' => 'candidat(e) supprimée avec succès !'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'error' => 'Erreur lors de la suppression de la candidat(e).',
                'details' => $th->getMessage(),
            ], 500);
        }
    }


}
