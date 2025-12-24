@extends('layouts.app');
@section('title', 'Home Page')

@push('page-styles')
    <style>
    .image_post {
        height: 250px;
        object-fit: cover;
    }

    .card-text {
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
    }
</style>
@endpush

@section('content')
<!-- Page content-->
<div class="row">
    <!-- Blog entries-->
    <div class="col-lg-8">
        <!-- Nested row for non-featured blog posts-->
        <div class="row">
            {{-- <div class="col-lg-12">
                <!-- Featured blog post-->
                <div class="card mb-4">
                    <a href="{{route('article')}}"><img class="card-img-top"
                            src="https://dummyimage.com/850x350/dee2e6/6c757d.jpg" alt="..." /></a>
                    <div class="card-body">
                        <div class="small text-muted">January 1, 2022</div>
                        <h2 class="card-title">Featured Post Title</h2>
                        <p class="card-text">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                            Reiciendis aliquid atque, nulla? Quos cum ex quis soluta, a
                            laboriosam. Dicta expedita corporis animi vero voluptate
                            voluptatibus possimus, veniam magni quis!
                        </p>
                        <a class="btn btn-primary" href="{{ route('article') }}">Read more →</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <!-- Blog post-->
                <div class="card mb-4">
                    <a href="{{route('article')}}"><img class="card-img-top"
                            src="https://dummyimage.com/700x350/dee2e6/6c757d.jpg" alt="..." /></a>
                    <div class="card-body">
                        <div class="small text-muted">January 1, 2022</div>
                        <h2 class="card-title h4">Post Title</h2>
                        <p class="card-text">
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                            Reiciendis aliquid atque, nulla.
                        </p>
                        <a class="btn btn-primary" href="{{route('article')}}">Read more →</a>
                    </div>
                </div>
            </div> --}}
            @foreach ( $posts as $post)
            <div class="col-lg-6">
                <!-- Blog post-->
                <div class="card mb-4">
                    <a href="{{route('article' , ['id'=>$post->id])}}">
                        <img class="card-img-top image_post" src="{{$post->image}}" alt="..." /></a>
                    <div class="card-body">
                        <div class="small text-muted">{{$post->displayData()}}</div>
                        <h2 class="card-title h4">{{$post->title}}</h2>
                        <p class="card-text">
                            {{$post->content}}
                        </p>
                        <a class="btn btn-primary" href="{{route('article' , ['id'=>$post->id])}}">Read more →</a>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
        <!-- Pagination-->
        <nav aria-label="Pagination">
            <hr class="my-0" />
            <ul class="pagination justify-content-center my-4">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Newer</a>
                </li>
                <li class="page-item active" aria-current="page">
                    <a class="page-link" href="#!">1</a>
                </li>
                <li class="page-item"><a class="page-link" href="#!">2</a></li>
                <li class="page-item"><a class="page-link" href="#!">3</a></li>
                <li class="page-item disabled">
                    <a class="page-link" href="#!">...</a>
                </li>
                <li class="page-item"><a class="page-link" href="#!">15</a></li>
                <li class="page-item">
                    <a class="page-link" href="#!">Older</a>
                </li>
            </ul>
        </nav>
        {{ $posts->links()}}
    </div>
    <!-- Side widgets-->
    <div class="col-lg-4">
        <!-- Search widget-->
        <div class="card mb-4">
            @include('components.search')
        </div>

        <!-- Tags widget-->
        <div class="card mb-4">
            @include('components.tag')
        </div>

    </div>
</div>
@endsection