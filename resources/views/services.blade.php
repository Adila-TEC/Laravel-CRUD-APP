<div>
    <h2>Services page<h2>
        <h1>Name: {{request()->name}}</h1>
    <h1>Email:{{request()->id}} </h1>

    @for($i=0;$i<10;$i++)
    <p>{{$i}}</p>

    @if($i==5)
    <h1>hii this is {{$i}}</h1>
    @endif

    @endfor

    @include('SubViews.Input',['myName'=>request()->name,])
</div>