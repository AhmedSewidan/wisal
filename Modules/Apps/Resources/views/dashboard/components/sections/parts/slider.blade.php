<!--start carousel -->
<div id="hero-carousel" class="carousel slide cst-carosuel" data-bs-ride="carousel">
	<!-- carousel-indicators -->
	<div class="carousel-indicators">
		@include("apps::dashboard.components.sections.parts.children.sliders.btns",['childrenCount' => $childrenCount])
	</div>
	<!-- carousel-caption -->
	<div class="carousel-inner text-center">
		@include("apps::dashboard.components.sections.children-builder",[
			'childName' => 'sliders.card',
			'insidechild' => true
		])
   	</div>
</div>
   <!--end carousel -->
