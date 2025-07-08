<div class="fw-semibold col-6 col-md-3 mb-4  mb-md-0">
	@if($section)
		<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif
       <p class="fs-6 fs-lg-5">
              <img src="{{getCustomValue($child,('img'),"/front/img/mosque.png",true)}}" style="width: 23px;" class="card-img ">
              {{getCustomValue($child,('title_'.locale()),"العنوان")}}
       </p>
       <p class="text-blue "> {{getCustomValue($child,('title_two_'.locale()),"العنوان")}}</p>
</div>