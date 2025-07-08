
    <!-- content -->
    <div class="news-content pt-4 pb-5 position-relative">
	<img src="/front/assets/imgs/shape-1.svg" width="35px" class=" end-0 shape-top position-absolute img-fluid" alt=""
	    srcset="">
	<img src="/front/assets/imgs/Ellipse 18.png" class="top-50 position-absolute img-fluid" width="35px" alt="circle"
	    srcset="">
	<div class="container">
	    <div class="row">
		 <div class=" text-center">
		     <img src="{{getCustomValue($section,('img'),"/front/assets/imgs/artical-img.png",true)}}" class="img-fluid" width="1100px" alt="artical">
			<h5 class="text-blue fw-semibold">
				{{getCustomValue($section,('title_'.locale()),"العنوان")}}
			</h5>
		 </div>
		 <div class="text-center col-12 col-md-10 c fw-semibold mt-3 m-auto">
			<p class="lh-base">
				{!! getCustomValue($section,('description_'.locale()),"التفاصيل") !!}
			</p>
		 </div>
	    </div>
	</div>
   </div>

   <!-- content -->
