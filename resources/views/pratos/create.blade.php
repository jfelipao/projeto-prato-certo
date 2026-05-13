<!-- resources/views/pratos/create.blade.php -->
<h1>Cadastrar Novo Prato</h1>

<!-- O action aponta para a rota 'store', que é quem salva no banco -->
<form action="{{ route('pratos.store') }}" method="POST">
    @csrf <!-- Token de segurança obrigatório do Laravel -->

    <div>
        <label>Nome do Prato:</label>
        <input type="text" name="nome" required>
    </div>

    <div>
        <label>Descrição:</label>
        <textarea name="descricao"></textarea>
    </div>

    <div>
        <label>Preço de Venda:</label>
        <input type="number" step="0.01" name="preco_venda" required>
    </div>

    <button type="submit">Salvar Prato</button>
</form>

<br>
<a href="{{ route('pratos.index') }}">Voltar para a lista</a>