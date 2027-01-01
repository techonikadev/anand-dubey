@extends('errors.layout')

@section('code', '503')
@section('title', "Back shortly")
@section('message', "The website is undergoing scheduled maintenance. Please check back in a few minutes.")

@section('actions')
    <a href="{{ url()->current() }}" class="inline-flex h-12 items-center rounded-md bg-primary px-6 text-[15px] font-medium text-white transition-colors hover:bg-primary-hover">Try again</a>
@endsection
