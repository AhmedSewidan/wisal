


@if($loop->last)
	<li class="breadcrumb-item bread-li">
		<a href="{{getCustomValue($child,('url'), "#")}}">
			{{getCustomValue($child,('title_'.locale()), "العنوان ")}}
		</a>
	</li>
@else
	<li class="breadcrumb-item active" aria-current="page">
		{{getCustomValue($child,('title_'.locale()), "العنوان ")}}
	</li>
@endif
@if($section)
<x-section-options :page="$page" :section="$child" :isChild="true"/>
@endif