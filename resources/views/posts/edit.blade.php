@extends('layouts.market')
@section('title', 'edit post')
@section('content')
<form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class='addpost'>
    @csrf
    @method('PATCH')
    <input hidden value="{{ auth()->user()->id }}" name="user_id">
    <input type="text" name="title" value="{{ $post->title }}">
    <input type="text" name="text" value="{{ $post->text }}">
    <input type="text" name="label" value="{{ $post->label }}">
    <input type="date" name="date_publication" value="{{ $post->date_publication }}">
    <input type="file" name="image" style="height: 20px;">
    <input type="text" name="status_id" value="{{ $post->status_id }}">
    <button type="submit" class="butt">Изменить</button>
</form>

@endsection