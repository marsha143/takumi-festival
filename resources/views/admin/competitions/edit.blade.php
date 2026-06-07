@extends('layouts.admin')
@section('title', 'Edit Competition')

@section('content')
    <div class="p-gutter">
        @include('admin.competitions._form')
    </div>
@endsection