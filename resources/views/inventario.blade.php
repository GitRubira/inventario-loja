<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventário Tech</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h1, h2 { color: #333; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; margin-top: 10px; }
        .btn:hover { background-color: #0056b3; }
        .btn-warning { background-color: #ffc107; color: #333; margin-bottom: 20px;}
        .btn-warning:hover { background-color: #e0a800; }
        .btn-popular {
            display: block;
            background-color: #ffc107;
            color: #212529;
            text-decoration: none;
            text-align: center;
            padding: 15px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: 1px solid #e0a800;
            transition: all 0.2s;
        }
        .btn-popular:hover {
            background-color: #e0a800;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(0,0,0,0.15);
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: left; }
        th { background-color: #343a40; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }

        /* Estilos padronizados para os botões da tabela */
        .btn-acao {
            font-family: inherit; /* Puxa a mesma fonte do body */
            font-size: 14px;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            display: inline-block;
            text-align: center;
            transition: background-color 0.2s;
        }
        .btn-editar { background-color: #17a2b8; }
        .btn-editar:hover { background-color: #138496; }
        
        .btn-excluir { background-color: #dc3545; }
        .btn-excluir:hover { background-color: #c82333; }
        
        .form-excluir { margin: 0; } /* Remove margem fantasma do formulário */
    </style>
</head>
<body>

<div class="container">
    <h1>Loja de Tecnologia - Inventário</h1>

    <a href="/popular" class="btn-popular">CLIQUE AQUI: Popular Banco de Dados Automaticamente (5 itens)</a>

    <h2>Cadastrar Novo Produto</h2>
    <form action="/produtos" method="POST">
        @csrf <div class="form-group">
            <label>Nome do Produto:</label>
            <input type="text" name="nome" required placeholder="Ex: Notebook Dell">
        </div>
        <div class="form-group">
            <label>Categoria:</label>
            <input type="text" name="categoria" required placeholder="Ex: Computador">
        </div>
        <div class="form-group">
            <label>Quantidade em Estoque:</label>
            <input type="number" name="quantidade" required placeholder="Ex: 10">
        </div>
        <div class="form-group">
            <label>Preço Unitário (R$):</label>
            <input type="number" step="0.01" name="preco" required placeholder="Ex: 3500.00">
        </div>
        <button type="submit" class="btn">Salvar Produto</button>
    </form>

    <hr style="margin: 40px 0;">

    <h2>Produtos Cadastrados</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Quantidade</th>
                <th>Preço</th>
                <th>Ações</th> </tr>
        </thead>


        <tbody>
            @foreach($produtos as $produto)
            <tr>
                <td>{{ $produto->id }}</td>
                <td>{{ $produto->nome }}</td>
                <td>{{ $produto->categoria }}</td>
                <td>{{ $produto->quantidade }}</td>
                <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                <td style="display: flex; gap: 10px; align-items: center;">
                    <a href="/produtos/{{ $produto->id }}/edit" class="btn-acao btn-editar">Editar</a>
                    
                    <form action="/produtos/{{ $produto->id }}" method="POST" class="form-excluir" onsubmit="return confirm('Tem certeza que deseja excluir?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-acao btn-excluir">Excluir</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>