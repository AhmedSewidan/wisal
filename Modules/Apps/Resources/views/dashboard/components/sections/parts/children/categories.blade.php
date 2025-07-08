
<div data-aos="flip-up" data-aos-duration="750" class=" col-10  col-md-6 col-lg-3  ">
	@if($section)
		<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif
	<div class="card  border-0 pt-5">
		{{-- <a href="{{getCustomValue($child,('url'), '#')}}"> --}}
			<img src="{{getCustomValue($child,('img'),"/front/assets/imgs/user 1.png",true)}}" class="card-img ">
			
			<div class="card-img-overlay position-absolute">
				<h5 class="card-title  position-relative  ">
					{{getCustomValue($child,('btn_title_'.locale()), "اقرأ المزيد")}}
				</h5>
			</div>
		{{-- </a> --}}
	</div>
</div>