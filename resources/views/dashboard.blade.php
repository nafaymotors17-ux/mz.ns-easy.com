@extends('layouts/admin')
@section('title','Dashboard')
@section('m1','active')
@section('content')
<div class="container mt-5">
    <div class="row">

    <!-- Card 1 -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><i class="fa fa-flag-checkered" aria-hidden="true"></i> {{$release_pending}}</h5>
          <p class="card-text"><i class="fa fa-circle text-danger" aria-hidden="true"></i> Release Pending</p>
          <a href="/shipments" class="btn btn-sm btn-primary"><i class="fa fa-link" aria-hidden="true"></i> View More</a>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><i class="fa fa-file-text" aria-hidden="true"></i> {{$release_approval}}</h5>
          <p class="card-text"><i class="fa fa-circle text-primary" aria-hidden="true"></i> Release Approval</p>
          <a href="/shipments" class="btn btn-sm btn-primary"><i class="fa fa-link" aria-hidden="true"></i> View More</a>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><i class="fa fa-money" aria-hidden="true"></i> {{$release_clear}}</h5>
          <p class="card-text"><i class="fa fa-circle text-success" aria-hidden="true"></i> Release Clear</p>
          <a href="/shipments" class="btn btn-sm btn-primary"><i class="fa fa-link" aria-hidden="true"></i> View More</a>
        </div>
      </div>
    </div>

  </div>
    <div class="row">

    <!-- Card 1 -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><i class="fa fa-ship" aria-hidden="true"></i> {{$mastersFutureETACount}}</h5>
          <p class="card-text">Upcoming Master Shipments</p>
          <a href="/shipments" class="btn btn-sm btn-primary"><i class="fa fa-link" aria-hidden="true"></i> View More</a>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><i class="fa fa-ship" aria-hidden="true"></i> {{$housesRelatedToMastersFutureETACount}}</h5>
          <p class="card-text">Upcoming House Shipments</p>
          <a href="/shipments" class="btn btn-sm btn-primary"><i class="fa fa-link" aria-hidden="true"></i> View More</a>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><i class="fa fa-th-large" aria-hidden="true"></i> {{$containersRelatedToMastersFutureETACount}}</h5>
          <p class="card-text">Upcoming Containers</p>
          <a href="/shipments" class="btn btn-sm btn-primary"><i class="fa fa-link" aria-hidden="true"></i> View More</a>
        </div>
      </div>
    </div>

  </div>
  <div class="row">

    <!-- Card 1 -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><i class="fa fa-ship" aria-hidden="true"></i> {{$mastersCount}}</h5>
          <p class="card-text">Master Shipments</p>
          <a href="/shipments" class="btn btn-sm btn-primary"><i class="fa fa-link" aria-hidden="true"></i> View More</a>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><i class="fa fa-ship" aria-hidden="true"></i> {{$housesCount}}</h5>
          <p class="card-text">House Shipments</p>
          <a href="/shipments" class="btn btn-sm btn-primary"><i class="fa fa-link" aria-hidden="true"></i> View More</a>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title"><i class="fa fa-th-large" aria-hidden="true"></i> {{$containersCount}}</h5>
          <p class="card-text">Containers</p>
          <a href="/shipments" class="btn btn-sm btn-primary"><i class="fa fa-link" aria-hidden="true"></i> View More</a>
        </div>
      </div>
    </div>

  </div>
  <div class="row">
      <div class="col-md-4 mb-4">
    <h2 style="margin-bottom: 15px; font-family: Arial, sans-serif;font-size:small;">Upload CSV File</h2>
    @if(session('success'))
        <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('csv.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="csvFile" id="csvFile" accept=".csv" 
               style="padding: 10px; border: 1px solid #ccc; border-radius: 5px; cursor: pointer; display: block; margin-bottom: 10px;font-size:small;">
        <button type="submit" 
                style="padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;font-size:small;">
            Upload
        </button>
    </form>
</div>
      <div class="col-md-4 mb-4">
          <a href="/bkp" class="btn btn-sm btn-danger">Backup Download</a>
      </div>
  </div>
</div>
@endsection
@section('readyJS')
<script>
    $(function() {
        console.log("Dashboard Loaded!");
    });
</script>
@endsection
@section('exJS')
@endsection