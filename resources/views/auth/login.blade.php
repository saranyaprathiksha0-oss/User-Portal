<!-- resources/views/auth/login.blade.php -->
 <html>
 <head>
   <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" />
      <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
      <title>Create Coupon Code</title>
      <script src="{{ asset('js/app.js') }}"></script>
   <script src="{{asset('js/jquery.min.js')}}"></script>
      <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet" type="text/css"/>
     
   </head>
   <body>
   <div class="topnav">
   <a  class="active" href="{{ route('view') }}">Login
    </a>
    <a  class="" href="{{ route('view') }}">Create Coupon Code
    </a>
    <a href="view-records">Coupon List
    </a>

  </div>
<form method="POST" action="{{ route('auth.login') }}">
    {!! csrf_field() !!}
 
    <div class="form-group">
            <label for="exampleInputEmail1">Email:
            </label>
        <input type="email" name="email" value="{{ old('email') }}">
    </div>
 
    <div class="form-group">
            <label for="exampleInputEmail1">Password:
            </label>
        <input type="password" name="password" id="password">
    </div>
 
    <div>
        <input type="checkbox" name="remember"> Remember Me
    </div>
 
    <div>
        <button type="submit">Login</button>
    </div>
</form>
</body>
</html>