@extends('layouts.main')
@section('title', 'Criar Banda')

@section('content')
<h1>Criar Banda</h1>

<form action="{{ route('banda.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Nome da Banda</label>
        <input type="text" name="nome" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control" rows="3"></textarea>
    </div>
    <div class="mb-3">
        <label>Foto da Banda</label>
        <input type="file" name="foto" id="foto" class="form-control">
        <div id="alertFileType" class="alert alert-warning-main mt-2 d-none">
            Apenas arquivos de imagem são permitidos (jpg, jpeg, png).
        </div>
    </div>

    <button type="submit" class="btn btn-success">Salvar</button>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fotoInput = document.getElementById('foto');
    const alertBox = document.getElementById('alertFileType');

    if (fotoInput) {
        fotoInput.addEventListener('change', function(e) {
            const file = this.files[0];
            this.addEventListener('click', () => {
                this.value = null;
                alertBox.classList.add('d-none');
            }, { once: true });

            if (file) {
                const isImage = file.type.startsWith('image/');
                if (!isImage) {
                    alertBox.classList.remove('d-none');
                    this.value = '';
                } else {
                    alertBox.classList.add('d-none');
                }
            } else {
                alertBox.classList.add('d-none');
            }
        });
    }
});
</script>
   
@endsection
