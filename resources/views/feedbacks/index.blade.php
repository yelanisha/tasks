@extends('layouts.market')
@section('title', 'Main')

@section('content')
@foreach ($all as $feedback )
<div class="post_info q">
    <h1>{{ $feedback->name }}</h1>
    <p>{{$feedback->email}}</p>
    <p>{{$feedback->text}}</p>
</div>
@endforeach

<div class="container_slider_css">
    <img class="photo_slider_css" src="{{ asset('css/img/2036756.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/90f9d9104dca751a0917ca8f4140a926.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/b8b28275f55084a7fbadf27a87305f86_cp.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/matterhorn-mountain-zermatt-switzerland-thumb.jpg') }}" alt="">
</div>
@endsection