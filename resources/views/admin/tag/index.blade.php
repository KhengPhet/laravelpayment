@extends('layouts.app')
@section('title', 'Tag List')
@section('content')
<!-- Page content-->
<div class="container my-5">
  <div class="row">
    <div class="d-flex justify-content-between mb-2">
      <h3>Tag List</h3>
      <a class="btn btn-success" href="{{route('admin.tag.create')}}" role="button">Create</a>
    </div>
    <!-- Blog entries-->
    <div class="col-lg-12">
      <div class="card p-3">
        <table id="datatable" class="table table-striped" style="width: 100%">
          <thead>
            <tr>
              <th>No</th>
              <th>Tag</th>
              <th style="width: 100px">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($tags as $t )
            <tr>
              <td>{{$loop->iteration}}</td>
              <td>{{$t->name}}</td>
              <td class="d-flex gap-2">
                <a class="btn btn-primary btn-sm" href="{{route('admin.tag.edit', ['id'=>$t->id])}}"
                  role="button">Edit</a>
                <form action="{{route('admin.tag.delete' , ['id'=>$t->id])}}" method="POST">
                  @method('DELETE')
                  @csrf
                  <button class="btn btn-danger btn-sm" role="button" type="submit">Delete</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection