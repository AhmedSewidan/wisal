
	   <!-- start flags -->
	   <div class="container pt-5 pb-5  ">
		<div class="flags-section row ">
		    <div class="col-md-auto col-lg-5 m-auto   ">
      
			<div data-aos="flip-right" data-aos-duration="750" class="d-flex  pt-5 row flagss">
				@include("apps::dashboard.components.sections.children-builder",['childName' => 'members-2',])
			 </div>
      
		    </div>
      
		    <div data-aos="flip-left" data-aos-duration="750" class="map  text-center col-md-auto col-lg-7 ">
			 <img src="{{getCustomValue($section,('img'),"/front/assets/imgs/mdtech map 1.png",true)}}" class="img-fluid" alt="">
		    </div>
      
      
		</div>
	   </div>
