
 <div class="card  border-0  rounded-4" style="width: 24rem;">
	@if($child)
	<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif
	<img src="{{getCustomValue($child,('img'),"/front/assets/imgs/prisdent-of-ithad.png",true)}}" 
	class=" img-fluid m-auto box-shadow" width="350px"
	    >
	<div class="card-body">
		<div class="card-text text-blue">
			<p  class="fw-normal about-p mt-1">
				{{getCustomValue($child,('title_'.locale()),"العنوان")}}
			</p>
			<p  class="fw-semibold ">
				{!! getCustomValue($child,('description_'.locale()),"التفاصيل") !!}
			</p>

		</div>
	    
		@if(getCustomValue($child,('url'), false) || !$child)
			<a href="{{getCustomValue($child,('url'), '#')}}" class="btn lemon-btn text-white"> 
				{{getCustomValue($child,('btn_title_'.locale()), "اقرأ المزيد")}}
			</a>
		@endif
	</div>
   </div>