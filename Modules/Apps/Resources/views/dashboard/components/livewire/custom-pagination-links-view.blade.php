
@if ($paginator->hasPages())

<div class="demo-inline-spacing">
       <!-- Basic Pagination -->
       <nav aria-label="Page navigation">
              <ul class="pagination">
                     <li class="page-item prev">
                            @if ($paginator->onFirstPage())
                                   <button wire:click="previousPage" wire:loading.attr="disabled" rel="prev" class="page-link">
                                          <i class="tf-icon bx bx-chevrons-left"></i>
                                   </button>
                            @else
                                   <a class="page-link" href="javascript:void(0);"
                                   ><i class="tf-icon bx bx-chevrons-left"></i
                                   ></a>
                            @endif
                     </li>
                     <li class="page-item">
                            <button class="page-link" href="javascript:void(0);">1</button>
                     </li>
                     <li class="page-item next">
                            @if ($paginator->hasMorePages())
                                   <button wire:click="nextPage" wire:loading.attr="disabled" rel="next" class="page-link">
                                          <i class="tf-icon bx bx-chevrons-right"></i>
                                   </button>
                            @else
                                   <a class="page-link" href="javascript:void(0);"
                                   ><i class="tf-icon bx bx-chevrons-right"></i
                                   ></a>
                            @endif
                     </li>
              </ul>
       </nav>
       <!--/ Basic Pagination -->
</div>
@else
<div class="demo-inline-spacing">
       <!-- Basic Pagination -->
       <nav aria-label="Page navigation">
              <ul class="pagination">
              <li class="page-item first">
                     <button class="page-link" disabled>
                            <i class="tf-icon bx bx-chevrons-left"></i>
                     </button>
              </li>
              
              <li class="page-item last">
                     <button class="page-link" disabled>
                            <i class="tf-icon bx bx-chevrons-right"></i>
                     </button>
              </li>
              </ul>
       </nav>
       <!--/ Basic Pagination -->
</div>
@endif