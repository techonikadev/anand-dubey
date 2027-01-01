@extends('errors.layout')

@section('code', '419')
@section('title', "Page expired")
@section('message', "Your session timed out for security. Reload the page and try again — anything you typed may need to be re-entered.")

@section('actions')
    <a href="{{ url()->previous() }}" class="inline-flex h-12 items-center rounded-md bg-primary px-6 text-[15px] font-medium text-white transition-colors hover:bg-primary-hover">Go back and retry</a>
    <a href="{{ url(request()->is('admin', 'admin/*') ? '/admin' : '/') }}" class="inline-flex h-12 items-center rounded-md border border-white/25 px-6 text-[15px] font-medium text-white transition-colors hover:border-white hover:bg-white/5">{{ request()->is('admin', 'admin/*') ? 'Go to dashboard' : 'Back to home' }}</a>
@endsection
