@extends('admin')

@section('content')
    <div >
        <h3>Edit Categorie</h3>
        <a href="{{ route('admin.categorie.index') }}" class="btn btn-success my-1">
                Home
        </a>
        @include('categories/categorieForm', ['categorie' => $categorie])
    </div>
@endsection