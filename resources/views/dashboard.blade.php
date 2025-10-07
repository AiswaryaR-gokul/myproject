@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-header bg-success text-white">
           <h4>Welcome</h4>
        </div>
        <div class="card-body">
            <h5>Hello <strong>{{ auth()->user()->name }}</strong>, welcome to your dashboard.</h5>
        </div>
    </div>
    
@endsection

