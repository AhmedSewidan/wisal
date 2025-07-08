

	   <!-- start Features -->
    	<div class="missions pt-4 pb-5">
		<div class="container">
			<div class="main-title mb-2 mt-5 row">
				<div class="col-sm-4 text-center">
				    <h1 class="mb-4">{{getCustomValue($section,('title_'.locale()),"العنوان")}}</h1>
				</div>
				<div class="col-sm-5">
					<p class="lh-lg fs-5 ">
					      {!! getCustomValue($section,('description_'.locale()),"التفاصيل") !!}
					</p>
				</div>
			</div>
		</div>
		
		<div class="row text-center  justify-content-center">
			@include("apps::dashboard.components.sections.children-builder",['childName' => 'categories'])
		</div>
	</div>
	<!-- end Features -->