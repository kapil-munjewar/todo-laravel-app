@extends('layout.default')
@section('title', 'dashboard')

@section('content')
<main class="flex-shrink-0" style="margin-top: 100px;">
  <div class="container" style="width: 600px;">
      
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

<div class="my-3 p-3 bg-body rounded shadow-sm">
  <div class="d-flex justify-content-between">
    <h4>List of tasks</h4>
    <a class="btn btn-outline-success" href="{{route('task.add')}}">Add task</a>
  </div>
    
    <hr>
    @if(count($tasks) > 0)
    @foreach($tasks as $task)
    <div class="d-flex text-muted pt-3">
      <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="currentColor"  class="icon icon-tabler icons-tabler-filled icon-tabler-sign-right"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 2a1 1 0 0 1 .993 .883l.007 .117v2h5a1 1 0 0 1 .694 .28l.087 .095l2 2.5a1 1 0 0 1 .072 1.147l-.072 .103l-2 2.5a1 1 0 0 1 -.652 .367l-.129 .008h-5v8h1a1 1 0 0 1 .117 1.993l-.117 .007h-4a1 1 0 0 1 -.117 -1.993l.117 -.007h1v-8h-3a1 1 0 0 1 -.993 -.883l-.007 -.117v-5a1 1 0 0 1 .883 -.993l.117 -.007h3v-2a1 1 0 0 1 1 -1z" /></svg>
      <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
        <div class="d-flex justify-content-between">
          <strong class="text-gray-dark">{{$task->title}} | {{$task->deadline}}</strong>
          <div>
              <a class="btn btn-success me-3" href="{{route('task.status.updated', $task->id)}}">
                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-check"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
              </a>
              <a class="btn btn-danger" href="{{route('task.delete', $task->id)}}">
                <svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="currentColor"  class="icon icon-tabler icons-tabler-filled icon-tabler-square-letter-x"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19 2a3 3 0 0 1 3 3v14a3 3 0 0 1 -3 3h-14a3 3 0 0 1 -3 -3v-14a3 3 0 0 1 3 -3zm-4.553 5.106a1 1 0 0 0 -1.341 .447l-1.106 2.21l-1.106 -2.21a1 1 0 0 0 -1.234 -.494l-.107 .047a1 1 0 0 0 -.447 1.341l1.774 3.553l-1.775 3.553a1 1 0 0 0 .345 1.283l.102 .058a1 1 0 0 0 1.341 -.447l1.107 -2.211l1.106 2.211a1 1 0 0 0 1.234 .494l.107 -.047a1 1 0 0 0 .447 -1.341l-1.776 -3.553l1.776 -3.553a1 1 0 0 0 -.345 -1.283z" /></svg>
              </a>
          </div>
        </div>
        <span class="d-block">{{$task->description}}</span>
      </div>
    </div>
  @endforeach
    <small class="d-block text-end mt-3">
      <a>{{$tasks->links()}}</a>
    </small>
  @else
  <div class="text-center pt-5" style="height: 160px;">
    <strong class="text-gray-dark">Currently task list is empty!!</strong><br/>
    <strong class="text-gray-dark">Start today...</strong>
  </div>
  @endif
  </div>


    
  </div>

</main>
@endsection('content')