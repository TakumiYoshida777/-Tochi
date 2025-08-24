<!-- customer search history header - Start -->
<div class="row border-bottom py-2 mb-3 mt-4">
    <div class="col-sm-12">
        <span class="m-0 text-dark h1title">
            ■ @lang('dashboard.recent_customer_search_history')
        </span>
        ( <a href="{{route('manage.customer_all_search_history')}}">@lang('label.view_search_history')</a> )
    </div>
</div>
<!-- customer search history header - End -->

<!-- customer search history table - Start -->
<tablelike-scroller>
    <div class="tablelike">

        <!-- Table header - Start -->
        <div class="tablelike-header border-top border-right d-none d-xl-block">
            <div class="row mx-0">
                <div class="px-0 border-left bg-light col-12 col-xl-150px"><div class="py-2 px-2">@lang('label.datetime')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-150px"><div class="py-2 px-2">@lang('label.name')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-60px"><div class="py-2 px-2">@lang('label.flag')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-140px"><div class="py-2 px-2">@lang('label.in_charge_staff')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-100px"><div class="py-2 px-2">@lang('label.property_type')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl"><div class="py-2 px-2">@lang('label.location')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-160px"><div class="py-2 px-2">@lang('label.selling_price')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-250px"><div class="py-2 px-2">@lang('label.land_area') (@lang('label.tsubo'))</div></div>
            </div>
        </div>

        <div class="tablelike-content">
            <div class="tablelike-result">

                <div v-if="customerSearchHistories.length == 0" class="text-center py-2 px-2 border">
                    <span>対象のレコードはありません。</span>
                </div>

                <template v-else>
                    <div v-for="customerSearchHistory in customerSearchHistories" :key="customerSearchHistory.id" class="tablelike-item border-top border-right mt-3 mt-xl-0">
                        <div class="row mx-0">

                            <!-- active_date_time column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-lg-300px col-xl-150px">
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.datetime')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">@{{ customerSearchHistory.ja.created_at }}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- active_date_time column - End -->

                            <!-- Name column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-150px">
                                <div class="border-top d-lg-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.name')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            <a :href="customerSearchHistory.customer.url.manage_view">@{{ customerSearchHistory.customer.name }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Name column - End -->

                            <div class="col-12 d-xl-none"></div>

                            <!-- Flag column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-lg-300px col-xl-60px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row h-100 mx-0 my-auto flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.flag')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="row-fluid h-100 justify-content-xl-center d-flex align-items-center">
                                            <div class="px-2 py-2">

                                                <!-- Flag toggle button - Start -->
                                                <button-toggle v-model="customerSearchHistory.customer.flag" :api="customerSearchHistory.customer.url.manage_flag" 
                                                    @input="flagHandle( customerSearchHistory )">
                                                </button-toggle>
                                                <!-- Flag toggle button - End -->

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Flag column - End -->

                            <!-- In charge staff column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-140px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.in_charge_staff')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">@{{ customerSearchHistory.customer.company_user.name }}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- In charge staff  column - End -->

                            <div class="col-12 d-xl-none"></div>

                            <!-- Property Type column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-lg-300px col-xl-100px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.property_type')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-0">
                                            <ul class="pl-0" style="list-style-type: none; text-align:center">
                                                <li v-for="item in customerSearchHistory.property_types" :key="item.id">
                                                    <span v-if="item.property_type && item.is_enabled==1">
                                                        @{{ item.property_type.label }}
                                                    </span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--Property Type  column - End -->

                            <!-- address column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-lg">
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
                            <!-- address  column - End -->

                            <div class="col-12 d-xl-none"></div>

                            <!-- price column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-lg-300px col-xl-160px">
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
                            <!-- price  column - End -->

                            <!-- land_area column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-250px">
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
                            <!-- land_area  column - End -->

                        </div>
                        <div class="border-bottom d-xl-none"></div>
                    </div>
                </template>
                
                <div class="border-bottom d-none d-xl-block"></div>
            </div>
        </div>
    </div>
</tablelike-scroller>
<!-- customer search history table - End -->