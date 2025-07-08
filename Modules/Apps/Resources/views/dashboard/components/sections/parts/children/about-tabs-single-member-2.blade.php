
   <div class="col">
	@if($child)
	<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif
	<div class="card border-0">
	    <img src="{{getCustomValue($child,('img'),"/front/assets/imgs/prisdent-of-ithad.png",true)}}" class="img-fluid m-auto box-shadow  " width="280px"
		 >
	    <div class="card-body">
		 <div class="card-text text-blue">
			<p  class="fw-normal about-p">
				{{getCustomValue($child,('title_'.locale()),"العنوان")}}
			</p>
			<p  class="fw-semibold ">
				{!! getCustomValue($child,('description_'.locale()),"التفاصيل") !!}
			</p>
		 </div>
	    </div>
	</div>
   </div>