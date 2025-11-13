<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\RoleEnums;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        try {

            $users = User::all();

            return response()->json([
                'success' => true,
                'message' => "Utilisateurs listé avec succes",
                'data' => $users,
            ], 200);

        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du traitement, Réessayez !',
                'error' => $ex->getMessage()
            ], 500);
        }
    }


    public function store(Request $request)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'phone' => $request->phone,
            'role' => RoleEnums::ORGANIZER->value,
        ];

        try {

            $user = User::create($data);

            return response()->json([
                'success' => true,
                'message' => "Utilisateur créé avec succes",
                'data' => $user,
            ], 201);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du traitement, Réessayez !',
                'error' => $ex->getMessage()
            ], 500);
        }
    }

    public function show(string $id)
    {

        try {

            $user = User::find($id);

            return response()->json([
                'success' => true,
                'message' => "Utilisateur trouver avec succes",
                'data' => $user,
            ], 200);

        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du traitement, Réessayez !',
                'error' => $ex->getMessage()
            ], 500);
        }
    }


    public function update(Request $request, string $id)
    {

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'phone' => $request->phone,
        ];

        try {

            $user = User::find($id);

            if (!$user) {
                return [
                    "message" => "Utilisateur non trouvé !",
                ];
            }

            $user->update($data);

            return response()->json([
                'success' => true,
                'message' => "Utilisateur mise à jour avec succes",
                'data' => $user,
            ], 201);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du traitement, Réessayez !',
                'error' => $ex->getMessage()
            ], 500);
        }
    }



    public function destroy(string $id)
    {
        try {

            $user = User::find($id);

            if (!$user) {
                return [
                    "message" => "Utilisateur non trouvé !",
                ];
            }

            if ($id != Auth::id() && $id != 1) {

                $user->delete();

                return [
                    "message" => "Utilisateur supprimé avec succès !",
                ];
            }

            return [
                "message"  => "Impossible de s'auto-supprimer"
            ];


        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du traitement, Réessayez !',
                'error' => $ex->getMessage()
            ], 500);
        }
    }



}
