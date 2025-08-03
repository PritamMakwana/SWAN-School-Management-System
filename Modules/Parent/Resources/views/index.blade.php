@extends('parent::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('parent.name') !!}</p>
@endsection
