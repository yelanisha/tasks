@extends('layouts.market')
@section('title', 'Main')

@section('content')
<div class="post_infos q">
    <img src="{{ asset('/storage/' . $post->image) }}" alt="" width="300px" height="300px"></img>
    <h1>{{ $post->title }}</h1>
    <p>{{$post->name}}</p>
    <p>Метка: {{$post->label}}</p>
    <p>Автор поста: {{$post->user->name}}</p>
    <p>Дата публикации: {{$post->date_publication}}</p>
    <p>Статус поста: {{$post->status_id}}</p>
    <p>{{$post->text}}</p>
    <!-- <a href="{{ route('posts.show',['post'=>$post->id]) }}" class="more">Подробнее</a>
                        <a href="{{ route('posts.edit', $post->id) }}" class="more">Редактировать</a>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        </form> -->
</div>

<div class="comm">
    <h1 class="q">Комментарии</h1>
    @if ($post->comments->isEmpty())
    <p class="more">У этого поста пока нет комментария</p>
    @else
    @foreach ($post->comments as $comment)
    <h1 class="more">{{ $comment->user->name }}</h1>
    <p class="more">{{$comment->comment}}</p>
    <p class="more">{{$comment->created_at->format('d.m.Y H::i')}}</p>
    @if ( auth()->user() )
    @if (auth()->user()->id == $comment->user_id)
    <form action="{{ route('comment.destroy', ['comment'=>$comment->id]) }}" method='POST'>
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger butt">Удалить</button>
    </form>
    @endif
    @endif
    @endforeach
    @endif
    <h1 class="q">Оставьте комментарии</h1>
    <form action="{{ route('comment.store') }}" method='POST'>
        @csrf
        <input hidden type="text" name="post_id" value="{{ $post->id }}">
        <input hidden type="text" name="user_id" value="{{ isset(auth()->user()->id) ? auth()->user()->id : 'none' }}">
        <input type="text" name="comment" placeholder="Оставьте комментарий!">
        <input type="submit" value="Отправить" class="butt">
    </form>
</div>


<div class="container_slider_css">
    <img class="photo_slider_css" src="{{ asset('css/img/2036756.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/90f9d9104dca751a0917ca8f4140a926.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/b8b28275f55084a7fbadf27a87305f86_cp.jpg') }}" alt="">
    <img class="photo_slider_css" src="{{ asset('css/img/matterhorn-mountain-zermatt-switzerland-thumb.jpg') }}" alt="">
</div>
@endsection