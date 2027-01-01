@extends('errors.layout')

@section('code', '419')
@section('title', 'Page expired')
@section('message', "Your session timed out for security. Go back and try again — anything you typed may need to be re-entered.")

@section('actions')
    <a href="{{ url()->previous() }}" class="rs-btn-light">Go back and retry <span aria-hidden="true">➜</span></a>
    <a href="{{ url(request()->is('admin', 'admin/*') ? '/admin' : '/') }}" class="rs-btn-ghost">{{ request()->is('admin', 'admin/*') ? 'Go to dashboard' : 'Back to home' }}</a>
@endsection
