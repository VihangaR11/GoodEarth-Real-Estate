@extends('layouts.app')
@section('title','List a Property')
@section('content')
<div class="row justify-content-center"><div class="col-xl-9"><div class="mb-4"><div class="eyebrow">Property management</div><h1 class="page-title mt-2">List a property</h1><p class="muted">Reach people looking for homes, land and commercial spaces.</p></div><div class="soft-card p-4 p-md-5">@if($errors->any())<div class="alert alert-danger" role="alert"><strong>Please correct these errors:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif<form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">@csrf @include('properties._form')<div class="d-flex gap-2 flex-wrap mt-4"><button class="btn btn-earth btn-lg" type="submit">Publish Property</button><a class="btn btn-outline-secondary btn-lg" href="{{ route('properties.mine') }}">Cancel</a></div></form></div></div></div>
@endsection
