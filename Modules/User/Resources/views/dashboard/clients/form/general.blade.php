

{!! field()->text('name', __('user::dashboard.clients.form.name')) !!}
{!! field()->email('email', __('user::dashboard.clients.form.email')) !!}
{!! field()->number('phone', __('user::dashboard.clients.form.phone')) !!}
{!! field()->password('password', __('user::dashboard.clients.form.password')) !!}
{!! field()->password('password_confirmation', __('user::dashboard.clients.form.password_confirmation')) !!}

{{-- {!! field()->number('points', 'النقاط') !!}
{!! \Helper\Field::checkBox('activation','حالة التفعيل',['checked' => ($model->activation != 'deactivate' ? true : false)]) !!}
{!! \Helper\Field::checkBox('remove_device','إعادة تهيئة الجهاز',['checked' =>  false]) !!} --}}
