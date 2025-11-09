@extends('template') {{-- o el layout que uses --}}

@section('content')
<div class="container">
    <h1>Mi Perfil</h1>

    <form action="{{ route('profile.updatePhoto') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="photo" class="form-label">Actualizar Foto de Perfil</label>
            <input class="form-control" type="file" name="photo" id="photo" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Guardar Foto</button>
    </form>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif
</div>
@endsection
