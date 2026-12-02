@extends('layout.site')

@section('content')
    <section class="page-title" style="background-image: url('{{ asset('davilla/images/img/fundo.jpg') }}');">
        <div class="auto-container">
            <h1>Sobre o projeto</h1>
        </div>
    </section>

    @include('site.home.aspectos')
@endsection