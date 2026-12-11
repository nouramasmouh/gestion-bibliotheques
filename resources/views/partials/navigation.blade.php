<nav aria-label="Navigation principale">
    <a href="{{ route('bibliotheques.index') }}"
       @if (request()->routeIs('bibliotheques.*')) aria-current="true" @endif>
        Bibliothèques
    </a>

    <a href="{{ route('exemplaires.index') }}"
       @if (request()->routeIs('exemplaires.*')) aria-current="true" @endif>
        Exemplaires
    </a>
</nav>