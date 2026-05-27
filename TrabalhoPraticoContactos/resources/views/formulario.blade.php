<x-layout>
    <div class="form-panel" style="max-width: 900px; margin: 0 auto; padding: 2rem;">
        <div class="page-header">
            <div>
                <h1>Adicionar novo contacto</h1>
                <p>Preencha as informações abaixo para guardar um novo contacto.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('contactos.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="nome">Nome</label>
                <input id="nome" name="nome" type="text" value="{{ old('nome') }}" placeholder="Zé Ninguém" required />
                @error('nome')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="alcunha">Alcunha</label>
                <input id="alcunha" name="alcunha" type="text" value="{{ old('alcunha') }}" placeholder="Apelido ou alcunha" />
                @error('alcunha')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="emailexemplo@exemplo.com" required />
                @error('email')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="telefone">Telemóvel</label>
                <input id="telefone" name="telefone" type="text" value="{{ old('telefone') }}" placeholder="912345678" required />
                @error('telefone')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="localidade">Localidade</label>
                <input id="localidade" name="localidade" type="text" value="{{ old('localidade') }}" placeholder="Cidade ou localidade" />
                @error('localidade')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="observacoes">Observações</label>
                <textarea id="observacoes" name="observacoes" placeholder="Observações sobre o contacto">{{ old('observacoes') }}</textarea>
                @error('observacoes')<p class="detail-value" style="color:#dc2626; font-size:.92rem; margin-top:.25rem;">{{ $message }}</p>@enderror
            </div>

            <div class="button-group" style="justify-content:flex-end; margin-top:1.5rem;">
                <a href="{{ route('contactos.index') }}" class="button button-secondary">Cancelar</a>
                <button type="submit" class="button button-primary">Guardar contacto</button>
            </div>
        </form>
    </div>
</x-layout>