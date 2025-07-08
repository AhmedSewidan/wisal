<div class="row  messages-component">
    @php
        $editPermission = $user->can('edit_messages') ? true : false;
        $deletePermission = $user->can('delete_messages') ? true : false;
        $blockPermission = $user->can('block_ips') ? true : false;

        $isArabic = locale() == 'ar';
        $textAlign = $isArabic ? 'right' : 'left';
        $dir = $isArabic ? 'rtl' : 'ltr';
        $replyLeftEdit = $isArabic ? '90%' : '0%';
        $messageTopEdit = $isArabic ? '-9%' : '-8%';
        $messageLeftEdit = $isArabic ? '-2%' : '85%';
    @endphp
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" />
        <style>
            .messages-component {
                font-size: 22px;
            }

            .image-container img {
                transition: transform 0.3s ease;
                cursor: pointer;
            }

            .image-container:hover img {
                transform: scale(1.05);
                z-index: 10;
            }


            .fancy-frame {
                border: 1px solid #fff;
                border-radius: 12px;
                box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                overflow: hidden;
                background: linear-gradient(to bottom right, #f8f9fa, #e9ecef);
                padding: 6px;
            }

            .images-section {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
                gap: 10px;
            }

            .messages-component .message-container,
            .messages-component .reply-container {
                color: black;
            }

            .text-direction {
                text-align: {{ $textAlign }};
                direction: {{ $dir }};
            }

            .messages-component .message {
                position: relative;
                box-shadow: 0 0.125rem 0.875rem 0 rgb(0 0 0 / 13%);
                padding: 15px;

                border-radius: 20px 0px 20px 20px;
                width: 100%;
            }

            .messages-component .message-container {
                display: flex !important;
                justify-content: start;
                flex-direction: column;
                gap: 4px;
                align-items: start;
            }

            .messages-component .card-header {
                display: flex !important;
                justify-content: end;
                gap: 4px;
            }

            .messages-component .reply-container {
                display: flex !important;
                justify-content: start;
                flex-direction: column;
                gap: 4px;
                align-items: end;
            }

            .messages-component .reply-message {
                text-align: left
            }

            .messages-component {
                position: relative;

                .edit-message {
                    position: absolute;
                    top: -13px;
                    left: {{ $messageLeftEdit }};
                    font-size: 12px;
                }

                .cancel-reply {
                    position: absolute;
                    top: -4%;
                    left: {{ $replyLeftEdit }};
                }
            }

            .messages-component .reply-body {
                position: relative;
                gap: 5px;
                padding: 0px;
                box-shadow: 0 0.125rem 0.875rem 0 rgb(0 0 0 / 13%);
                border-radius: 0px 20px 20px 20px;
                width: 100%;
            }

            .images-section {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
                gap: 5px;
                margin: 10px 0;
            }

            .avatar {
                border-radius: 50%
            }

            textarea:focus {
                outline: none;
                border: 2px solid #5b6c8e !important;
            }

            textarea {
                width: 100%;
                border-radius: 20px !important;
                padding: 20px !important;
                border: 2px solid #ccc !important;
                overflow-y: auto;
                resize: none;
                min-height: 40px;
                max-height: 200px;
                padding-top: 30px !important;
                font-size: 22px !important;
                transition: height 0.2s ease;
            }

            /* .size-handler {
                    font-size: 21px;
                } */

            .timestamp {
                font-size: 9px;
            }

            .name-ip {
                font-size: 12px;
                color: black;
            }

            .card-body {
                padding-left: 10px;
                padding-right: 10px;
            }

            .reply-input-div {
                padding: 10px;
            }

            .hidden {
                display: none;
            }

            .reply-section {
                cursor: pointer;
            }

            .selected-images-preview {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin-top: 10px;
            }

            .preview-image-container {
                position: relative;
                width: 80px;
                height: 80px;
                border: 1px solid #ddd;
                border-radius: 4px;
                overflow: hidden;
            }

            .preview-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .remove-image-btn {
                position: absolute;
                top: 2px;
                right: 2px;
                width: 20px;
                height: 20px;
                background: rgba(255, 0, 0, 0.7);
                color: white;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 10px;
                cursor: pointer;
                border: none;
            }

            .logo-img {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
            }
        </style>
    @endpush
    @if (count($data))
        @foreach ($data as $model)
            <div class="col-md-6 main-container mb-3">
                <div class="card">
                    {!! Form::model($model, [
                        'url' => route('dashboard.messages.update', $model->id),
                        'id' => '',
                        'role' => 'form',
                        'method' => 'PUT',
                        'class' => 'updateForm',
                        'files' => true,
                    ]) !!}
                    <div class="card-body" style="padding-bottom: 7px">
                        <div class="message-container mb-4">
                            <div class="logo-img">
                                <img src="/admin/assets/img/avatars/user.jpg" alt="Client" class="avatar">
                                <div class="avatar" style="width:4rem">
                                    <img src="{{ asset('front/Logo.png') }}" alt />
                                </div>
                            </div>
                            <div class="bg-body message">
                                <div class="message-content mb-3">
                                    <p class="main-message-content text-direction size-handler"
                                        style="overflow: visible; white-space: pre-line">{{ $model->message }}</p>
                                    <div class="message-input-div" style="display: none;">
                                        <textarea placeholder="{{ __('Write') }}..." rows="4" name="message" id="message"
                                            class="message-input size-handler main-color form-control text-direction" style=" padding-top: 8px;">{{ $model->message }}</textarea>
                                    </div>
                                </div>
                                <div>
                                    @if (count($model->media))
                                        <div class="images-section">
                                            @foreach ($model->media as $photo)
                                                <div class="image-container fancy-frame">
                                                    <a href="{{ $photo->getUrl() }}"
                                                        data-lightbox="gallery-{{ $model->id }}"
                                                        data-title="{{ $photo->name ?? '' }}">
                                                        <img src="{{ $photo->getUrl() }}" alt="{{ $photo->name }}"
                                                            class="img-thumbnail lozad" width="100" height="100">
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="d-flex justify-content-between mt-3">
                                        <div class="name-ip">
                                            {{ $model->client?->name ?? $model->ip_address }}
                                        </div>
                                        <div class="timestamp">
                                            {{ \Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('hh:mm A - DD MMMM') }}
                                        </div>
                                    </div>
                                </div>
                                @if ($editPermission || $deletePermission || $blockPermission)
                                    <div class="edit-message">
                                        <div class="dropdown edit-message-dropdown">
                                            <button type="button" class="btn btn-lg p-3 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown" style="font-size: 30px">
                                                <i class="bx bx-dots-horizontal-rounded" style="font-size: 30px"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                @if ($editPermission)
                                                    <a href="javascript:void(0);"
                                                        class="dropdown-item edit-message-link">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                        @lang('Edit')
                                                    </a>
                                                @endif
                                                @if ($deletePermission)
                                                    <a href="javascript:void(0);" class="dropdown-item"
                                                        onclick="deleteRow('{{ route($mainRoute . 'destroy', $model->id) }}')">
                                                        <i class="fa-solid fa-trash"></i>
                                                        @lang('Delete')
                                                    </a>
                                                @endif
                                                @if ($blockPermission)
                                                    <a href="javascript:void(0);" class="dropdown-item"
                                                        onclick="toggleBlockIp('{{ $model->ip_address }}', {{ $model->is_ip_blocked ? 1 : 0 }})">
                                                        <i
                                                            class="bx bx-lock{{ $model->is_ip_blocked ? '-open ' : ' ' }}"></i>
                                                        {{ $model->is_ip_blocked ? __('Un block IP') : __('Block IP') }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="btn btn-sm btn-danger cancel-message-btn" style="display: none">
                                            <i class="fa-solid fa-xmark"></i>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="reply-container">
                            <img src="/admin/assets/img/avatars/user.jpg" alt="User" class="avatar">
                            <div class="bg-body2 reply-body reply-section" id="reply-section">
                                <div class="reply-message">
                                    <p class="reply-message-content pt-2 text-direction size-handler"
                                        style="overflow: visible; padding: 10px">
                                        @if ($model->reply)
                                            <span class="main-reply-content"
                                                style=" white-space: pre-line">{{ $model->reply }}</span>
                                        @else
                                            <span class="text-secondary">@lang('No response')</span>
                                        @endif
                                    </p>
                                    <div class="reply-input-div hidden">
                                        <div class="position-relative">
                                            <textarea placeholder="{{ __('Write') }}..." name="reply" rows="4" id="reply"
                                                class="reply-input size-handler form-control text-direction main-color"
                                                style="padding-top: 0px; padding-right: 40px;">{{ $model->reply }}</textarea>
                                            <button type="button" class="btn btn-sm position-absolute"
                                                style="top: 3px; left: -1px; font-size:24px;" id="image-upload-btn">
                                                <i class="fa-solid fa-image"></i>
                                            </button>
                                            <input type="file" class="image-input" id="image-input" name="reply_photos[]" multiple
                                                accept="image/*" style="display: none;">
                                        </div>
                                        <div class="selected-images-container mt-2" style="display: none;">
                                            <div class="selected-images-preview d-flex flex-wrap gap-2"></div>
                                        </div>
                                    </div>
                                    <div>
                                        @if (count($model->reply_media))
                                            <div class="images-section" style="padding: 0px 10px;">
                                                @foreach ($model->reply_media as $photo)
                                                    <div class="image-container fancy-frame">
                                                        <a href="{{ $photo->getUrl() }}"
                                                            data-lightbox="gallery-{{ $model->id }}"
                                                            data-title="{{ $photo->name ?? '' }}">
                                                            <img src="{{ $photo->getUrl() }}"
                                                                alt="{{ $photo->name }}" class="img-thumbnail lozad"
                                                                width="100" height="100">
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end mt-3">
                                    <div class="timestamp">
                                        {{ \Carbon\Carbon::parse($model->updated_at)->locale(locale())->isoFormat('hh:mm A - DD MMMM') }}
                                    </div>
                                </div>
                                @if ($editPermission)
                                    <div class="btn btn-sm btn-danger cancel-reply hidden">
                                        <i class="fa-solid fa-xmark"></i>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @if ($editPermission)
                            <div class="row mt-2">
                                <input type="hidden" name="message_status" id="messageStatusInput"
                                    value="{{ $model->message_status ?? 'published' }}">
                                @php
                                    if ($model->message_status == 'published') {
                                        $publishButton = 'btn-success';
                                        $privateButton = 'btn-outline-danger';
                                    } elseif ($model->message_status == 'private') {
                                        $publishButton = 'btn-outline-success';
                                        $privateButton = 'btn-danger';
                                    } else {
                                        $publishButton = 'btn-outline-success';
                                        $privateButton = 'btn-outline-danger';
                                    }
                                @endphp
                                <div class="col-md-12 text-center d-flex justify-content-center gap-3">
                                    <button type="button"
                                        class="btn btn-md {{ $publishButton }} update-btn publish-btn">
                                        @lang('Publish')
                                    </button>

                                    <button type="button"
                                        class="btn btn-md {{ $privateButton }} update-btn private-btn">
                                        @lang('Private')
                                    </button>
                                </div>
                                <button type="submit" class="btn btn-sm btn-primary update-btn submit-btn"
                                    style="display: none;">
                                    @lang('Save')
                                </button>
                            </div>
                        @endif
                    </div>
                    {!! Form::close() !!}
                </div>
            </div>
        @endforeach
        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-12">
                {{ $data->links() }}
            </div>
        </div>
    @else
        <div class="col-12">
            <div class="alert alert-info text-center">
                {{ __('No messages found') }}
            </div>
        </div>
    @endif
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
        <script>
            $(document).ready(function() {
                // message
                $(document).on('click', '.edit-message-link', function(e) {
                    e.preventDefault();
                    var $container = $(this).closest('.main-container');

                    $container.find('.cancel-message-btn').css('display', 'block');
                    $container.find('.edit-message-dropdown').css('display', 'none');

                    $container.find('.main-message-content').css('display', 'none');
                    $container.find('.message-input-div').css('display', 'block');

                    const $messageContent = $container.find('.main-message-content').text().trim();

                    const $messageInput = $container.find('.message-input').val($messageContent);
                    $messageInput.focus();
                    const textLength = $messageInput.val().length;
                    $messageInput[0].setSelectionRange(textLength, textLength);
                    $messageInput[0].scrollTop = $messageInput[0].scrollHeight;
                });

                $(document).on('click', '.cancel-message-btn', function(e) {
                    e.preventDefault();
                    var $container = $(this).closest('.main-container');

                    $container.find('.cancel-message-btn').css('display', 'none');
                    $container.find('.edit-message-dropdown').css('display', 'block');


                    const $messageContent = $container.find('.main-message-content').text().trim();

                    $container.find('.message-input').val($messageContent);

                    $container.find('.main-message-content').css('display', 'block');
                    $container.find('.message-input-div').css('display', 'none');
                });

                // Reply Section
                $(document).on('click', '.reply-section', function(e) {
                    e.preventDefault();
                    var $container = $(this).closest('.main-container');
                    $container.find('#reply-section').removeClass('reply-section');

                    $container.find('.cancel-reply').removeClass('hidden');

                    $container.find('.reply-message-content').addClass('hidden');
                    $container.find('.reply-input-div').removeClass('hidden');

                    const $replyContent = $container.find('.main-reply-content').text().trim();

                    const $replyInput = $container.find('.reply-input').val($replyContent);
                    $replyInput.focus();
                    const textLength = $replyInput.val().length;
                    $replyInput[0].setSelectionRange(textLength, textLength);
                    $replyInput[0].scrollTop = $replyInput[0].scrollHeight;
                });

                $(document).on('click', '.cancel-reply', function(e) {
                    e.preventDefault();
                    var $container = $(this).closest('.main-container');
                    $container.find('#reply-section').addClass('reply-section');

                    $container.find('.cancel-reply').addClass('hidden');

                    const $replyContent = $container.find('.main-reply-content').text().trim();

                    $container.find('.reply-input').val($replyContent);

                    $container.find('.selected-images-preview').empty();
                    $container.find('.image-input').val('');

                    $container.find('.reply-message-content').removeClass('hidden');
                    $container.find('.reply-input-div').addClass('hidden');
                });

                $(document).on('input', 'textarea', function() {
                    this.style.height = 'auto'; // reset height
                    this.style.height = (this.scrollHeight) + 'px'; // set new height based on content
                });

            });
        </script>
        <script>
            function successfully(data) {
                toastr.success(data[1]);
                Livewire.dispatch('refresh-page');
                //TODO
                $('.selected-images-preview').empty();
                $('.image-input').val('');
                $('.selected-images-container').hide();
                $('.reply-input').val('');
                $('.message-input').val('');
            }

            function displayMissing(data) {
                toastr.error(data[1]);
                Livewire.dispatch('refresh-page')
            }

            function toggleBlockIp(ip, isBlocked = 1) {
                var _token = "{{ csrf_token() }}";
                var message = isBlocked ?
                    '{{ __('Are you sure to break the block on this IP ?') }}' + ip +
                    '<i class="text-success bx bx-lock-open me-1"></i>' :
                    '{{ __('Are you sure that you want to block this IP ?') }}' + ip +
                    '<i class="text-danger bx bx-lock me-1"></i>';

                bootbox.confirm({
                    message: message,
                    buttons: {
                        confirm: {
                            label: '{{ __('apps::dashboard.buttons.yes') }}',
                            className: 'btn-success'
                        },
                        cancel: {
                            label: '{{ __('apps::dashboard.buttons.no') }}',
                            className: 'btn-danger'
                        }
                    },

                    callback: function(result) {
                        if (result) {

                            $.ajax({
                                method: 'GET',
                                url: "{{ route('dashboard.block-ips.block', ['ip' => '__ID__']) }}"
                                    .replace('__ID__', ip),
                                data: {
                                    _token: _token
                                },
                                success: function(msg) {
                                    toastr.success(msg[1]);
                                    Livewire.dispatch('refresh-page')

                                },
                                error: function(msg) {
                                    toastr.error(msg[1]);
                                    Livewire.dispatch('refresh-page')
                                }
                            });

                        }
                    }
                });
            }

            // Status setter
            function setMessageStatus(status) {
                var $container = $(this).closest('.main-container');

                $container.find('#messageStatusInput').val(status);

                // Submit the form
                $container.find('.submit-btn').click();
            }

            // Event delegation for dynamic elements
            $(document).on('click', '.publish-btn', function() {
                setMessageStatus.call(this, 'published');
            });

            $(document).on('click', '.private-btn', function() {
                setMessageStatus.call(this, 'private');
            });

            lightbox.option({
                'resizeDuration': 200,
                'wrapAround': true,
                'albumLabel': "صورة %1 من %2"
            });

            // Image handler
            $(document).ready(function() {
                // Image upload handling
                $(document).on('click', '#image-upload-btn', function() {
                    $(this).closest('.reply-input-div').find('#image-input').click();
                });

                $(document).on('change', '#image-input', function() {
                    const $container = $(this).closest('.reply-input-div');
                    const $previewContainer = $container.find('.selected-images-preview');
                    const $selectedImagesContainer = $container.find('.selected-images-container');

                    if (this.files.length > 0) {
                        $selectedImagesContainer.show();
                        $previewContainer.empty();

                        // إنشاء DataTransfer جديد لإدارة الملفات
                        const dataTransfer = new DataTransfer();

                        Array.from(this.files).forEach((file, index) => {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const $imgContainer = $(`
                                    <div class="preview-image-container" data-index="${index}">
                                        <img src="${e.target.result}" class="preview-image">
                                        <button type="button" class="remove-image-btn">×</button>
                                    </div>
                                `);

                                $imgContainer.find('.remove-image-btn').on('click', function() {
                                    // إزالة الملف من DataTransfer
                                    dataTransfer.items.remove(index);
                                    $imgContainer.remove();

                                    // تحديث ملفات الـ input
                                    $container.find('#image-input')[0].files = dataTransfer
                                        .files;

                                    if (dataTransfer.files.length === 0) {
                                        $selectedImagesContainer.hide();
                                    }
                                });

                                $previewContainer.append($imgContainer);
                                dataTransfer.items.add(file);
                            };
                            reader.readAsDataURL(file);
                        });

                        // تحديث ملفات الـ input بالملفات الجديدة
                        this.files = dataTransfer.files;
                    } else {
                        $selectedImagesContainer.hide();
                        $previewContainer.empty();
                    }
                });
            });
        </script>
    @endpush
</div>
