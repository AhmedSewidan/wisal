
@php
	$col = $childrenCount > 4 ? 2 : ( 12 /  $childrenCount );
@endphp
<div class="col-md-{{$col}} col-lg-{{$col}} mb-{{$col}}">
	@if($section)
	<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif
	<button id="tab_key_btn_{{getCustomValue($child,'tab_key',$child?->id)}}" class="btn box-shadow btn-block w-100 p-3 rounded-pill {{$loop->first ? 'btn-active' : ''}} fw-semibold border-0 bg-white" 
	onclick="switchToKey('{{getCustomValue($child,'tab_key',$child?->id)}}')" >
		{{getCustomValue($child,('title_'.locale()),"العنوان")}}
	</button>
</div>