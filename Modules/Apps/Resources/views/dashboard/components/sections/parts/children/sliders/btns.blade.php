<button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="0" class="active"
		 aria-current="true" aria-label="Slide 1"></button>

@for($i = 1; $i < ($childrenCount ?? 3); $i++)
<button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="{{$i}}" aria-label="Slide {{$i}}"></button>
@endfor