@extends('layouts.app')
@section('content')

    <div class="mx-auto my-auto">

        <h3> You do this once! </h3>

        Hi, to continue, please authorize your account on builderstreak.

        <a href="{{ route('streak.xAuthorize') }}" class="btn btn-dark "> Authorize <b>X</b> </a>
    </div>
@endsection
