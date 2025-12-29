<div class="section greybg">
    <div class="container">
        <div class="topsearchwrap">

        

        <div class="titleTop text-center">
        <h3>{{__('Browse Jobs By Categories')}}</h3>        
        </div>

                <div class="srchint">
                <ul class="categorylisting owl-carousel">
                    
                        @if(isset($topFunctionalAreaIds) && count($topFunctionalAreaIds))
                            @foreach($topFunctionalAreaIds as $fa_num_jobs)
                                @php
                                    $functionalArea = App\FunctionalArea::where(
                                        'functional_area_id',
                                        $fa_num_jobs->functional_area_id
                                    )->first();
                                @endphp
                                @if($functionalArea)
                                    <li class="item">
                                        <a class="catecard"
                                           href="{{ route('job.list', ['functional_area' => $functionalArea->slug]) }}"
                                           title="{{ $functionalArea->functional_area }}">
                                            <div class="iconcircle">
                                                @if ($functionalArea->image && file_exists(public_path('uploads/functional_area/' . $functionalArea->image)))
                                                    <img src="{{ asset('uploads/functional_area/' . $functionalArea->image) }}" alt="{{ $functionalArea->functional_area }}">
                                                @else
                                                    <img src="{{ asset('images/no-image.png') }}" alt="{{ $functionalArea->functional_area }}">
                                                @endif
                                            </div>
                                            <div class="catedata">
                                                <h3>{{ \Illuminate\Support\Str::limit($functionalArea->functional_area, 25, '...') }}</h3>
                                                <div class="badge">
                                                    <i class="fas fa-briefcase"></i>
                                                    ({{ $fa_num_jobs->num_jobs }}) {{ __('Jobs') }}
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        @endif

                    </ul>
                    <!--Categories end-->

                    <div class="categorylisting-controls">
                        <button class="custom-prev-categorylisting"><i class="fas fa-chevron-left"></i></button>
                        <button class="custom-next-categorylisting"><i class="fas fa-chevron-right"></i></button>
                    </div>


                </div>

                <div class="viewallbtn"><a href="{{url('/all-categories')}}">{{__('View All Categories')}}</a></div>

            
        </div>
       </div> 
        

        
        
    
</div>