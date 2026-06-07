@extends('layouts.admin')

@section('title', 'Edit Payment Setting')

@section('content')
<div class="p-gutter">
    @include('admin.payment._form')
</div>
@endsection