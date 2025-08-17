<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>@yield('title')</title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="{{ asset('static/assets/css/app.min.css') }}">

  <link rel="stylesheet" href="{{ asset('static/assets/bundles/datatables/datatables.min.css') }}">
  <link rel="stylesheet" href="{{ asset('static/assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{asset('static/plugins/simple-datatables/style.css')}}">
  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('static/assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('static/assets/css/components.css') }}">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="{{ asset('static/assets/css/custom.css') }}">
  <link rel="stylesheet" href="{{ asset('static/plugins/toastr.min.css') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel='shortcut icon' type='image/x-icon' href='{{asset('static/assets/img/favicon.ico')}}' />
</head>

<body>
  <div class="loader"></div>
