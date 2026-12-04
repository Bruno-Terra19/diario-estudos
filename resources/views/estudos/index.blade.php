<h1>Meu Diário de Estudos</h1>

@foreach ($estudos as $estudo)
    <p>
        {{ $estudo->data }} – {{ $estudo->minutos }}min - {{ $estudo->assunto }}
    </p>

    <form method="POST" action="{{ route('estudos.destroy', $estudo) }}"
        onsubmit="return confirm('Tem certeza que quer excluir?')">
        @csrf
        @method('DELETE')
        <button type="submit">Excluir</button>
        <a href="{{ route('estudos.edit', $estudo) }}">Editar</a>
    </form>
@endforeach