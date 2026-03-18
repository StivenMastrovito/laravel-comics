@extends('layouts.master')
@php
 $comics = config('comics')

@endphp
@section('content')
<h1>I NOSTRI FUMETTI</h1>
    <div class="grid">
        @foreach ($comics as $comic)
            <x-card>
                <x-slot:img>{{$comic['thumb']}}</x-slot:img>
                <x-slot:title>{{$comic['title']}}</x-slot:title>
            </x-card>
        @endforeach
    </div>
@endsection