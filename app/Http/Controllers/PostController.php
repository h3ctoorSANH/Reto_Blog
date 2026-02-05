<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    // 1. Mostrar todos los posts (INDEX)
    public function index()
    {
        $posts = Post::all();
        
        return response()->json([
            'estado' => 'Ok',
            'datos' => $posts
        ], 200);
    }

    // 2. Mostrar un post en concreto (SHOW)
    public function show($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'estado' => 'No ok',
                'datos' => 'Post no encontrado'
            ], 404);
        }

        return response()->json([
            'estado' => 'Ok',
            'datos' => $post
        ], 200);
    }

    // 3. Crear un nuevo post (STORE - Necesario para "subir Posts")
    public function store(Request $request)
    {
        // Validaciones obligatorias
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string',
            'contenido' => 'required|string',
            'autor' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'estado' => 'No ok',
                'datos' => $validator->errors()
            ], 400);
        }

        $post = Post::create($request->all());

        return response()->json([
            'estado' => 'Ok',
            'datos' => $post
        ], 201);
    }

    // 4. Actualizar un post (UPDATE / EDIT)
    public function edit(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'estado' => 'No ok',
                'datos' => 'Post no encontrado para editar'
            ], 404);
        }

        // Validamos solo lo que nos llegue
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string',
            'contenido' => 'required|string',
            'autor' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'estado' => 'No ok',
                'datos' => $validator->errors()
            ], 400);
        }

        $post->update($request->all());

        return response()->json([
            'estado' => 'Ok',
            'datos' => $post
        ], 200);
    }

    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json(['estado' => 'No encontrado'], 404);
        }

        $post->delete();

        return response()->json(['estado' => 'Ok', 'mensaje' => 'Borrado correctamente'], 200);
    }
}