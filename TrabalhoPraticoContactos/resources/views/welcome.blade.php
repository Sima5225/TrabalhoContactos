<x-layout>
    <div class="page-panel" style="max-width: 900px; margin: 0 auto;">
        <div class="page-header hero-card">
            <div>
                <h1>Bem-vindo ao Gestor de Contactos</h1>
                <p>Use o menu acima para ver a lista de contactos ou adicionar um novo contacto.</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('contactos.index') }}" class="button button-secondary">Ver contactos</a>
                <a href="{{ route('contactos.create') }}" class="button button-primary">Novo contacto</a>
            </div>
        </div>
    </div>
</x-layout>