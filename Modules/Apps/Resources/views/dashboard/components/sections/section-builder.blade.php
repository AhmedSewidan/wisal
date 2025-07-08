@php 
	$section = isset($section) ? $section : null;
	$page = isset($page) ? $page : null; 
	$childrenCount = $section ? optional(optional($section)->children())->where(function($q){
		if(!( request()->route() && isset(explode('.',request()->route()->getName())[0]) && explode('.',request()->route()->getName())[0] == 'dashboard')){
			$q->active();
		}
	})->orderBy('order')->count() : 0;
	$children = $section ? optional(optional($section)->children())->where(function($q){
		if(!( request()->route() && isset(explode('.',request()->route()->getName())[0]) && explode('.',request()->route()->getName())[0] == 'dashboard')){
			$q->active();
		}
	})->orderBy('order')->get() : [];
@endphp

@if(!str_contains($file,'child_'))
	@if(str_contains($file,'content'))


	<div class="coureses-content">
		<div class="container">
		<div class="row ">
	@endif
				@include("apps::dashboard.components.sections.parts.".$file,[
					'section' => $section,
					'page' => $page,
					'childrenCount' => $childrenCount,
					'children' => $children
				])

	@if(str_contains($file,'content'))
		</div>
		</div>
	</div>
	@endif
@endif