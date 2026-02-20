<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CursoController extends Controller
{

    private $archivoCursos = 'cursoAcademico.json';


    private function getDatosIniciales(){
        return [
            [
                'id' => 1,
                'nombre' => 'Backend',
                'codigo' => 20,
                'creditos' => 3,
                'docente' => 'Paquito Juares'
            ],
            [
                'id' => 2,
                'nombre' => 'software 2',
                'codigo' => 21,
                'creditos' => 3,
                'docente' => 'Paquita fernadndez'
            ],
            [
                'id' => 3,
                'nombre' => 'POO',
                'codigo' => 22,
                'creditos' => 3,
                'docente' => 'Poo profesor'
            ]
        ];
    }

    public function getCursos(){

        if(!Storage::exists($this->archivoCursos)){
            $this->guardarCursos($this->getDatosIniciales());
            return $this->getDatosIniciales();
        }

        $contenido = Storage::get($this->archivoCursos);
        $cursos = json_decode($contenido, true);

        if ($cursos === null) {
            return $this->getDatosIniciales();
        }

        return $cursos;
    }


    public function guardarCursos($cursos){
        Storage::put($this->archivoCursos, json_encode($cursos, JSON_PRETTY_PRINT));
    }

    public function crearCurso(Request $request) {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|integer|min:1',
            'creditos' => 'required|integer|min:1',
            'docente' => 'required|string|max:255'
        ]);

        $cursos = $this->getCursos();

        $nuevoCurso = [
            'id' => count($cursos) > 0 ? max(array_column($cursos, 'id')) + 1 : 1,
            'nombre' => $request->nombre,
            'codigo' => $request->codigo,
            'creditos' => $request->creditos,
            'docente' => $request -> docente
        ];

        $cursos[] = $nuevoCurso;

        $this->guardarCursos($cursos);

        return response()->json([
            "message" => "Curso agregadp exitosamente",
            "data" => $nuevoCurso
        ], 201);
    }

    public function consultarCurso($id){
        $cursos = $this->getCursos();
        $curso = collect($cursos)->firstWhere('id', $id);

        if (!$curso) {
            return response()->json([
                "message" => "Curso no encontrado"
            ], 404);
        }

        return response()->json([
            "message" => "Curso encontrado exitosamente",
            "data" => $curso
        ], 200);
    }

    public function actualizarCurso(Request $request,$id){
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|integer|min:1',
            'creditos' => 'required|integer|min:1',
            'docente' => 'required|string|max:255',
        ]);

        $cursos = $this->getCursos();

        $indice = collect($cursos)->search(function($item) use ($id) {
            return $item['id'] == $id;
        });

        if ($indice === false) {
            return response()->json([
                "message" => "Curso no encontrado"
            ], 404);
        }

        $cursos[$indice] = [
            'id' => (int)$id,
            'nombre' => $request->nombre,
            'codigo' => $request->codigo,
            'creditos' => $request->creditos,
            'docente' => $request->docente
        ];

        $this->guardarCursos($cursos);

        return response()->json([
            "message" => "Curso actualizado exitosamente",
            "data" => $cursos[$indice]
        ], 200);
    }

    public function eliminarCurso($id){
        $cursos = $this->getCursos();

        $indice = collect($cursos)->search(function($item) use ($id) {
            return $item['id'] == $id;
        });

        if ($indice === false) {
            return response()->json([
                "message" => "Curso no encontrado"
            ], 404);
        }

        $cursoEliminado = $cursos[$indice];

        unset($cursos[$indice]);
        $cursos = array_values($cursos);

        $this->guardarCursos($cursos);

        return response()->json([
            "message" => "Curso eliminado exitosamente",
            "data" => $cursoEliminado
        ], 200);
    }

}
