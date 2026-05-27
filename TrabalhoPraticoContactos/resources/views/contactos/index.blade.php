<x-layout>
    <div class="page-panel">
        <div class="page-header hero-card">
            <div>
                <h1>Lista de Contactos</h1>
                <p>Veja, edite, apague ou adicione novos amigos com facilidade.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('contactos.create') }}" class="button button-primary">Novo contacto</a>
            </div>
        </div>

        <div class="content-block">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($contactos->isEmpty())
                <div class="empty-state">Ainda não existem contactos. Use o botão "Novo contacto" para adicionar.</div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Localidade</th>
                                <th>Telemóvel</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contactos as $contacto)
                                <tr>
                                    <td><a href="{{ route('contactos.show', $contacto) }}" class="button button-secondary button-sm">{{ $contacto->nome }}</a></td>
                                    <td>{{ $contacto->localidade ?? '—' }}</td>
                                    <td>{{ $contacto->telefone }}</td>
                                    <td class="button-group">
                                        <a href="{{ route('contactos.show', $contacto) }}" class="button button-secondary button-sm">Ver</a>
                                        <a href="{{ route('contactos.edit', $contacto) }}" class="button button-warning button-sm">Editar</a>
                                        <form action="{{ route('contactos.destroy', $contacto) }}" method="POST" style="display:inline-flex;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button button-danger button-sm" onclick="return confirm('Tem a certeza que deseja apagar este contacto?')">Apagar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layout>
