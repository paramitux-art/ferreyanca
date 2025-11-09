<form action="{{ route('profile.updatePhoto') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="photo" class="form-label">Actualizar Foto de Perfil</label>
        <input class="form-control" type="file" name="photo" id="photo" accept="image/*">
    </div>
    <button type="submit" class="btn btn-primary">Guardar Foto</button>
</form>
