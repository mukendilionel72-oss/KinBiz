@extends('admin')

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endsection

@section('content')
    <div >
        <h3>Show Categorie</h3>

        <a href="{{ route('admin.categorie.index') }}" class="btn btn-success my-1">
            Home
        </a>
        <div class="table-responsive">
        <table class="table table-bordered">
            <tbody>
                    <tr>
        <th>Id</th> 
        <td>{{ $categorie->id }}</td>
</tr>
    <tr>
        <th>Utilisateur_id</th> 
        <td>{{ $categorie->utilisateur_id }}</td>
</tr>
    <tr>
        <th>Nom_categorie</th> 
        <td>{{ $categorie->nom_categorie }}</td>
</tr>
    <tr>
        <th>Description</th> 
        <td>{{ $categorie->description }}</td>
</tr>
    <tr>
        <th>Created_at</th> 
        <td>{{ $categorie->created_at }}</td>
</tr>
    <tr>
        <th>Updated_at</th> 
        <td>{{ $categorie->updated_at }}</td>
</tr>
	
            </tbody>
        </table>

        <div>
            <a href="{{ route('admin.categorie.edit', ['id' => $categorie->id]) }}" class="btn btn-primary my-1">
                <i class="fa-solid fa-pen-to-square"></i>  Edit
            </a>
        </div>
    </div>
@endsection