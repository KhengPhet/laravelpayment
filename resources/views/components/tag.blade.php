
    <div class="card-header">Tags</div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm-6">
                @foreach ($sidebar_tags as $sidebar_tag )
                    <ul class="list-unstyled mb-0">
                        <li><a href="{{route('home',['tag_id'=>$sidebar_tag->id])}}">{{$sidebar_tag->name}}</a></li>
                     </ul>
                @endforeach
            </div>
        </div>
    </div>