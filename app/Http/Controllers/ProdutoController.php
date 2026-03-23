<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto; // Importando o Model 

class ProdutoController extends Controller
{
    // Método para exibir a tela e listar os produtos
    public function index() {
        // Obtendo todos os valores da tabela 
        $produtos = Produto::all(); 
        return view('inventario', compact('produtos'));
    }

    // Método para receber os dados do formulário e salvar
    public function store(Request $request) {
        // Inserindo valores na tabela de forma limpa 
        Produto::create($request->all()); 
        return redirect()->back();
    }

    // Método para popular o sistema com 5 itens (Requisito do trabalho)
    public function popular() {
        Produto::create(['nome' => 'Placa de Vídeo RTX 4060', 'categoria' => 'Hardware', 'quantidade' => 12, 'preco' => 2100.00]); 
        Produto::create(['nome' => 'Processador Intel i7', 'categoria' => 'Hardware', 'quantidade' => 8, 'preco' => 1850.00]); 
        Produto::create(['nome' => 'Teclado Mecânico Redragon', 'categoria' => 'Periféricos', 'quantidade' => 30, 'preco' => 250.00]); 
        Produto::create(['nome' => 'Headset HyperX Cloud', 'categoria' => 'Acessórios', 'quantidade' => 15, 'preco' => 450.00]); 
        Produto::create(['nome' => 'SSD NVMe 1TB Kingston', 'categoria' => 'Armazenamento', 'quantidade' => 25, 'preco' => 380.00]); 

        return redirect('/');
    }

    // Método para exibir a tela de edição
    public function edit($id) {
        $produto = Produto::find($id); // Localiza o produto pelo ID 
        return view('edit', compact('produto'));
    }

    // Método para processar a atualização (PUT)
    public function update(Request $request, $id) {
        $produto = Produto::find($id); // Localiza o registro 
        
        // Atualiza os valores com o que veio do formulário 
        $produto->nome = $request->nome; 
        $produto->categoria = $request->categoria;
        $produto->quantidade = $request->quantidade;
        $produto->preco = $request->preco;
        
        $produto->save(); // Salva as alterações no banco de dados 

        return redirect('/');
    }

    // Método para processar a exclusão (DELETE)
    public function destroy($id) {
        Produto::destroy($id); // Exclui o registro diretamente pelo ID 
        return redirect('/');
    }
}
