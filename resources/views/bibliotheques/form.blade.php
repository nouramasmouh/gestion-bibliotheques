<form class="form-card" method="POST"
      action="{{ $bibliotheque
          ? route('bibliotheques.update', $bibliotheque)
          : route('bibliotheques.store') }}">
    @csrf

    @if ($bibliotheque)
        @method('PUT')
    @endif

    <div class="field">
        <label for="Nom">Nom</label>
        <input type="text" id="Nom" name="Nom"
               value="{{ old('Nom', $bibliotheque?->Nom) }}"
               maxlength="100" required>

        @error('Nom')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="description">Description (facultative)</label>
        <textarea id="description" name="description">{{ old('description', $bibliotheque?->description) }}</textarea>

        @error('description')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="actions">
        <button class="btn btn-primary" type="submit">Enregistrer</button>
        <a class="btn btn-retour" href="{{ route('bibliotheques.index') }}">
            Retour à la liste
        </a>
    </div>
</form>