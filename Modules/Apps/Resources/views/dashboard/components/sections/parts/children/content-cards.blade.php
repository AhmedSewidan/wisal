
<div class="box-shadow  me-2  nums">
	@if($section)
		<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif
	<h1 class="text-red fs-2 pt-4 fw-bold "> % 

		<span class="num counterUp">{{getCustomValue($child,'number',120)}}</span>
	</h1>
	<p>
		{{getCustomValue($child,('title_'.locale()),"العنوان")}}
	</p>
</div>