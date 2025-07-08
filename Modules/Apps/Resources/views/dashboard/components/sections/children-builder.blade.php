@php 
	if(!$section && isset(explode('.',request()->route()->getName())[0]) && explode('.',request()->route()->getName())[0] == 'dashboard'){
		$childrenCount = 3;
		$children = [null,null,null];
	}
@endphp
@foreach($children as $child)
	@include("apps::dashboard.components.sections.parts.children.{$childName}",['child' => $child])
@endforeach