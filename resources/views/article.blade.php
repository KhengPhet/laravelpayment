@extends('layouts.app');
@section('title', 'Blog Page');
@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Post content-->
        <article>
            <!-- Post header-->
            <header class="mb-4">
                <!-- Post title-->
                <h1 class="fw-bolder mb-1">{{$post->title}}</h1>
                <!-- Post meta content-->
                <div class="text-muted fst-italic mb-2">
                     Posted on {{ $post->displayData() ?? now()->format('M d, Y') }} 
                </div>
                <!-- Post categories-->
                @foreach ($post->tags as $tag)
                    
                @endforeach
                <a class="badge bg-secondary text-decoration-none link-light" href="#!">{{$tag->name}}</a>
            </header>
            <!-- Preview image figure-->
            <figure class="mb-4">
                <img class="img-fluid rounded" src="{{$post->image}}" alt="..." />
            </figure>
            <!-- Post content-->
            <section class="mb-5">
               {{$post->content}}
            </section>
        </article>
    </div>
    <!-- Side widgets-->
    <div class="col-lg-4">
        <!-- Search widget-->
        <div class="card mb-4">
            <div class="card-header">Search</div>
            <div class="card-body">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Enter search term..."
                        aria-label="Enter search term..." aria-describedby="button-search" />
                    <button class="btn btn-primary" id="button-search" type="button">
                        Go!
                    </button>
                </div>
            </div>
        </div>
        <!-- Tags widget-->
        <div class="card mb-4">
            @include('components.tag')
        </div>
    </div>
</div>
@endsection