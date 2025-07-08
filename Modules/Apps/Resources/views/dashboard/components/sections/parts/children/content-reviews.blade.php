<div class="  position-relative user-opinion text-center box-shadow rounded-4">
	@if($section)
		<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif
	<div>

	<p class="mt-3 col-10 mb-2 text-center m-auto qoute">
		{{getCustomValue($child,('title_'.locale()),"العنوان")}}
	</p>

	    <img src="{{getCustomValue($child,('img'),"/front/assets/imgs/img-courses.png",true)}}" style="width: 125px;" class="mt-3 img-fluid user-img-opinion"
		 alt="user">
	    <p class="text-white mb-3">
		{{getCustomValue($child,"name","الإسم")}}
	    </p>
	</div>
	<img src="/front/assets/imgs/{{['Vector 841.png','Vector - courses.png'][rand(0,1)]}}"
	    class="position-absolute bottom-0 start-0 img-fluid " 
	    alt="clip-bath">

</div>