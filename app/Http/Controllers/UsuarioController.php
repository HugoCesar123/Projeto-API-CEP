<?php

// Importa a classe Request para pegar os dados do formulário
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // Método responsável por mostrar a tela
    public function index(){
        // Retorna a página
        return view('usuario');
    }

    // Método responsável por salvar os dados no banco
public function salvar(Request $request){
    // Valida os campos antes de salvar
    $request->validate([
        'nome'   => 'required',
        'email'  => 'required|email',
        'cep'    => 'required',
        'rua'    => 'required',
        'bairro' => 'required',
        'cidade' => 'required',
        'estado' => 'required',
    ]);

    // Insere os dados na tabela "usuarios"
    DB::table('usuarios')->insert([
        'nome'   => $request->nome,
        'email'  => $request->email,
        'cep'    => $request->cep,
        'rua'    => $request->rua,
        'bairro' => $request->bairro,
        'cidade' => $request->cidade,
        'estado' => $request->estado,
    ]);

    // Redireciona após salvar
    return redirect('/usuario');
}
}