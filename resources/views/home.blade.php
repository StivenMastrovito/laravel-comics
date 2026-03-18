@extends('layouts.master')

@php
    $comics = config('comics');
@endphp

@section('content')
<div class="jumbotron"></div>
<div class="container">
    <h2>FUMETTI</h2>

    <div class="grid">
        @foreach ($comics as $comic)
            <x-card>
                <x-slot:img>{{$comic['thumb']}}</x-slot>
                <x-slot:title>{{$comic['title']}}</x-slot>
            </x-card>
        @endforeach
    </div>
</div>




@endsection