
<!-- Customer search history header - Start -->
<div class="row border-bottom py-2 mb-3 mt-4">
    <div class="col-sm-12">
        <span class="m-0 text-dark h1title">
            ■ @lang('dashboard.recent_customer_search_history')
        </span>
        ( <a target="_blank" href="{{route('admin.customer_all_search_history')}}">@lang('label.view_search_history')</a> )
    </div>
</div>
<!-- Customer search history header - End -->

<!-- Customer search history table - Start -->
<tablelike-scroller>
    <div class="tablelike">

        <!-- Table header - Start -->
        <div class="tablelike-header border-top border-right d-none d-xl-block">
            <div class="row mx-0">
                <div class="px-0 border-left bg-light col-12 col-xl-150px"><div class="py-2 px-2">@lang('label.datetime')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-120px"><div class="py-2 px-2">@lang('label.name')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-80px"><div class="py-2 px-2">@lang('label.flag')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-120px"><div class="py-2 px-2">@lang('label.in_charge_company')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-140px"><div class="py-2 px-2">@lang('label.in_charge_staff')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-100px"><div class="py-2 px-2">@lang('label.property_type')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl"><div class="py-2 px-2">@lang('label.location')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-150px"><div class="py-2 px-2">@lang('label.selling_price')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-250px"><div class="py-2 px-2">@lang('label.land_area') (@lang('label.tsubo'))</div></div>
            </div>
        </div>
        <!-- Table header - End -->

        <div class="tablelike-content">
            <div class="tablelike-result">

                <div v-if="customerSearchHistories.length == 0" class="text-center py-2 px-2 border">
                    <span>対象のレコードはありません。</span>
                </div>

                <template v-else>
                    <div v-for="customerSearchHistory in customerSearchHistories" :key="customerSearchHistory.id" class="tablelike-item border-top border-right mt-3 mt-xl-0">
                        <div class="row mx-0">

                            <!-- Date column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-150px">
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.datetime')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">@{{ customerSearchHistory.ja.created_at }}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Date column - End -->

                            <!-- Customer name column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-120px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.name')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            <a :href="customerSearchHistory.customer.url.view" target="_blank">@{{ customerSearchHistory.customer.name }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Customer name column - End -->

                            <!-- Flag button column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-80px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row h-100 mx-0 my-auto flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.flag')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="row-fluid h-100 justify-content-xl-center d-flex align-items-center">
                                            <div class="px-2 py-2">

                                                <!-- Flag toggle button - Start -->
                                                <button-toggle v-model="customerSearchHistory.customer.flag" :api="customerSearchHistory.customer.url.flag" 
                                                    @input="flagHandle( customerSearchHistory )">
                                                </button-toggle>
                                                <!-- Flag toggle button - End -->
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Flag button column - End -->

                            <!-- Company column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-120px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.in_charge_company')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            @{{ customerSearchHistory.customer.company_user ? customerSearchHistory.customer.company_user.company.company_name : '' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Company column - End -->

                            <!-- In charge staff column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-140px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.in_charge_staff')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            @{{ customerSearchHistory.customer.company_user ? customerSearchHistory.customer.company_user.name : '' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- In charge staff  column - End -->

                            <!-- Property Type column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-100px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.property_type')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            <ul class="pl-0">
                                                <li v-for="item in customerSearchHistory.property_types" :key="item.id">
                                                    <span v-if="item.property_type">
                                                        @{{ item.property_type.label }}
                                                    </span>
                                                </li>
                                            </ul>                                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Property Type column - End -->

                            <!-- Search location column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.address')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">@{{ customerSearchHistory.location }}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Search location column - End -->

                            <!-- Price column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-150px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.selling_price')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            <!-- minimum price & maximum Price & House minimum price & House maximum Price -->
                                            <history-price-group :history="customerSearchHistory"></history-price-group>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Price  column - End -->

                            <!-- Land area column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-250px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.land_area') (@lang('label.tsubo'))</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            <!-- minimum_land_area & maximum_land_area |  house_surface_area_minimum & house_surface_area_maximum -->
                                            <history-land-group :history="customerSearchHistory"></history-land-group>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Land area column - End -->

                        </div>
                        <div class="border-bottom d-xl-none"></div>
                    </div>
                </template>
                
                <div class="border-bottom d-none d-xl-block"></div>
            </div>
        </div>
    </div>
</tablelike-scroller>
<!-- Customer search history table - End -->