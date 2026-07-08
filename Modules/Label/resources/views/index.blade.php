@extends('label::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('label.name') !!}</p>
@endsection
