
    <div class="card-body">
      <img src="/front/img/student.png" style="max-width: 84px;margin-bottom: 15px;"/>
      <br>
      <span class="text-primary">#{{$student->id}} </span>
      <h5>{{$student->name}}</h5>
      <p class="card-text"><small class="text-muted">{{$student->email}}</small></p>
      <p class="card-text"><small class="text-muted">{{$student->phone_code.$student->phone}}</small></p>
