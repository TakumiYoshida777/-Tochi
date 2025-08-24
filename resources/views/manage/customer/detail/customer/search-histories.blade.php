{{-- A5-3 Section --}}
<div class="content-header">
    <div class="container-fluid pb-2 mt-4 border-bottom border-dark mb-2">
        <div class="row ">
            <div class="col-sm-12">
            <p class="m-0 text-dark h1title">
                ■ @lang('label.recent_search_history')
                <a href="{{route('manage.customer.search_history', $id)}}">( @lang('label.view_all_list_of_search_history') ) </a> 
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
                        <div class="px-0 border-left bg-light col-xl-120px"><div class="py-2 px-2">@lang('label.property_type')</div></div>
                        <div class="px-0 border-left bg-light col-xl"><div class="py-2 px-2">@lang('label.location')</div></div>
                        <div class="px-0 border-left bg-light col-xl-250px"><div class="py-2 px-2">@lang('label.selling_price')</div></div>
                        <div class="px-0 border-left bg-light col-xl-280px"><div class="py-2 px-2">@lang('label.land_area') (@lang('label.tsubo'))</div></div>
                    </div>
                </div>
                <!-- Table header - End -->


                <div class="tablelike-content">
                    <div class="tablelike-result">

                        <div v-if="history.length == 0" class="text-center py-2 px-2 border">
                            <span>対象のレコードはありません。</span>
                        </div>

                        <template v-else>
                            <div v-for="hist in history" :key="hist.id" class="tablelike-item border-top border-right mt-3 mt-xl-0">
                                <div class="row mx-0">

                                    <!-- Date column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-150px">
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.datetime')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div class="py-2 px-2">@{{ hist.ja.created_at_search_setting }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Date column - End -->

                                    <!-- Property type - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-120px">
                                        <div class="border-top d-lg-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.property_type')</div>
                                            </div>
                                            <div class="px-0 col col-lg-12 overflow-hidden">
                                                <div class="py-2 px-2">
                                                    @{{ hist.property_type.label }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Property type - End -->

                                    <!-- Column break - Columns below this will start a new row - Start -->
                                    <div class="col-12 d-xl-none"></div>
                                    <!-- Column break - Columns below this will start a new row - End -->

                                    <!-- Location - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.location')</div>
                                            </div>
                                            <div class="px-0 col col-lg-12 overflow-hidden">
                                                <div class="py-2 px-2">@{{ hist.search_history.location }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Location - End -->

                                    <!-- Column break - Columns below this will start a new row - Start -->
                                    <div class="col-12 d-xl-none"></div>
                                    <!-- Column break - Columns below this will start a new row - End -->

                                    <!-- Price group - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-250px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.selling_price')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">

                                                <!-- minimum price & maximum Price & House minimum price & House maximum Price -->
                                                <div v-if="hist" class="py-2 px-2">
                                                    <history-price-group :history="hist.search_history"></history-price-group>
                                                </div>
                                                <div v-else class="py-2 px-2">
                                                    <span>なし</span>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Price group - End -->

                                    <!-- Column break - Columns below this will start a new row - Start -->
                                    <div class="col-12 d-xl-none"></div>
                                    <!-- Column break - Columns below this will start a new row - End -->

                                    <!-- Land area - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-280px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.land_area') (@lang('label.tsubo'))</div>
                                            </div>
                                            <div class="px-0 col col-lg-12 overflow-hidden">

                                                <!-- minimum_land_area & maximum_land_area |  house_surface_area_minimum & house_surface_area_maximum -->
                                                <div v-if="hist" class="py-2 px-2">
                                                    <history-land-group :history="hist.search_history"></history-land-group>
                                                </div>
                                                <div class="py-2 px-2" v-else>
                                                    <span>なし</span>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <!-- Land area - End -->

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