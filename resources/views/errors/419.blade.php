@extends('errors.layout')

@section('title', 'Page expired')
@section('code')4<span>1</span>9 @endsection
@section('heading', 'This page has expired')
@section('message', 'For your security, forms expire after a while. Please go back, reload the page and try again.')
@section('actions')<a class="btn btn-primary" href="javascript:history.back()">Go back</a> <a class="btn btn-outline-dark" href="{{ url('/') }}">Home page</a>@endsection
