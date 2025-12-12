<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('templates/partials/_header')
<style>
  body{
    background-color: #990000;
    
  }
</style>
<body>
		<section>
			 @yield('content')
		</section>
	@include('templates/partials/_footer')
	
</body>
</html>