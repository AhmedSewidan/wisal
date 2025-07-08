@foreach($page->frontSections()->with(['value'])->orderBy('order')->get() as $section)
	@if($section->value)
		@include("apps::dashboard.components.sections.section-builder",['file' => $section->type,'section' => $section,'page' => $page])
	@endif
@endforeach