@extends('tutorial::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('tutorial.name') !!}</p>
@endsection
