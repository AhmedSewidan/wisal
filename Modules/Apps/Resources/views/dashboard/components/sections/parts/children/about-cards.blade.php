
<div class="col ">
	<div class="card border-0 box-shadow rounded-4">

		@if($section)
			<x-section-options :page="$page" :section="$child" :isChild="true"/>
		@endif
		<div class="card-body text-blue text-center">
			<img src="{{getCustomValue($child,('img'),"/front/assets/imgs/icon-13-75x75 1.png",true)}}" class="img-fluid pt-3" width="60px" alt="...">
			<h2 class="card-title pt-3">
				{{getCustomValue($child,('title_'.locale()),"العنوان")}}
			</h2>
			<div class="pt-3">
				<p class="card-text fw-semibold mt-4">
					{!! getCustomValue($child,('description_'.locale()),"التفاصيل") !!}
				</p>	
			</div>

		</div>
	</div>
   </div>