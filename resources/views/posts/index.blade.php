@extends('layouts.market')
@section('title', 'Main')

@section('content')
<div class="forms">
    <form action="{{ route('post.search') }}" method='POST'>
        @csrf
        <p class="titles">поиск по дате:</p>
        <button type="submit" value="up" name="button" class='butt' style="margin-bottom: 10px; margin-top: 10px;">по возрастанию</button>
    </form>
    <form action="{{ route('post.search') }}" method='POST'>
        @csrf
        <button type="submit" value="down" name="button" class='butt' style="margin-bottom: 10px;">по убыванию</button>
    </form>
    <form action="{{ route('post.search') }}" method='POST'>
        @csrf
        <input type="date" name="date">
        <button type="submit" class='butt'>поиск</button>
    </form>
    <form action="{{ route('post.search') }}" method='POST'>
        @csrf
        <input type="text" name="limit">
        <button type="submit" class='butt'>последние n постов</button>
    </form>
    <a href="{{ route('posts.index') }}" class="titles">Сбросить</a>
</div>

<a href="{{ route('feedback.create') }}" class="feedback">
    <button type="submit" class="butt" class="feedback">Обратная связь</button>
</a>

@if(auth()->check())
@if(auth()->user()->role_id=='0')
<div id="block">
    <div class="card q">

        @if (empty($posts))
        <p>пусто</p>
        @else
            @foreach ($posts as $post)
                <div class="post">
                    <div class="img">
                        <img src="{{ asset('/storage/' . $post->image) }}" alt="" width="300px" height="300px">
                    </div>
                    <div class="post_info">
                        <h1>{{ $post->title }}</h1>
                        <p>{{$post->name}}</p>
                        <p>Метка: {{$post->label}}</p>
                        <p>Автор поста: {{$post->user->name}}</p>
                        <p>Дата публикации: {{$post->date_publication}}</p>
                        <p>Статус поста: {{$post->status_id}}</p>
                        <p>{{$post->text}}</p>
                        <a href="{{ route('posts.show',['post'=>$post->id]) }}" class="more">Подробнее</a>
                        <a href="{{ route('posts.edit', $post->id) }}" class="more">Редактировать</a>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger butt">Удалить</button>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@else
<div id="block">
    <div class="card q">

        @if (empty($posts))
        <p>пусто</p>
        @else
        @foreach ($posts as $post)
        <div class="post">
            <div class="img">
                <img src="{{ asset('/storage/' . $post->image) }}" alt="" width="300px" height="300px">
            </div>
            <div class="post_info">
                <h1>{{ $post->title }}</h1>
                <p>{{$post->name}}</p>
                <p>Метка: {{$post->label}}</p>
                <p>Автор поста: {{$post->user->name}}</p>
                <p>Дата публикации: {{$post->date_publication}}</p>
                <p>Статус поста: {{$post->status_id}}</p>
                <p>{{$post->text}}</p>
                <a href="{{ route('posts.show',['post'=>$post->id]) }}" class="more">Подробнее</a>
            </div>
        </div>

        @endforeach
        @endif
    </div>
</div>
@endif
@else
<div id="block">
    <div class="card q">

        @if (empty($posts))
        <p>пусто</p>
        @else
        @foreach ($posts as $post)
        <div class="post">
            <div class="img">
                <img src="{{ asset('/storage/' . $post->image) }}" alt="" width="300px" height="300px">
            </div>
            <div class="post_info">
                <h1>{{ $post->title }}</h1>
                <p>{{$post->name}}</p>
                <p>Метка: {{$post->label}}</p>
                <p>Автор поста: {{$post->user->name}}</p>
                <p>Дата публикации: {{$post->date_publication}}</p>
                <p>Статус поста: {{$post->status_id}}</p>
                <p>{{$post->text}}</p>
                <a href="{{ route('posts.show',['post'=>$post->id]) }}" class="more">Подробнее</a>
            </div>
        </div>

        @endforeach
        @endif
    </div>
</div>
@endif
<div class="container_slider_css">
    <img class="photo_slider_css" src="{{ asset('css/img/2036756.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/90f9d9104dca751a0917ca8f4140a926.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/b8b28275f55084a7fbadf27a87305f86_cp.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/matterhorn-mountain-zermatt-switzerland-thumb.jpg') }}" alt="">
</div>
@endsection