@extends('layouts.main')

@section('title', 'Edit Lowongan')

@section('content')
    <h2>Edit Lowongan</h2>
    @include('lowongan::form', ['lowongan' => $lowongan])
@endsection
