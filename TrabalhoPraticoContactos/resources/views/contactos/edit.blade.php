<x-layout>
    <div class="form-panel" style="max-width: 900px; margin: 0 auto;">
        <div class="page-header">
            <div>
                <h1>Editar Contacto</h1>
                <p>Atualize os dados deste contacto e salve as alterações.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('contactos.update', $contacto) }}" method="POST" style="padding: 0 2rem 2rem;">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="nome">Nome</label>
                <input id="nome" name="nome" type="text" value="{{ old('nome', $contacto->nome) }}" required />
                @error('nome')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="alcunha">Alcunha</label>
                <input id="alcunha" name="alcunha" type="text" value="{{ old('alcunha', $contacto->alcunha) }}" />
                @error('alcunha')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $contacto->email) }}" required />
                @error('email')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="telefone">Telemóvel</label>
                <input id="telefone" name="telefone" type="text" value="{{ old('telefone', $contacto->telefone) }}" required />
                @error('telefone')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="localidade">Localidade</label>
                <input id="localidade" name="localidade" type="text" value="{{ old('localidade', $contacto->localidade) }}" />
                @error('localidade')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="observacoes">Observações</label>
                <textarea id="observacoes" name="observacoes">{{ old('observacoes', $contacto->observacoes) }}</textarea>
                @error('observacoes')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="button-group" style="justify-content:flex-end; margin-top:1.5rem; padding-bottom:1rem;">
                <a href="{{ route('contactos.show', $contacto) }}" class="button button-secondary">Cancelar</a>
                <button type="submit" class="button button-primary">Guardar alterações</button>
            </div>
        </form>
    </div>
</x-layout>
