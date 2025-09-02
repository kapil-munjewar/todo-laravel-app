@extends('layout.default')

@section('content')
<div class="d-flex align-items-center">
        <div class="container card shadow-sm" style="width: 500px;margin-top:100px">
            <form action="{{route('task.add.post')}}" method="post" class="p-3">
                @csrf
                <div class="mb-3">
                <input type="text" class="form-control" name="title" placeholder="What is your task...">
                @error('title')
                <span class="text-danger">{{$message}}</span>
                @enderror
                </div>
                <div class="mb-3">
                <input type="datetime-local" class="form-control" name="deadline">
                @error('deadline')
                <span class="text-danger">{{$message}}</span>
                @enderror
                </div>
                <div class="mb-3">
                <textarea class="form-control" rows="3" name="description" placeholder="Describe your task..."></textarea>
                @error('description')
                <span class="text-danger">{{$message}}</span>
                @enderror
                </div>

                @if(session()->has('success'))
                    <div class="alert alert-success">
                        {{session()->get('success')}}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{session('error')}}
                    </div>
                @endif
                
                <button class="btn btn-success">Create task</button>
            </form>
        </div>
</div>


@endsection('content')