<!-- Header -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Title -->
  <title>{{ __($title ?? 'Home') }}</title>

  @include('frontend.partials.style')
</head>

<body>

@include('frontend.partials.overlay')


@yield('main-content')

<!-- Footer -->
  
@include('frontend.partials.script')
</body>

</html>