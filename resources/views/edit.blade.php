<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-voltar { background-color: #6c757d; display: block; text-align: center; margin-top: 10px; text-decoration: none; color: white; padding: 10px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Produto: {{ $produto->nome }}</h2>
    
    <form action="/produtos/{{ $produto->id }}" method="POST">
        @csrf
        @method('PUT') <div class="form-group">
            <label>Nome:</label>
            <input type="text" name="nome" value="{{ $produto->nome }}" required>
        </div>
        <div class="form-group">
            <label>Categoria:</label>
            <input type="text" name="categoria" value="{{ $produto->categoria }}" required>
        </div>
        <div class="form-group">
            <label>Quantidade:</label>
            <input type="number" name="quantidade" value="{{ $produto->quantidade }}" required>
        </div>
        <div class="form-group">
            <label>Preço (R$):</label>
            <input type="number" step="0.01" name="preco" value="{{ $produto->preco }}" required>
        </div>
        
        <button type="submit" class="btn">Atualizar Produto</button>
    </form>
    
    <a href="/" class="btn-voltar">Voltar para o Inventário</a>
</div>

</body>
</html>