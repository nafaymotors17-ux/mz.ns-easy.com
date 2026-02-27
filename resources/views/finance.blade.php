@extends('layouts/admin')
@section('title','Finance')
@section('m4','active')
@section('content')
<div class="container">
    <h5><i class="fa fa-money" aria-hidden="true"></i> Finance</h5>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Finance</li>
        </ol>
    </nav>
</div>
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("Finance Loaded!");
    });
</script>
@endsection
@section('exJS')
@endsection