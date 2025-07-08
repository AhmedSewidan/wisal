<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{asset((Setting::get('icon')?? "front/logo.png"))}}" class="logo" alt=" Logo" style="width:auto">
<br>
@if (trim($slot) === 'Laravel')
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
