@extends('layouts.market')
@section('title', 'create post')
@section('content')
<form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class='addpost'>
    @csrf
    <input hidden value="{{ auth()->user()->id }}" name="user_id">
    <input type="text" name="title" placeholder="Название">
    <input type="text" name="text" placeholder="Текст">
    <input type="text" name="label" placeholder="Метка">
    <input type="date" name="date_publication" placeholder="Дата публикации">
    <input type="file" name="image" style="height: 20px;">
    <input type="text" name="status_id" placeholder="Статус">
    <button type="submit" class="butt">Создать</button>
</form>

@endsection