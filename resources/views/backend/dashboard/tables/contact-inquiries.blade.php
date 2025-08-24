
<!-- Customer contact inquiry header - Start -->
<div class="row border-bottom py-2 mb-3 mt-4">
    <div class="col-sm-12">
        <span class="m-0 text-dark h1title">
            ■ @lang('dashboard.inquiries')
        </span>
        ( <a target="_blank" href="{{route('admin.customer_all_contact')}}">@lang('label.view_contact_us')</a> )
    </div>
</div>
<!-- Customer contact inquiry header - End -->

<!-- Customer contact inquiry table - Start -->
<tablelike-scroller>
    <div class="tablelike">

        <!-- Table header - Start -->
        <div class="tablelike-header border-top border-right d-none d-xl-block">
            <div class="row mx-0">
                <div class="px-0 border-left bg-light col-xl-90px"><div class="py-2 px-2">@lang('label.favorite')</div></div>
                <div class="px-0 border-left bg-light col-xl-120px"><div class="py-2 px-2">@lang('label.contact_us_id')</div></div>
                <div class="px-0 border-left bg-light col-xl-150px"><div class="py-2 px-2">@lang('label.datetime')</div></div>
                <div class="px-0 border-left bg-light col-xl-120px"><div class="py-2 px-2">@lang('label.dashboard_status')</div></div>
                <div class="px-0 border-left bg-light col-xl-150px"><div class="py-2 px-2">@lang('label.name')</div></div>
                <div class="px-0 border-left bg-light col-xl-80px"><div class="py-2 px-2">@lang('label.flag')</div></div>
                <div class="px-0 border-left bg-light col-xl"><div class="py-2 px-2">@lang('label.corporate_in_charge')</div></div>
                <div class="px-0 border-left bg-light col-xl"><div class="py-2 px-2">@lang('label.person_in_charge')</div></div>
                <div class="px-0 border-left bg-light col-xl-100px"><div class="py-2 px-2">@lang('label.detail')</div></div>
            </div>
        </div>
        <!-- Table header - End -->

        <div class="tablelike-content">
            <div class="tablelike-result">

                <div v-if="customersContactUs.length == 0" class="text-center py-2 px-2 border">
                    <span>対象のレコードはありません。</span>
                </div>

                <template v-else>
                    <div v-for="customerContactUs in customersContactUs" :key="customerContactUs.id" class="tablelike-item border-top border-right mt-3 mt-xl-0">
                        <div class="row mx-0">
                            
                            <!-- Flag button column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-90px">
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.favorite')</div>
                                    </div>
                                    <div class="text-center px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            
                                            <div class="row mx-n1 justify-content-xl-center">                                
                                                <div class="px-1 col-auto">

                                                    <!-- Star toggle button - Start -->
                                                    <button-toggle v-model="customerContactUs.flag" :api="customerContactUs.url.change_star" :icon="'star'" @input="starHandle(customerContactUs)"></button-toggle>
                                                    <!-- Star toggle button - End -->

                                                </div>
                                            </div>

                                        </div>             
                                    </div>
                                </div>
                            </div>
                            <!-- Flag button column - End -->
                            
                            <!-- Inquiry ID column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-120px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.contact_us_id')</div>
                                    </div>
                                    <div class="text-center px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">
                                            <div class="row mx-n1 justify-content-xl-center">                                
                                                <div class="px-1 col-auto">
                                                    @{{customerContactUs.id}} 
                                                </div>
                                            </div>
                                        </div>                      
                                    </div>
                                </div>
                            </div>
                            <!-- Inquiry ID column - End -->
                            
                            <!-- Date column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-150px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.datetime')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">@{{customerContactUs.ja.created_at}}</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Date column - End -->
                
                            <!-- Column break - Columns below this will start a new row - Start -->
                            <div class="col-12 d-xl-none"></div>
                            <!-- Column break - Columns below this will start a new row - End -->
                            
                            <!-- Is completed column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-120px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.dashboard_status')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                            <div v-if="customerContactUs.is_finish" class="py-2 px-2">@lang('label.acknowledged')</div>
                                            <div v-else class="py-2 px-2">@lang('label.not_compatible')</div>
                                    </div>
                                </div>
                            </div>
                            <!-- Is completed column - Start -->
                            
                            <!-- Customer name column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-150px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.name')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div v-if="customerContactUs.customer" class="py-2 px-2">@{{ customerContactUs.customer.name }}</div>
                                        <div v-else class="py-2 px-2"> なし </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Customer name column - End -->
                            
                            <!-- Customer flag column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-80px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.flag')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div class="row-fluid h-100 justify-content-xl-center d-flex align-items-center">
                                            <div v-if="customerContactUs.customer" class="py-2 px-2">
                                                <!-- Flag toggle button - Start -->
                                                <button-toggle v-model="customerContactUs.customer.flag" :api="customerContactUs.customer.url.flag" 
                                                    @input="flagHandle( customerContactUs )">
                                                </button-toggle>
                                                <!-- Flag toggle button - End -->
                                            </div>
                                            <div v-else class="py-2 px-2"> なし </div>     

                                        </div>             
                                    </div>
                                </div>
                            </div>
                            <!-- Customer flag column - Start -->
                
                            <!-- Column break - Columns below this will start a new row - Start -->
                            <div class="col-12 d-xl-none"></div>
                            <!-- Column break - Columns below this will start a new row - End -->
                            
                            <!-- Company column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12  col-xl">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.corporate_in_charge')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div v-if="customerContactUs.customer" class="py-2 px-2">
                                            @{{ customerContactUs.customer.company_user ? customerContactUs.customer.company_user.company.company_name : '' }} 
                                        </div>
                                        <div v-else class="py-2 px-2"> なし </div>     
                                    </div>
                                </div>
                            </div>
                            <!-- Company column - End -->
                            
                            <!-- Company user column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.person_in_charge')</div>
                                    </div>
                                    <div class="px-0 col col-xl-12 overflow-hidden">
                                        <div v-if="customerContactUs.customer" class="py-2 px-2">
                                            @{{ customerContactUs.customer.company_user ? customerContactUs.customer.company_user.name : '' }}
                                        </div>
                                        <div v-else class="py-2 px-2"> なし </div>     
                                    </div>
                                </div>
                            </div>
                            <!-- Company user column - End -->
                            
                            <!-- Option column - Start -->
                            <div class="px-0 d-flex flex-column border-left col-12 col-xl-100px">
                                <div class="border-top d-xl-none"></div>
                                <div class="row mx-0 flex-nowrap flex-grow-1">
                                    <div class="px-0 col-100px col-sm-150px border-right d-xl-none bg-light">
                                        <div class="py-2 px-2">@lang('label.detail')</div>
                                    </div>
                                    <div class="text-center px-0 col col-xl-12 overflow-hidden">
                                        <div class="py-2 px-2">                   
                                            <a class="btn btn-sm btn-info fs-12 text-white" :href="customerContactUs.url.detail" target="_blank">
                                                @lang('label.detail')
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Option column - End -->
                
                        </div>
                        <div class="border-bottom d-xl-none"></div>
                    </div>
                </template>  
                
                <div class="border-bottom d-none d-xl-block"></div>
            </div>
        </div>
    </div>
</tablelike-scroller>
<!-- Customer contact inquiry table - End -->