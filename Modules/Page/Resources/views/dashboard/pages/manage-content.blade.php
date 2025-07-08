@extends('apps::dashboard.components.sections.layout')
@section('section')
	<a class="btn btn-primary add-section" href="{{route("dashboard.pages.add.section.view",$model->id)}}">
		<i class="fa fa-plus"></i> 
		إضافة قالب جديد
	</a>
	<div style="margin: 60px 0px;"></div>

	@foreach($model->frontSections()->with(['value'])->orderBy('order')->get() as $section)

		@if($section->value)
			<div id="section-{{$section->id}}">
				<x-section-options :page="$model" :section="$section"/>
				@include("apps::dashboard.components.sections.section-builder",['file' => $section->type,'section' => $section,'page' => $model])
			</div>
		@endif
	@endforeach
@stop
@push('styles')
	<style>
		.add-section{
			position: fixed;
			z-index: 10000;
			margin: 11px;
			font-size: 12px;
			font-weight: 900;
			width: auto;
			top:0;
			left: 0;
		}

		.edits-options {
			width: max-content;
			position: absolute;
			z-index: 1000;
			margin: 36px 42px;
			background: white;
			padding: 5px 6px;
			border-radius: 8px;
			box-shadow: 1px 1px 7px 1px #00000063;
		}

		.manage-content-options a {
			margin: 0px 5px;
			width: max-content;
		}

		.child-options {
			margin: -32px 0px;
    			height: min-content;
			position: relative;
			width:max-content !important;
		}

		.under-header {
			margin: 0px 20px !important;
			width: auto;
		}

		.child-btn {
		}

		.profile-share a{
			width: auto !important;
			height: 0px !important;
			font-size: 13px !important;
   	 		padding: 13px !important;

		}

		.profile-share a i{
   	 		padding: 0px 4px !important;

		}

	</style>
@endpush

@push('scripts')
<script>
	refreshSlider();
	// DELETE ROW FROM DATATABLE
	function deleteRow(url,id=null,isclass = false)
	{
	    var _token  = $("meta[name='_token']").attr("content");;
	    	Swal.fire({
			title: '{{__('apps::dashboard.messages.delete')}}',
			icon: "warning",
			showCancelButton: true,
			confirmButtonColor: "#3085d6",
			cancelButtonColor: "#d33",
			confirmButtonText: "{{__('apps::dashboard.buttons.yes')}}",
			cancelButtonText: "{{__('apps::dashboard.buttons.no')}}"
			}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
				method  : 'DELETE',
				url     : url,
				data    : {
					_token  : _token
				},
				success: function(msg) {
					Swal.fire({
						position: "center",
						icon: "success",
						title: msg[1],
						showConfirmButton: false,
						timer: 1500
					});
					
					if(id){
						if(isclass){
	
						$('.'+id).remove();
						}else{
	
						$('#'+id).remove();
						}
					}
				},
				error: function( msg ) {
					
					Swal.fire({
						position: "center",
						icon: "error",
						title: msg[1],
						showConfirmButton: true,
					});
				}
			  });
			}
		});
	}
   
   </script>

<script>
	function addChildSection(pageID,sectionId){

		// Edit
		var url = '{{ route("dashboard.pages.add.child.section", [":pageID",":sectionId"]) }}';
		url = url.replace(':pageID', pageID);
		url = url.replace(':sectionId', sectionId);
		$.ajax({

			
			url: url,
			type: 'GET',
			dataType: 'JSON',
			data:  [],
			contentType: false,
			cache: false,
			processData:false,

			beforeSend : function(){
				
				Swal.fire({
				position: 'center',
					icon: 'success',
					title: "جاري الإضافة",
					showConfirmButton: false,
					timer: 200000
				});
			},
			success:function(data){

				if (data['url']) {
					var url = data['url'];

					if (url) {
						if (data['blank'] && data['blank'] == true) {

							window.open(url, '_blank');
						} else {
							window.location.replace(url);
						}
					}
				}

			},
		});
	}
</script>
@endpush