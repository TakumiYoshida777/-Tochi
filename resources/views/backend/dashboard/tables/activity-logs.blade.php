
<!-- Customer activity-log header - Start -->
<div class="row border-bottom py-2 mb-3">
    <div class="col-sm-12">
        <span class="m-0 text-dark h1title">
            ■ @lang('dashboard.most_recently_used_customers')
        </span>
        ( <a target="_blank" href="{{route('admin.customer.list')}}">@lang('label.view_user_list')</a>)
    </div>
</div>
<!-- Customer activity-log header - End -->

<!-- Customer activity-log table - Start -->
<tablelike-scroller>
    <div class="tablelike">

        <!-- Table header - Start -->
        <div class="tablelike-header border-top border-right d-none d-xl-block">
            <div class="row mx-0">
                <div class="px-0 border-left bg-light col-12 col-xl-150px"><div class="py-2 px-2">@lang('label.active_date_time')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-150px"><div class="py-2 px-2">@lang('label.name')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-80px"><div class="py-2 px-2">@lang('label.flag')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-180px"><div class="py-2 px-2">@lang('label.in_charge_company')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-180px"><div class="py-2 px-2">@lang('label.in_charge_staff')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl-200px"><div class="py-2 px-2">@lang('label.action_name')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl"><div class="py-2 px-2">@lang('label.favorite_property_number')</div></div>
                <div class="px-0 border-left bg-light col-12 col-xl"><div class="py-2 px-2">@lang('label.property_number_checked_recent_2_weeks')</div></div>
            </div>
        </div>
        <!-- Table header - End -->

        <div class="tablelike-content">
            <div class="tablelike-result">
                
                <div v-if="customerLogActivities.length == 0" class="text-center py-2 px-2 border">
                    <span>対象のレコードはありません。</span>
                </div>
                
                <template v-else>
                    <div v-for="customerLogActivity in customerLogActivities" :key="customerLogActivity.id" class="tablelike-item border-top border-right mt-3 mt-xl-0">
                        <div class="row mx-0">

                            <!-- Date column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-150px">
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.active_date_time')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">@{{ customerLogActivity.ja.access_time }}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Date column - End -->

                            <!-- Custoner name column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-150px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.name')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            <a :href="customerLogActivity.customer.url.view" target="_blank">@{{ customerLogActivity.customer.name }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Custoner name column - End -->

                            <!-- Flag button column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12  col-xl-80px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row h-100 mx-0 my-auto flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.flag')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="row-fluid h-100 justify-content-xl-center d-flex align-items-center">
                                            <div class="px-2 py-2">
                                            
                                                <!-- Flag toggle button - Start -->
                                                <button-toggle v-model="customerLogActivity.customer.flag" :api="customerLogActivity.customer.url.flag" 
                                                    @input="flagHandle( customerLogActivity )">
                                                </button-toggle>
                                                <!-- Flag toggle button - End -->

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Flag button column - End -->

                            <!-- Company column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12  col-xl-180px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.in_charge_company')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            @{{ customerLogActivity.customer.company_user ? customerLogActivity.customer.company_user.company.company_name : '' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Company column - End -->

                            <!-- In charge staff column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-180px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.in_charge_staff')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            @{{ customerLogActivity.customer.company_user ? customerLogActivity.customer.company_user.name : '' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- In charge staff  column - End -->

                            <!-- Action type column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-200px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.action_name')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">@{{ customerLogActivity.action_type.label }}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Action type column - End -->

                            <!-- Favorite property number column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.favorite_property_number')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">@{{ customerLogActivity.customer.favorite_properties.length }}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Favorite property number  column - End -->

                            <!-- Property number checked recent 2 weeks column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.property_number_checked_recent_2_weeks')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">@{{ customerLogActivity.customer.properties_checked.length }}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Property number checked recent 2 weeks column - End -->
                            
                        </div>
                        <div class="border-bottom d-xl-none"></div>
                    </div>
                </template>

                <div class="border-bottom d-none d-xl-block"></div>
            </div>
        </div>
    </div>
</tablelike-scroller>
<!-- Customer activity-log table - End -->