

	<div class="carousel-item active c-item position-relative">

		@if($section)
			<x-section-options :page="$page" :section="$child" :isChild="true" :class="'under-header'"/>
		@endif
	    <div class="gradient h-100 w-100 top-0 end-0 position-absolute"></div>
	    <img src="{{getCustomValue($child,('img'), "https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=1472&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",true)}}"
		 class=" d-block w-100 h-100 object-fit-cover" alt="slid-1 ">
	    <div class=" carousel-caption cst-caption text-start ">
		
		{!! getCustomValue($child,('description_'.locale()), '<h1 class="fs-md-2 pb-2 pd-md-4">مشروع التركيز علي </h1>') !!}

		@if(getCustomValue($child,('url'), false) || !$child)
			<div class="p-caption text-center">
				<a class="text-decoration-none color  text-white  " href="{{getCustomValue($child,('url'), "#")}}">
					<p class="mt-4 ms-4  p-2 ms-md-5 bg-primary">
						{{getCustomValue($child,('btn_title_'.locale()), "اقرأ المزيد")}}
					</p>
				</a>
			</div>
		@endif
	    </div>
	</div>