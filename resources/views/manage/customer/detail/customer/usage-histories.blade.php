{{-- A5-2 Section --}}
<div class="content-header">
    <div class="container-fluid pb-2 mt-4 border-bottom border-dark mb-2">
        <div class="row ">
            <div class="col-sm-12">
            <p class="m-0 text-dark h1title">
                ■ @lang('label.recent_usage_history')
                <a href="{{route('manage.customer.use_history.specific', $id)}}">(@lang('label.view_all_list_of_usage_history'))</a> <!--route('admin.customer.$id.use_history')-->
            </p>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <!-- Result filters - Start -->

        <tablelike-scroller>
            <div class="tablelike">

                <!-- Table header - Start -->
                <div class="tablelike-header border-top border-right d-none d-xl-block">
                    <div class="row mx-0">
                        <div class="px-0 border-left bg-light col-xl-150px"><div class="py-2 px-2">@lang('label.datetime')</div></div>
                        <div class="px-0 border-left bg-light col-xl-120px"><div class="py-2 px-2">@lang('label.action')</div></div>
                        <div class="px-0 border-left bg-light col-xl-120px"><div class="py-2 px-2">@lang('label.property_type')</div></div>
                        <div class="px-0 border-left bg-light col-xl-90px"><div class="py-2 px-2">@lang('label.property_id')</div></div>
                        <div class="px-0 border-left bg-light col-xl"><div class="py-2 px-2">@lang('label.location')</div></div>
                        <div class="px-0 border-left bg-light col-xl-150px"><div class="py-2 px-2">@lang('label.selling_price')</div></div>
                        <div class="px-0 border-left bg-light col-xl-250px"><div class="py-2 px-2">@lang('label.land_area') (@lang('label.tsubo'))</div></div>
                        <!--<div class="px-0 border-left bg-light col-xl-100px"><div class="py-2 px-2">@lang('label.building_condition')</div></div>-->
                        <div class="px-0 border-left bg-light col-xl-90px"><div class="py-2 px-2">@lang('label.favorite')</div></div>
                    </div>
                </div>
                <!-- Table header - End -->


                <div class="tablelike-content">
                    <div class="tablelike-result">

                        <div v-if="cust_log.length == 0" class="text-center py-2 px-2 border">
                            <span>対象のレコードはありません。</span>
                        </div>

                        <template v-else>
                            <div v-for="log in cust_log" :key="log.id" class="tablelike-item border-top border-right mt-3 mt-xl-0">
                                <div class="row mx-0">

                                    <!-- Date column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-150px">
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.datetime')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div class="py-2 px-2">@{{ log.ja.access_time }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Date column - End -->

                                    <!-- Action type column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg-260px col-xl-150px">
                                        <div class="border-top d-lg-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.action')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div class="py-2 px-2" >@{{ log.action_type.label }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Action type column - End -->

                                    <!-- Column break - Columns below this will start a new row - Start -->
                                    <div class="col-12 d-xl-none"></div>
                                    <!-- Column break - Columns below this will start a new row - End -->

                                    <!-- Property type column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-100px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.property_type')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div class="py-2 px-2" v-if="log.property && log.property.property_type">
                                                    @{{ log.property.property_type.label }}
                                                </div>
                                                <div class="py-2 px-2" v-else>
                                                    -
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Property type column - End -->

                                    <!-- Property ID column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg-260px col-xl-90px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.property_id')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div v-if="log.property" class="py-2 px-2">
                                                    <a :href="log.property.url.manage_view">@{{ log.property.id }}</a>
                                                </div>
                                                <div v-else class="py-2 px-2">なし</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Property ID column - End -->

                                    <!-- Column break - Columns below this will start a new row - Start -->
                                    <div class="col-12 d-xl-none"></div>
                                    <!-- Column break - Columns below this will start a new row - End -->

                                    <!-- Property location column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.location')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div v-if="log.property" class="py-2 px-2">
                                                    <div class="py-2 px-2">@{{ log.property.location }}</div>
                                                </div>
                                                <div v-else class="py-2 px-2">なし</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Property location column - End -->

                                    <!-- Price column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg-250px col-xl-120px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.selling_price')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div v-if="log.property" class="py-2 px-2">
                                                    <display-price :min="log.property.minimum_price" :max="log.property.maximum_price"></display-price>
                                                </div>
                                                <div class="py-2 px-2" v-else>
                                                    <span>なし</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Price column - End -->

                                    <!-- Property land area column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg-260px col-xl-250px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.land_area') (@lang('label.tsubo'))</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div v-if="log.property" class="py-2 px-2">
                                                    <history-land-group :history="log.property"></history-land-group>
                                                </div>
                                                <div class="py-2 px-2" v-else>
                                                    <span>なし</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Property land area column - End -->

                                    <!-- Column break - Columns below this will start a new row - Start -->
                                    <div class="col-12 d-xl-none"></div>
                                    <!-- Column break - Columns below this will start a new row - End -->

                                    <!-- Building condition column - Start -->
                                    {{-- <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-100px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.building_condition')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div v-if="log.property" class="py-2 px-2">
                                                    <span>@{{ log.property.building_conditions_desc }}</span>
                                                </div>
                                                <div v-else class="py-2 px-2">-</div>
                                            </div>
                                        </div>
                                    </div> --}}
                                    <!-- Building condition column - End -->

                                    <!-- Favorite column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg-260px col-xl-90px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.favorite')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div class="py-2 px-2 justify-content-center d-flex align-items-center">
                                                    <div v-if="log.customer_favorite_property.length" class="py-2 px-2">
                                                        <i class="far fa-circle"></i>
                                                    </div>
                                                    <div v-else class="py-2 px-2">
                                                        <i class="far fa-times"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Favorite column - End -->

                                </div>

                                <div class="border-bottom d-xl-none"></div>
                            </div>
                        </template>
            
                        <div class="border-bottom d-none d-xl-block"></div>

                    </div>
                </div>
                <!-- Table content - End -->
                

            </div>
        </tablelike-scroller>

    </div>   
</section>
{{-- A5-2 Section --}}