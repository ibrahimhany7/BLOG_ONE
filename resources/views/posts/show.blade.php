@extends('layouts.master')
@section('title')
VIEW-Posts
@endsection
@section('content')
 
<div class="card">
  <div class="card-header">
    Post Info
  </div>
  <div class="card-body">
    <figure>
      <blockquote class="blockquote">
        <h5 class="card-title">Title: {{$post->title}}</h5>
            <p class="card-text">Description: {{$post->description}}</p>
      </blockquote>
      <figcaption class="blockquote-footer">
        By: {{$post->user?  $post->user->name : 'Unknown'}} <cite title="Source Title">at:{{ $post->created_at }} </cite>

      </figcaption>
    </figure>
  @endsection