@extends('errors.layout')

@section('code', $exception->getStatusCode())
@section('title', "Something isn't right")
@section('message', "We couldn't complete that request. Please go back and try again.")
