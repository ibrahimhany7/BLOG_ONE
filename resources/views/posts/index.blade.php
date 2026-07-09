@extends('layouts.master')
@section('title')
Posts
@endsection
 @section('content')
 
<div class="text-center">
 <a href="{{ route('posts.create') }}" class="btn btn-outline-success  ">Create Post</a>
</div>



<table class="table mt-4">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Title</th>
      {{-- <th scope="col" style="">Description</th> --}}
      <th scope="col">Posted By</th>
      <th scope="col">Created at</th>
      <th scope="col">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($posts as $post )
      
    <tr>
      <td>{{ $post->id }}</td>
      <td>{{$post->title}}</td>
      {{-- <td>{{$post->description}}</td> --}}
      <td>{{$post->user?  $post->user->name : 'Unknown'}}</td>
      <td>{{$post->created_at->format('Y-m-d')}}</td>
      <td>
        <a href="{{ route('posts.show',$post->id) }}"><button type="button" class="btn btn-outline-info">View</button></a>
<a href="{{route('posts.edit',$post->id)}}"type="button" class="btn btn-outline-primary">Edit</a>

<form action="{{ route('posts.destroy',$post->id) }}" method="post" style="display:inline">
  @csrf
  @method('delete')
  <button type="submit" class="btn btn-outline-danger">Delete</button>
</form>

      </td>
    </tr>
    @endforeach

    </tr>
  </tbody>
</table>
@endsection