<?php

namespace App\Http\Controllers;

use App\Models\SigRegistro;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\StoreSigRegistroRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SigRegistroController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSigRegistroRequest $request): JsonResponse
    {
        logger($request);
        try {
            // Procesar imágenes
            $imagesProcessed = [];
            if ($request->has('images') && is_array($request->images)) {
                $imagesProcessed = $this->processImages($request->images);
            }

            $registro = SigRegistro::create([
                'place' => $request->place,
                'description' => $request->description,
                'images' => $imagesProcessed,
                'date' => $request->date ?? now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Registro creado exitosamente',
                'data' => $registro
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el registro',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function processImages(array $images): array
    {
        $storedPaths = [];
        foreach ($images as $image) {
            if ($image instanceof UploadedFile) {
                $path = $image->store('sig_registros', 'imagenes_externas');
                $storedPaths[] = $path;
            }
        }
        return $storedPaths;
    }

   
}
