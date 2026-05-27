<x-layout>
    <div class="page-panel" style="max-width: 900px; margin: 0 auto;">
        <div class="page-header">
            <div>
                <h1>Detalhes do Contacto</h1>
                <p>Informações completas do contacto selecionado.</p>
            </div>
            <div class="button-group">
                <a href="{{ route('contactos.edit', $contacto) }}" class="button button-warning">Editar</a>
                <form action="{{ route('contactos.destroy', $contacto) }}" method="POST" style="display:inline-flex;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button button-danger">Apagar</button>
                </form>
            </div>
        </div>

        <div class="content-block details-grid">
            <div class="detail-row"><span class="detail-label">Nome:</span><span class="detail-value">{{ $contacto->nome }}</span></div>
            <div class="detail-row"><span class="detail-label">Alcunha:</span><span class="detail-value">{{ $contacto->alcunha ?: '—' }}</span></div>
            <div class="detail-row"><span class="detail-label">Email:</span><span class="detail-value">{{ $contacto->email }}</span></div>
            <div class="detail-row"><span class="detail-label">Telemóvel:</span><span class="detail-value">{{ $contacto->telefone }}</span></div>
            <div class="detail-row"><span class="detail-label">Localidade:</span><span class="detail-value">{{ $contacto->localidade ?: '—' }}</span></div>
            <div class="detail-row"><span class="detail-label">Observações:</span><span class="detail-value">{{ $contacto->observacoes ?: 'Nenhuma observação.' }}</span></div>
        </div>

        <div class="content-block button-group" style="justify-content:flex-start;">
            <a href="{{ route('contactos.index') }}" class="button button-secondary">Voltar à lista</a>
        </div>
    </div>
</x-layout>
