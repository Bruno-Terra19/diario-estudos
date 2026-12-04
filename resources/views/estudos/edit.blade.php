<h1>Editar estudo</h1>

@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $erro)
            <li>{{ $erro }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/estudos/{{ $estudo->id }}">
    @csrf
    @method('PUT')

    <label>Data</label>
    <input type="date" name="data" value="{{ old('data', $estudo->data) }}"><br><br>

    <label>Assunto</label>
    <input type="text" name="assunto" value="{{ old('assunto', $estudo->assunto) }}"><br><br>

    <label>Minutos</label>
    <input type="number" name="minutos" value="{{ old('minutos', $estudo->minutos) }}"><br><br>

    <label>Anotação</label>
    <textarea name="anotacao">{{ old('anotacao', $estudo->anotacao) }}</textarea><br><br>

    <button type="submit">Salvar</button>
</form>