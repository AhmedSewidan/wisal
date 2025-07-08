@extends('apps::dashboard.components.sections.layout')
@section('section')

	@foreach(array_keys(Modules\Apps\Entities\FrontSection::TYPES) as $fileName)
		<div class="choose-section" onclick="chooseSection('{{$fileName}}')">
			@include("apps::dashboard.components.sections.section-builder",['file' => $fileName])
		</div>
		<div class="line-ms"> </div>
	@endforeach

@stop
@push('styles')
<style>
	
.line-ms {
    height: 23px;
    margin: 20px 0px;
    background-image: url('{{asset("/front/img/line.png")}}');
}

.choose-section:hover{
    border: 4px solid #c2d500;
    box-shadow: 1px 1px 1px red;
    cursor: pointer;
}

.choose-section{
    margin: 20px 100px;
}


.course-five-item {
    margin-bottom: 20px
}
</style>
@endpush
@push('scripts')
<script>
	
	function chooseSection(sectionId){

		// Edit
		var url = '{{ route("dashboard.pages.add.section", [$model->id,":id"]) }}';
		url = url.replace(':id', sectionId);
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