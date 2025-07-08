<h4 class="py-3 breadcrumb-wrapper mb-4">
       @foreach($breadcrumb as $url => $title)
              @if ($loop->last)
                     <a href="{{$url}}">
                            {{$title}}
                     </a>
              @else
                     <a href="{{$url}}">
                            <span class="text-muted fw-light">{{$title}} /</span>
                     </a> 
              @endif
       @endforeach
</h4>