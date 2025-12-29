@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>{{__('My Package')}}</h3>
                </div>
                <div class="card-body">
                    @if(null !== $package)
                        <div class="row">
                            <div class="col-md-6">
                                <h4>{{__('Current Package')}}</h4>
                                <p><strong>{{__('Package')}}:</strong> {{$package->package_title}}</p>
                                <p><strong>{{__('Duration')}}:</strong> {{$package->package_num_days}} {{__('Days')}}</p>
                                <p><strong>{{__('Price')}}:</strong> ${{$package->package_price}}</p>
                                <p><strong>{{__('Start Date')}}:</strong> {{$user->package_start_date->format('d M, Y')}}</p>
                                <p><strong>{{__('End Date')}}:</strong> {{$user->package_end_date->format('d M, Y')}}</p>
                                <p><strong>{{__('Jobs Quota')}}:</strong> {{$user->availed_jobs_quota}} / {{$user->jobs_quota}}</p>
                            </div>
                        </div>

                        @if($packages->count() > 0)
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h4>{{__('Upgrade Package')}}</h4>
                                    <div class="row">
                                        @foreach($packages as $upgradePackage)
                                            <div class="col-md-4">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{$upgradePackage->package_title}}</h5>
                                                        <p class="card-text">
                                                            <strong>{{__('Duration')}}:</strong> {{$upgradePackage->package_num_days}} {{__('Days')}}<br>
                                                            <strong>{{__('Price')}}:</strong> ${{$upgradePackage->package_price}}<br>
                                                            <strong>{{__('Jobs Quota')}}:</strong> {{$upgradePackage->package_num_listings}}
                                                        </p>
                                                        <a href="{{ route('order.upgrade.package', $upgradePackage->id) }}" class="btn btn-primary">{{__('Upgrade Now')}}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="row">
                            <div class="col-md-12">
                                <h4>{{__('Available Packages')}}</h4>
                                <div class="row">
                                    @foreach($packages as $package)
                                        <div class="col-md-4">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{$package->package_title}}</h5>
                                                    <p class="card-text">
                                                        <strong>{{__('Duration')}}:</strong> {{$package->package_num_days}} {{__('Days')}}<br>
                                                        <strong>{{__('Price')}}:</strong> ${{$package->package_price}}<br>
                                                        <strong>{{__('Jobs Quota')}}:</strong> {{$package->package_num_listings}}
                                                    </p>
                                                    <a href="{{ route('order.package', $package->id) }}" class="btn btn-primary">{{__('Buy Now')}}</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 