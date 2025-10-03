@extends('layouts.app');
@section('content')
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-info text-white">
            <h3 class="mb-0">📌 Post Details</h3>
        </div>
        <div class="card-body">
          
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>content</th>
                            <th>created_at</th>
                        
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->content }}</td>
                            <td>{{$post->created_at }}</td>
                           
                            
                       
                        </tr>
                    </tbody>
                </table>
                <a href="{{route('show')}}" class="btn btn-primary" >back</a>
           
        </div>
    </div>
</div>
@endsection