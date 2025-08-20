@foreach ($categories as $category)
<li> <a href="{{ route('shop', ['category' => $category->slug ]) }}"> {{$category->title}} </a></li>
@endforeach
