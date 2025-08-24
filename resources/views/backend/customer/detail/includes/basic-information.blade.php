<div class="content-header">
    <div class="container-fluid pb-2 border-bottom border-dark mb-2">
        <div class="row ">
            <div class="col-sm-6">
                <p class="m-0 text-dark h1title position-absolute bottom-0" >
                    ■ @lang('label.customer_basic_information')
                </p>
            </div>
            <div class="col-sm-6">
                <a href="{{route('admin.customer.edit', $id)}}" class="btn btn-info float-sm-right">@lang('label.edit')</a>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row ">
            <div class="col-sm-12">

                {{-- B5-1-1, B5-1-2, B5-1-3 Section --}}
                <div class=" d-flex align-items-center pt-3 pb-3 border-bottom">
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.name')
                            </div>
                            <div class="col-sm-6">
                                <input type="hidden" name="customer-flag" value="{{$id}}">
                                {{$customer_detail->name}} &nbsp

                                <button type="button" class="btn btn-sm btn-default" @click.prevent="flagHandle(customer)">
                                    <i :class="[`${flag}`]"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.license')
                            </div>
                            <div class="col-sm-6">
                                @if ($customer_detail->license == 1)
                                    有効
                                @else
                                    無効
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- B5-1-5, B5-1-6, B5-1-7 Section --}}
                <div class=" d-flex align-items-center pt-3 pb-3 border-bottom">
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.e-mail')
                            </div>
                            <div class="col-sm-6">
                                {{$customer_detail->email}}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.person_charge')
                            </div>
                            <div class="col-sm-6">
                                {{$customer_detail->company_user->name ?? 'ー'}}
                                {{!isset($customer_company->company_name) ? '' :'('.$customer_company->company_name.')' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- B5-1-8 Section --}}
                <div class=" d-flex align-items-center pt-3 pb-3 border-bottom">
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.phone')
                            </div>
                            <div class="col-sm-6">
                                {{$customer_detail->phone}}
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                            </div>
                            <div class="col-sm-6">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ADT-B5-1  OK--}}
                <div class=" d-flex align-items-center pt-3 pb-3 border-bottom">
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.property_type')
                            </div>
                            <div class="col-sm-6">
                                @foreach($property_types as $pt)
                                    <p>{{$pt->label}}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                            </div>
                            <div class="col-sm-6">
                            </div>
                        </div>
                    </div>
                </div>


                {{-- B5-1-9 Section --}}
                <div class=" d-flex align-items-center pt-3 pb-3 border-bottom">
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.desired_area')
                            </div>
                            <div class="col-sm-6">
                                @foreach ($customer_desired_area as $cda)
                                <p>{{$cda->city->prefecture->name}}{{$cda->city->name}}{{$cda->city_areas != null  ? $cda->city_areas->display_name :''}}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                            </div>
                            <div class="col-sm-6">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- B5-1-10, B5-1-11, B5-1-12, B5-1-13 Section --}}
                <div class=" d-flex align-items-center pt-3 pb-3 border-bottom">
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.min_consideration')
                            </div>
                            <div class="col-sm-6">
                                <display-price :min="customer.minimum_price" :max="customer.maximum_price"></display-price>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.min_land')
                            </div>
                            <div class="col-sm-6">
                                <display-price :min="customer.minimum_price_land_area" :max="customer.maximum_price_land_area"></display-price>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- B5-1-14, B5-1-15 Section --}}
                <div class=" d-flex align-items-center pt-3 pb-3 border-bottom">
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.min_desired_land')
                            </div>
                            <div class="col-sm-6">
                                <display-area :min="customer.minimum_land_area" :max="customer.maximum_land_area"></display-area>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                            </div>
                            <div class="col-sm-6">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- B5-1-16, B5-1-17 Section --}}
                <div class=" d-flex align-items-center pt-3 pb-3 border-bottom">
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.register_date_time')
                            </div>
                            <div class="col-sm-6">
                                @if($customer_detail->created_at<>"")
                                {{$customer_detail->ja->created_at}}
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.last_use_date')
                            </div>
                            <div class="col-sm-6">
                                @if($customer_last_use_date<>"")
                                {{$customer_last_use_date->ja->access_time}}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- B5-1-18, B5-1-19, B5-1-20, B5-1-21 Section --}}
                <div class=" d-flex align-items-center pt-3 pb-3 border-bottom">
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.fav_area_count')
                            </div>
                            <div class="col-sm-6">
                                {{$customer_favorite_properties_count}} 件 <a href="{{route('admin.customer.fav_history', $id)}} ">(@lang('label.show_fav_area'))</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.view_detail_viewed_properties')
                            </div>
                            <div class="col-sm-6">
                                {{$property_checked_count}}  件 <a href="{{route('admin.customer.use_history.index', $id)}}">(@lang('label.show_detail_properties_count'))</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class=" d-flex align-items-center pt-3 pb-3 border-bottom">
                    <div class="col-sm-6">
                        <div class="row ">
                            <div class="col-sm-6">
                                @lang('label.notice_mail')
                            </div>
                            <div class="col-sm-6">
                                {{$customer_detail->is_customer_news_enabled ? __('label.enable_mail') : __('label.disable_mail')}}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
