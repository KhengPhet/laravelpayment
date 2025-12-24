<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Blog Name</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            @foreach ($nav_categories as $navbar)
              <li class="nav-item">
              <a class="nav-link active" href="{{route('home',['category_id'=>$navbar->id])}}">{{$navbar->name}}</a>
            </li>
            @endforeach
  
            @if (auth()->check())
            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle"
                href="#"
                id="navbarDropdown"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                Manage
              </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li>
                  <a class="dropdown-item" href="{{route('admin.category.index')}}"
                    >Category</a
                  >
                </li>
                <li>
                  <a class="dropdown-item" href="{{route('admin.tag.index')}}">Tag</a>
                </li>
                <li><hr class="dropdown-divider" /></li>
                <li>
                  <a class="dropdown-item" href="{{route('admin.post.index')}}"
                    >Post</a
                  >
                </li>
              </ul>
            </li>
              <li class="nav-item">
              <form action="{{route('logout')}}" method="POST">
                @csrf
                <button class="nav-link active" role="button" type="submit">LogOut</button>
              </form>
              {{-- <a class="nav-link active" href="{{route('login')}}">LogOut</a> --}}
            </li>
            @else
              <li class="nav-item">
              <a class="nav-link active" href="{{route('login')}}">Login</a>
            </li>
            @endif
          </ul>
        </div>
      </div>
    </nav>