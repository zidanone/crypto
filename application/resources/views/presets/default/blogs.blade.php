@extends($activeTemplate . 'layouts.frontend')
@section('content')


<section class="news-section py-100">
    <div class="container">
        <div class="row justify-content-center gy-4">
            @foreach ($blogs as $item)

            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="blog-card">
                    <div class="thumb">
                        <img class="fit--img" src="{{getImage(getFilePath('blog_one').'/'."thumb_".$item->data_values->blog_image)}}" alt="...">
                        <img class="fit--img" src="{{getImage(getFilePath('blog_one').'/'."thumb_".$item->data_values->blog_image)}}" alt="...">
                    </div>
                    <div class="blog-content">
                        <a href="{{ route('blog.details', ['slug' => slug($item->data_values->title), 'id' => $item->id])}}">
                            <h5 class="title fs--24 fw--600">{{__(strLimit($item->data_values->title,50))}}</h5>
                        </a>
                        <div class="fs--16 mb-30">
                            @php
                                echo (strLimit($item->data_values->description,140))
                            @endphp
                        </div>
                        <ul class="date--wrap radius--4 d-flex  justify-content-between align-items-center">
                            <li class="d-flex justify-content-start align-items-center gap--12">
                                <i class="fa-solid fa-calendar"></i>
                                <p class="text--white mb-0 fs--14 fw--400">@lang('Post On') {{showDateTime($item->created_at,"dM, Y")}}</p>
                            </li>
                            <li class="d-flex justify-content-start align-items-center gap--12">
                                <i class="fa-solid fa-user"></i>
                                <p class="text--white fs--14 fw--400">{{$item->data_values->author}}</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>



    @if ($sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include($activeTemplate . 'sections.' . $sec)
        @endforeach
    @endif
@endsection
