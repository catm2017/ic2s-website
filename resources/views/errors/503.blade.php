@extends('errors.layout')

@section('title', 'Under maintenance')
@section('code')5<span>0</span>3 @endsection
@section('heading', 'The site is under maintenance')
@section('message', 'We are updating the IC2S website. Please come back in a few minutes.')
@section('actions')<a class="btn btn-primary" href="{{ url('/') }}">Try again</a>@endsection
