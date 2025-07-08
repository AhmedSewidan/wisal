
<div class="col-sm-6">
	@if($section)
		<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif

	<a class="d-flex align-items-center"  href="{{getCustomValue($child,('url'), "#")}}">
		<img src="{{getCustomValue($child,('img'),"/front/assets/imgs/countries/30.png",true)}}" alt="" srcset="">
		<p>{!!getCustomValue($child,('country_name_'.locale()), " إسم الدولة")!!}</p>
	</a>
</div>