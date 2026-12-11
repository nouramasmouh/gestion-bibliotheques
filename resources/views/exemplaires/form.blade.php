<form class="form-card" method="POST"
      action="{{ $exemplaire
          ? route('exemplaires.update', $exemplaire)
          : route('exemplaires.store') }}">
    @csrf

    @if ($exemplaire)
        @method('PUT')
    @endif

    <div class="field">
        <label for="CodeBarre">Code-barres</label>
        <input type="text" id="CodeBarre" name="CodeBarre"
               value="{{ old('CodeBarre', $exemplaire?->CodeBarre) }}"
               maxlength="50" required>

        @error('CodeBarre')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="Etat">État</label>
        <input type="text" id="Etat" name="Etat"
               value="{{ old('Etat', $exemplaire?->Etat) }}"
               maxlength="50" required>

        @error('Etat')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="field">
        <label for="bibliotheque_id">Bibliothèque</label>
        <select id="bibliotheque_id" name="bibliotheque_id" required>
            <option value="">Choisir une bibliothèque</option>

            @foreach ($bibliotheques as $bibliotheque)
                <option value="{{ $bibliotheque->id }}"
                        @selected(old('bibliotheque_id', $exemplaire?->bibliotheque_id) == $bibliotheque->id)>
                    {{ $bibliotheque->Nom }}
                </option>
            @endforeach
        </select>

        @error('bibliotheque_id')
            <span class="field-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="actions">
        <button class="btn btn-primary" type="submit">Enregistrer</button>
        <a class="btn btn-retour" href="{{ route('exemplaires.index') }}">
            Retour à la liste
        </a>
    </div>
</form>