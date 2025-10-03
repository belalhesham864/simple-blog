@extends('layouts.app');
@section('content')
             <div class="card-body">
                <table class="table table-hover table-bordered align-middle text-center">
                    <thead class="table-dark">
                  
            <th>id</th>
            <th>title</th>
            <th>content</th>
            <th>created_at</th>
            <th>action</th>
            
            

        
                    </thead>
                     <tbody>
            @foreach ($posts as $post)
                
         
            <tr>
        
           <td> {{$loop->iteration}}</td>
          <td>{{$post->title}}</td>
           <td>{{$post->content}}</td>
           <td>{{$post->created_at}}</td>
           <td><a href="{{route('showpost',$post->id)}}" class="btn btn-primary">show</a>
            <a href="{{route('edit',$post->id)}}" class="btn btn-warning">edit</a>
            <a href="{{route('delete',$post->id)}}"  class="btn btn-danger">delete</a>
        </td>
            </tr>
               @endforeach
        </tbody>
                </table>
                <a href="{{route('created')}}" class="btn btn-primary">Create Post</a>
            
            </div>
        </div>
    </div>
@endsection