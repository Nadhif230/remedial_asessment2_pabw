@extends('layouts.main')

@section('title', 'Profile')

@section('content')
    <h2>Profile</h2>
    <dl>
        <dt>Nama</dt>
        <dd>{{ auth()->user()->name }}</dd>
        <dt>Email</dt>
        <dd>{{ auth()->user()->email }}</dd>
        <dt>Role</dt>
        <dd>{{ auth()->user()->role }}</dd>
    </dl>
@endsection
