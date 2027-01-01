@extends('errors.layout')

@section('code', $exception->getStatusCode())
@section('title', "Server error")
@section('message', "The server ran into a problem. Please try again in a few moments.")
