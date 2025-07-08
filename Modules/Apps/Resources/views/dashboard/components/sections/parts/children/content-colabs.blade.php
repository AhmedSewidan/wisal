

<div class="accordion-item  border-0 mb-4 rounded-4 box-shadow">
	@if($section)
		<x-section-options :page="$page" :section="$child" :isChild="true"/>
	@endif
	<h2 class="accordion-header  bg-white rounded-4 border-0">
	    <button class="accordion-button bg-white  border-0 collapsed rounded-4"
		 type="button" data-bs-toggle="collapse" data-bs-target="#flush-{{$loop->index}}"
		 aria-expanded="false" aria-controls="flush-{{$loop->index}}">
		 <ul>
		     <li>
			  <p> 
				{{getCustomValue($child,('title_'.locale()),"العنوان")}}
			  </p>
		     </li>
		 </ul>
	    </button>
	</h2>
	<div id="flush-{{$loop->index}}" class="accordion-collapse collapse" data-bs-parent="#acc-x">
	    <div class="accordion-body ">
		<p>
			{!! getCustomValue($child,('description_'.locale()),"التفاصيل") !!}
		</p>
	    </div>
	</div>
</div>