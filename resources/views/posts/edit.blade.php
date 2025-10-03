@extends('layouts.app');
@section('content')

        <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">edit Post</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('update',$post->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" name="title"  value="{{$post->title}}">
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea name="content">{{$post->content}}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">Save</button>
                            <a href="{{ route('show') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
    @endsection