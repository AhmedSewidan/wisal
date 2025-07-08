<div class="col-12 col-md-12">

    <h6 class="card-title">{{__('Course Content')}} <span
        class="text-primary"> ( {{ $course['title']}})</span> </h6>
    <div class="card">
        <div class="card-body">
            
            <div class="row">
                <div class="col-12 col-md-4">
                    {!! field('settings_js_switch')->checkBox('all_videos',__('All Videos'),null,[
                        'class' => 'course_content_switch',
                        'onchange' => 'toggleContentByType(this,"videos")',
                        
                        isset($clientCourse) && $clientCourse->all_videos ? 'checked' : '' => '',
                        ]) !!}
                </div>
                <div class="col-12 col-md-4">
                    {!! field('settings_js_switch')->checkBox('all_quiz',__('All Quiz'),null,[
                        'class' => 'course_content_switch',
                        'onchange' => 'toggleContentByType(this,"quiz")',
                        
                        isset($clientCourse) && $clientCourse->all_quiz ? 'checked' : '' => '',
                        ]) !!}
                </div>
                <div class="col-12 col-md-4">
                    {!! field('settings_js_switch')->checkBox('all_resoures',__('All Resources'),null,[
                        'class' => 'course_content_switch',
                        'onchange' => 'toggleContentByType(this,"resources")',
                        
                        isset($clientCourse) && $clientCourse->all_resoures ? 'checked' : '' => '',
                        ]) !!}
                </div>
            </div>
            <br>
            <br>
            <ul class="nav nav-tabs nav-tabs-line" id="lineTab" role="tablist">
                @foreach ($course['chapters'] as $chapter)
                    <li class="nav-item ">
                        <a
                                class="nav-link  {{$loop->first ? 'active' : ''}}"
                                id="chapters{{$chapter->id}}-line-tab"
                                data-toggle="tab"
                                href="#chapters{{$chapter->id}}" role="tab"
                                aria-controls="chapters{{$chapter->id}}"
                                aria-selected="false">
                                {{$chapter->title}}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="tab-content mt-3" id="lineTabContent">
                @foreach ($course['chapters'] as $chapter)
                    <div 
                        class="tab-pane fade show {{$loop->first ? 'active' : ''}}" 
                        id="chapters{{$chapter->id}}" 
                        role="tabpanel" 
                        aria-labelledby="chapters{{$chapter->id}}-line-tab"
                        key="chapters{{$chapter->id}}"
                        >

                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="home-tab" data-toggle="tab" href="#course_content{{$chapter->id}}" role="tab" aria-controls="course_content{{$chapter->id}}"
                                aria-selected="true">
                                @lang("Course Content")
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link course_resources"  style="display: {{isset($clientCourse) && $clientCourse->all_resoures ? 'none' : 'block'}}" id="profile-tab" data-toggle="tab" href="#course_resources{{$chapter->id}}" role="tab" aria-controls="course_resources{{$chapter->id}}"
                                aria-selected="false">
                                @lang("Course Resources")
                                </a>
                            </li>
                        </ul>
                        
                        <div class="tab-content border border-top-0 p-3" id="myTabContent">

                            <div class="tab-pane fade show active" id="course_content{{$chapter->id}}" role="tabpanel" aria-labelledby="course_content{{$chapter->id}}-tab">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <input type="checkbox"
                                            onchange="allChapterCheck(this,'{{$chapter->id}}')" 
                                            style="margin: 4px 13px;" 
                                            class="children child" 
                                            id="all_chapter_{{$chapter->id}}"
                                            name="all_chapter[]"
                                            value="{{$chapter->id}}"
                                            {{isset($clientCourse) && in_array($chapter->id,(array)$clientCourse->full_chapters) ? 'checked' : ''}}
                                            >
                                        <label for="all_chapter_{{$chapter->id}}">
                                            @lang("All Chapter Content with Updates")
                                        </label>
                                    </li>
                                    <li class="list-group-item chapter_content_{{$chapter->id}}"  style="display: {{isset($clientCourse) && in_array($chapter->id,(array)$clientCourse->full_chapters) ? 'none' : 'block'}}">
                                        <input type="checkbox"
                                            onchange="allChapterCheckWithoutUpdates(this,'{{$chapter->id}}')" 
                                            style="margin: 4px 13px;" 
                                            class="children child" 
                                            id="all_chapter_without_updates_{{$chapter->id}}">
                                        <label for="all_chapter_without_updates_{{$chapter->id}}">
                                            @lang("All Chapter Content")
                                        </label>
                                    </li>
                                    @foreach ($chapter->lessons as $lesson)
                                    @php
                                        $display = 
                                        isset($clientCourse) && (in_array($chapter->id,(array)$clientCourse->full_chapters) || 
                                        (($lesson->type == 'quiz' && $clientCourse->all_quiz) || ($lesson->type == 'video' && $clientCourse->all_videos))) ? 'none' : 'block';
                                    @endphp
                                        <li class="list-group-item chapter_content_{{$chapter->id}} course_{{$lesson->type}}" style="display: {{$display}}">
                                            <input type="checkbox" style="margin: 4px 13px;" class="children child chapter_input_{{$chapter->id}}" id="lesson{{$lesson->id}}"
                                            name="lessons[{{$chapter->id}}][]"
                                            value="{{$lesson->id}}"
                                            {{isset($clientCourse) && in_array($lesson->id,(array)$clientCourse->lessons) ? 'checked' : ''}}>
                                            <label for="lesson{{$lesson->id}}">
                                                {{$lesson->title}}
                                                <span class="badge badge-warning"> {{$lesson->type}} </span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="tab-pane fade course_resources" style="display: {{isset($clientCourse) && $clientCourse->all_resoures ? 'none' : 'block'}}" id="course_resources{{$chapter->id}}" role="tabpanel" aria-labelledby="course_resources{{$chapter->id}}-tab">
                                
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <input type="checkbox" style="margin: 4px 13px;" onchange="allChapterCheck(this,'{{$chapter->id}}','resource_content_')" class="children child" id="all_resurces_{{$chapter->id}}"
                                        name="all_chapter_resurces[]"
                                        value="{{$chapter->id}}"
                                        {{isset($clientCourse) && in_array($chapter->id,(array)$clientCourse->full_resources) ? 'checked' : ''}}>
                                        <label for="all_resurces_{{$chapter->id}}">
                                            @lang("All Chapter Resources with Updates")
                                        </label>
                                    </li>
                                    <li class="list-group-item resource_content_{{$chapter->id}}" style="display: {{isset($clientCourse) && in_array($chapter->id,(array)$clientCourse->full_resources) ? 'none' : 'block'}}">
                                        <input type="checkbox"
                                            onchange="allChapterCheckWithoutUpdates(this,'{{$chapter->id}}','resource_input_')" 
                                            style="margin: 4px 13px;" 
                                            class="children child " 
                                            id="all_resource_without_updates_{{$chapter->id}}">
                                        <label for="all_resource_without_updates_{{$chapter->id}}">
                                            @lang("All Chapter Resources")
                                        </label>
                                    </li>
                                    @foreach ($chapter->dashboard_resources as $resource)

                                        @php
                                            $display = 
                                            isset($clientCourse) && (in_array($chapter->id,(array)$clientCourse->full_resources)) ? 'none' : 'block';
                                        @endphp
                                        <li class="list-group-item resource_content_{{$chapter->id}}" style="display: {{$display}}">
                                            <input type="checkbox" style="margin: 4px 13px;" class="children child resource_input_{{$chapter->id}}" id="resource{{$resource['id']}}"
                                            name="resource[{{$chapter->id}}][]"
                                            value="{{$resource['id']}}"
                                            {{isset($clientCourse) && in_array($resource['id'],(array)$clientCourse->resources) ? 'checked' : ''}}>
                                            <label for="resource{{$resource['id']}}">
                                                {{$resource['title']}}
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>