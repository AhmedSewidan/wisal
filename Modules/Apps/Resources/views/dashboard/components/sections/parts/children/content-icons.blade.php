
<div class="text-center mb-5 mb-lg-auto">
	@if($section)
		<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif
	<img src="{{getCustomValue($child,('img'),"/front/assets/imgs/calender.png",true)}}" style="width: 68px;">
	<p class="mt-2">
		{{getCustomValue($child,('title_'.locale()),"العنوان")}}
	</p>
	<p class="text-blue"> 
		{{getCustomValue($child,('title_two_'.locale()),"العنوان الثاني")}}
	 </p>
</div>