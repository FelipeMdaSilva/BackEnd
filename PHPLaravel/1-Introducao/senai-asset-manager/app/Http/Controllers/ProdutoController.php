<?php

namespace App\Http\Controllers;
use Illuminate\Contracts\View\View;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("produtos.index", [
            "produtos"  => Produto::all(), //busca todos os Produtos do banco
            "titulo"    => "Produtos"
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("produtos.create",[
            "titulo" => "Novo Cadastro de Produto"
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $dados = $request->validate([
        'nome'       => 'required|string|max:255',
        'quantidade' => 'required|integer|min:0',
        'valor'      => 'required|numeric|min:0',
        'fabricante' => 'required|string|max:255',
        ]);

        //fazer o cadastro no banco
        Produto::create($dados);
        return redirect()->route("produtos.index")->with("sucesso", "Produto Cadastrado com sucesso");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       $produto = Produto::findOrFail($id);// manda uma mensagem de erro caso não encontrado

        return view("produtos.show",[
            "produto"   => $produto,
            "titulo"    => "Ficha Técnica: {$produto["nome"]}"
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produto = Produto::findOrFail($id);

        return view("produtos.edit", [
            "produto"   => $produto,
            "titulo"    => "Editar Produto {$produto["nome"]}"
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dados = $request->validate([
        'nome'       => 'required|min:3',
        'quantidade' => 'required|integer|min:0',
        'valor'      => 'required|numeric|min:0',
        'fabricante' => 'required',
        ]);
        Produto::findOrFail($id)->update($dados);
        return redirect()->route("produtos.show", $id)->with("sucesso", "Dados atualizados com sucesso");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Produto::findOrFail($id)->delete();
        return redirect()->route("produtos.index")->with("sucesso", "Produto removido do sistema");
    }

    //Filtragem de Produtos/Empresas por setor
    public function filtrarPorFabricante(?string $fabricante = null): View
    {
    $consulta = Produto::query();

    if ($fabricante !== null) {
        $consulta->where('fabricante', 'ilike', $fabricante);
    }

    return view('produtos.index', [
        'produtos' => $consulta->get(),
        'titulo'   => $fabricante ? 'Fabricante: ' . ucfirst($fabricante) : 'Todos os Fabricantes',
    ]);
    }
}