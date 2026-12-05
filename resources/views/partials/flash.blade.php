@if (session('status'))
    <div class="flash" role="status">
        <span>{{ session('status') }}</span>
    </div>
@endif

@if ($errors->any() && ! $errors->has('login'))
    <div class="flash is-error" role="alert">
        <div>
            <strong>Revisa la información ingresada.</strong>
            <ul class="flash-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
