    @section('styles')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endsection
    <div class="row">
    <div class="col-md-8">
        <form action="{{ isset($categorie) ? route('admin.categorie.update', ['categorie' => $categorie->id]) : route('admin.categorie.store') }}" method="POST" >
        @csrf
        @if(isset($categorie))
            @method('PUT')
        @endif    <div class="mb-3">
        <label for="id" class="form-label">Id</label>
        <input type="text"  placeholder="Id ..."  name="id" value="{{ old('id', isset($categorie) ? $categorie->id : '') }}" class="form-control" id="id" aria-describedby="idHelp" required/>

        @error('id')
            <div class="error text-danger">
                {{ $message }}
            </div>
        @enderror
    </div>    <div class="mb-3">
        <label for="utilisateur_id" class="form-label">Utilisateur_id</label>
        <input type="text"  placeholder="Utilisateur_id ..."  name="utilisateur_id" value="{{ old('utilisateur_id', isset($categorie) ? $categorie->utilisateur_id : '') }}" class="form-control" id="utilisateur_id" aria-describedby="utilisateur_idHelp" required/>

        @error('utilisateur_id')
            <div class="error text-danger">
                {{ $message }}
            </div>
        @enderror
    </div>    <div class="mb-3">
        <label for="nom_categorie" class="form-label">Nom_categorie</label>
        <input type="text"  placeholder="Nom_categorie ..."  name="nom_categorie" value="{{ old('nom_categorie', isset($categorie) ? $categorie->nom_categorie : '') }}" class="form-control" id="nom_categorie" aria-describedby="nom_categorieHelp" required/>

        @error('nom_categorie')
            <div class="error text-danger">
                {{ $message }}
            </div>
        @enderror
    </div>    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input type="text"  placeholder="Description ..."  name="description" value="{{ old('description', isset($categorie) ? $categorie->description : '') }}" class="form-control" id="description" aria-describedby="descriptionHelp" required/>

        @error('description')
            <div class="error text-danger">
                {{ $message }}
            </div>
        @enderror
    </div>    <div class="mb-3">
        <label for="created_at" class="form-label">Created_at</label>
        <input type="text"  placeholder="Created_at ..."  name="created_at" value="{{ old('created_at', isset($categorie) ? $categorie->created_at : '') }}" class="form-control" id="created_at" aria-describedby="created_atHelp" required/>

        @error('created_at')
            <div class="error text-danger">
                {{ $message }}
            </div>
        @enderror
    </div>    <div class="mb-3">
        <label for="updated_at" class="form-label">Updated_at</label>
        <input type="text"  placeholder="Updated_at ..."  name="updated_at" value="{{ old('updated_at', isset($categorie) ? $categorie->updated_at : '') }}" class="form-control" id="updated_at" aria-describedby="updated_atHelp" required/>

        @error('updated_at')
            <div class="error text-danger">
                {{ $message }}
            </div>
        @enderror
    </div>    <a href="{{ route('admin.categorie.index') }}" class="btn btn-danger mt-1">
        Cancel
    </a>
    <button class="btn btn-primary mt-1"> {{ isset($categorie) ? 'Update' : 'Create' }}</button>
 </form>
    </div>
    <div class="col-md-4">
    <a  class="btn btn-danger mt-1" href="{{ route('admin.categorie.index') }}">
    Cancel
</a>
<button class="btn btn-primary mt-1"> {{ isset($categorie) ? 'Update' : 'Create' }}</button>
    </div>
    </div>

    @section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>

    <script>
        const textareas = document.querySelectorAll('textarea');
        textareas.forEach((textarea) => {
            ClassicEditor
                .create(textarea)
                .catch(error => {
                    console.error(error);
                });
        });

        $(document).ready(function() {
            $('select').select2();
        });
        function triggerFileInput(fieldId) {
            const fileInput = document.getElementById(fieldId);
            if (fileInput) {
                fileInput.click();
            }
        }

        const imageUploads = document.querySelectorAll('.imageUpload');
        imageUploads.forEach(function(imageUpload) {
            imageUpload.addEventListener('change', function(event) {
                event.preventDefault()
                const files = this.files; // Récupérer tous les fichiers sélectionnés
                console.log(files)
                if (files && files.length > 0) {
                    const previewContainer = document.getElementById('preview_' + this.id);
                    previewContainer.innerHTML = ''; // Effacer le contenu précédent

                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];
                        if (file) {
                            const reader = new FileReader();
                            const img = document.createElement('img'); // Créer un élément img pour chaque image

                            reader.onload = function(event) {
                                img.src = event.target.result;
                                img.alt = "Prévisualisation de l'image"
                                img.style.maxWidth = '100px';
                                img.style.display = 'block';
                            }

                            reader.readAsDataURL(file);
                            previewContainer.appendChild(img); // Ajouter l'image à la prévisualisation
                            console.log({img})
                            console.log({previewContainer})
                        }
                    }
                    console.log({previewContainer})
                }
            });
        });
    </script>
    @endsection