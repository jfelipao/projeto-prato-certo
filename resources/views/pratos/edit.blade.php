<h1>Editar Prato: {{ $prato->nome }}</h1>

<form action="{{ route('pratos.update', $prato->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nome" value="{{ $prato->nome }}" required>
    <textarea name="descricao">{{ $prato->descricao }}</textarea>
    <input type="number" step="0.01" name="preco_venda" value="{{ $prato->preco_venda }}" required>

    <button type="submit">Salvar Alterações</button>
</form>