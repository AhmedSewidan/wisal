<div>
  <div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
      <div class="modal-content p-3 p-md-5">
        <div class="modal-body">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        @php $model = new $model @endphp
        {!! Form::model($model,[
          'url'=> route("{$mainroute}store"),
          'id'=>'form',
          'role'=>'form',
          'method'=>'POST',
          'class' => 'row g-3',
          'files' => true
        ])!!}
        @include("{$formpath}",[
          'model' => $model
        ])
        <div class="modal-footer">
          <div class="row" style="display: contents;">

            @include('apps::dashboard.layouts._ajax-msg')
          </div>
          <button type="submit" id="submit" class="btn btn-primary">
            <x-btn-spinner :title="__('apps::dashboard.buttons.add')"/>
          </button>
        </div>
        {!! Form::close()!!}
      </div>
    </div>
  </div>
</div>
