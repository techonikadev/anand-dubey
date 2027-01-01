@extends('errors.layout')

@section('code', '503')
@section('title', 'Back shortly')
@section('message', "The website is undergoing scheduled maintenance. Please check back in a few minutes.")

@section('actions')
    <a href="{{ url()->current() }}" class="rs-btn-light">Try again <span aria-hidden="true">➜</span></a>
@endsection
