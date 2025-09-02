@extends("layout.auth")

@section("title", "Register")
@section("style")
<style>
html,
body {
  height: 100%;
}

body {
  display: flex;
  align-items: center;
  padding-top: 40px;
  padding-bottom: 40px;
  background-color: #f5f5f5;
}

.form-signin {
  width: 100%;
  max-width: 330px;
  padding: 15px;
  margin: auto;
}

.form-signin .checkbox {
  font-weight: 400;
}

.form-signin .form-floating:focus-within {
  z-index: 2;
}

.form-signin input[type="email"] {
  margin-bottom: -1px;
  border-bottom-right-radius: 0;
  border-bottom-left-radius: 0;
}

.form-signin input[type="password"] {
  
  border-top-left-radius: 0;
  border-top-right-radius: 0;
}
</style>
@endsection("style")

@section("content")
<main class="form-signin">
  <form method="post" action="{{route('register')}}">
    @csrf
    <img class="mb-4" src="{{asset('assets\img\bootstrap-logo.svg')}}" alt="" width="72" height="57">
    <h1 class="h3 mb-3 fw-normal">Create your account</h1>
    
    <div class="form-floating">
      <input type="text" name="name" class="form-control" id="floatingInput" placeholder="Kapil Munjewar">
      <label for="floatingInput">Enter full name</label>
      @error('name')
      <span class="text-danger">{{$message}}</span>
      @enderror
    </div>

    <div class="form-floating">
      <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com">
      <label for="floatingInput">Email address</label>
      @error('email')
      <span class="text-danger">{{$message}}</span>
      @enderror
    </div>
    
    <div class="form-floating" style="margin-bottom: 10px;">
      <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password">
      <label for="floatingPassword">Password</label>
      @error('password')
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

    <button class="w-100 btn btn-lg btn-primary" type="submit">Register</button>
    <div class="mt-1">
      <a href="{{route('login')}}">Login</a>
    </div>
  </form>
</main>

@endsection("content")