<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('templates/partials/_header')
<style>
  body{
    background-color: #990000;
    
  }
</style>

<body>
	@include('templates/partials/_nav')
		<section>
			 @yield('content')
		</section>
	@include('templates/partials/_footer')
	@livewireScripts	
</body>
</html>