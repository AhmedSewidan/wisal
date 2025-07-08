
@if(isset(explode('.',request()->route()->getName())[0]) && explode('.',request()->route()->getName())[0] == 'dashboard')
<div class="edits-options  {{$class}}  {{$isChild ? 'child-options' : ''}}" style="{{$childoptions}}">
	<div class="course-group mb-0 d-flex">
		<div class="manage-content-options {{$isChild ? 'child-btn' : ''}} d-flex align-items-center justify-content-center">

			@if(!$isChild && customSectionHasChiled($section->type))
				<a 
					href="javascript:;" 
					onclick="addChildSection('{{$page->id}}','{{$section->id}}')" 
					class="btn btn-success" >
					<i class="fa fa-plus"></i> {{$isChild ? '' :'إضافة'}}
				</a>
			@endif

			<a 
				href="{{route("dashboard.customsectionvalues.edit", $section->value->id)}}"  
				class="btn btn-success" >
				<i class="fa fa-edit"></i> 
				{{$isChild ? '' :'تعديل'}}
				
			</a>
			<a href="javascript:;"  onclick="deleteRow('{{route('dashboard.customsections.destroy', $section->id)}}','section-{{$section->id}}')"  class="btn btn-danger" >
				<i class="fa fa-trash"></i> 
				{{$isChild ? '' :'حذف'}}
			</a>
		</div>
	</div>
</div>
@endif