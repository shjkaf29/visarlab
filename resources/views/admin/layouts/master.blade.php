<!-- meta tags and other links -->
<!-- Header -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Title -->
  <title> {{ $title ?? __('Admin Panel')}} </title>
  @include('admin.partials.style')
</head>

<body>

@include('admin.partials.preloader')

@yield('content')

@include('admin.partials.script')
</body>

</html>