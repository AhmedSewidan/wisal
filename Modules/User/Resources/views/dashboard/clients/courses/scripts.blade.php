<script>
     var elems = Array.prototype.slice.call(document.querySelectorAll('.course_content_switch'));

elems.forEach(function(html) {
    var switchery = new Switchery(html,{ size: 'small' });
});
    function selectCourse(select){
        select = $(select).val();
        
        $.ajax({
            url: "{{route('dashboard.clients.get-course-content')}}",
            type: "get",
            data:  {
                course_id: select,
                student_id: '{{$student->id}}'
            },
            success:function(data){

                $('#course_content').text('').append(data.html);
                var elems = Array.prototype.slice.call(document.querySelectorAll('.course_content_switch'));

                elems.forEach(function(html) {
                    var switchery = new Switchery(html,{ size: 'small' });
                });
            }
        });
    }

    function toggleCourseContent(){

        $('#course_content').toggle();
    }
    
</script>
<script>
    function toggleContentByType(switcher,type){
        let id = '';
        switch(type){
            case 'videos':
                id = 'course_video';
                break;
            case 'quiz':
                id = 'course_quiz';
                break;
            case 'resources':
                id = 'course_resources';
                break;
        }
        
        if(switcher.checked) {
            $(`.${id}`).hide()
        }else{
            $(`.${id}`).show()
        }    
    }

    function refreshContentGolbalSwither(){
        let ids = {videos:'all_videos',quiz:'all_quiz',resources:'all_resoures'};

        $.each(ids, function (key, val) {
            let id = '';
            switch(key){
                case 'videos':
                    id = 'course_video';
                    break;
                case 'quiz':
                    id = 'course_quiz';
                    break;
                case 'resources':
                    id = 'course_resources';
                    break;
            }
            
            if($(`#${val}`).is(":checked")) {
                $(`.${id}`).hide()
            }  
        });
    }
    
    function allChapterCheck(switcher,id,idStart = 'chapter_content_'){
        $(`.${idStart}${id}`).toggle()
        refreshContentGolbalSwither();
    }
    
    function allChapterCheckWithoutUpdates(switcher,id,idStart = 'chapter_input_'){
        $(`.${idStart}${id}`).prop('checked', switcher.checked);
    }

</script>  