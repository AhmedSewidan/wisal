
@if (request()->has('components.0.calls.0.method') && request()->input('components.0.calls.0.method') == 'submitExport')
       <th class="th-sortable">
              {!! $slot !!}
       </th>  
@else
       <th class="th-sortable" wire:click="changeSortKey('{{$sortKey}}')">
              @if(isset($this->req['order_by']) && $this->req['order_by'] == $sortKey)
                     <span>
                            <i 
                            class="fa-solid fa-caret-{{
                                   isset($this->req['order_dir']) && $this->req['order_dir'] == 'asc' ? "up" : "down"}}"></i>
                     </span>
              @endif
              {!! $slot !!}
       </th>
@endif