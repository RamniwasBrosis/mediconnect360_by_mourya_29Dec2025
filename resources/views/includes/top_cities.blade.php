<div class="section citieswrap">
    <div class="container">
        <!-- title start -->
        <div class="titleTop text-center">            
            <h3>{{__('Jobs by Cities')}}</h3>
        </div>
        <!-- title end -->
        <div class="srchint">
            <ul class="row citiessrchlist">
                @if(isset($topCityIds) && count($topCityIds)) 
                    @foreach($topCityIds as $city_id_num_jobs)
                        <?php
                        // Fetch city
                        $city = App\City::find($city_id_num_jobs->city_id);
                        // Fetch state for the city
                        $state = $city ? App\State::find($city->state_id) : null;
                        ?>
                        {{-- Only show if state exists and country_id = 101 (India) --}}
                        @if($city && $state && $state->country_id == 101)
                            <li class="col-lg-3 col-md-4">
                                <figure class="effect-ruby" style="height: 100%;">
                                    @if($city->upload_image)        
                                        {{ ImgUploader::print_image("city_images/$city->upload_image") }}                 
                                    @else
                                        <img src="https://mediconnect360.com/admin_assets/no-image.png" alt="{{ $city->city }}">
                                    @endif  
                                    <figcaption>
                                        <h2>{{ $city->city }}</h2>
                                        <p>(
                                            <?php
                                            $open_jobs = \App\Job::where('city_id', $city->id)
                                                                  ->where('is_active', 1)
                                                                  ->whereHas('state', function($q) {
                                                                      $q->where('country_id', 101);
                                                                  })
                                                                  ->count();
                                            ?>
                                            {{ $open_jobs }}) {{ __('Open Jobs') }}</p>

                                        <a href="{{ route('job.list', ['jobs-in' => $city->city]) }}">{{__('View Jobs')}}</a>
                                    </figcaption>			
                                </figure>
                            </li>
                        @endif
                    @endforeach 
                @endif
            </ul>
                    <!--Cities end-->
        </div>
    </div>
</div>