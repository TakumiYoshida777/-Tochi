{{-- B5-4 Section --}}
<div class="content-header">
    <div class="container-fluid pb-2 mt-4 border-bottom border-dark mb-2">
        <div class="row ">
            <div class="col-sm-12">
            <p class="m-0 text-dark h1title">
                ■ @lang('label.inquiries')
                <a href="{{route('admin.customer.contact_history', $id)}}">( @lang('label.view_all_list_of_contact_us') ) </a>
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
                        <div class="px-0 border-left bg-light col-xl-100px"><div class="py-2 px-2">@lang('label.favorite')</div></div>
                        <div class="px-0 border-left bg-light col-xl-120px"><div class="py-2 px-2">@lang('label.contact_id')</div></div>
                        <div class="px-0 border-left bg-light col-xl-150px"><div class="py-2 px-2">@lang('label.datetime')</div></div>
                        <div class="px-0 border-left bg-light col-xl-120px"><div class="py-2 px-2">@lang('label.dashboard_status')</div></div>
                        <div class="px-0 border-left bg-light col-xl-120px"><div class="py-2 px-2">@lang('label.property_id')</div></div>
                        <div class="px-0 border-left bg-light col-xl"><div class="py-2 px-2">@lang('label.contents')</div></div>
                        <div class="px-0 border-left bg-light col-xl-120px"><div class="py-2 px-2">@lang('label.detail')</div></div>
                    </div>
                </div>
                <!-- Table header - End -->

                <!-- Table content - Start -->
                <div class="tablelike-content">
                    <div class="tablelike-result">

                        <div v-if="contact.length == 0" class="text-center py-2 px-2 border">
                            <span>対象のレコードはありません。</span>
                        </div>

                        <template v-else>
                            <div v-for="(cont, index) in contact" :key="cont.id" class="tablelike-item border-top border-right mt-3 mt-xl-0">
                                <div class="row mx-0">

                                    <!-- Start button column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg-200px col-xl-100px">
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.favorite')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden text-lg-center text-xl-center">
                                            <div class="py-2 px-2">
                                                    <button type="button" class="btn btn-sm btn-default fs-13" @click.prevent="starHandle(cont)">
                                                        <div v-if="cont.flag==1">
                                                            <i class="fas fa-star"></i>
                                                        </div>
                                                        <div v-else>
                                                            <i class="far fa-star"></i>
                                                        </div>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Start button column - End -->

                                    <!-- Inquiry ID column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg-200px col-xl-120px">
                                        <div class="border-top d-lg-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.contact_id')</div>
                                            </div>
                                            <div v-if="cont && cont.url " class="px-0 col col-xl-12 overflow-hidden">
                                                <div class="py-2 px-2"><a :href="cont.url.detail" target="_blank" rel="noopener noreferrer">@{{ cont.id }}</a></div>
                                            </div>
                                            <div v-else>
                                                cont もしくはcont.urlが無効の状態です
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Inquiry ID column - End -->

                                    <!-- Date column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-150px">
                                        <div class="border-top d-lg-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.datetime')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div class="py-2 px-2">@{{ cont.ja.created_at }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Date column - End -->

                                    <!-- Column break - Columns below this will start a new row - Start -->
                                    <div class="col-12 d-xl-none"></div>
                                    <!-- Column break - Columns below this will start a new row - End -->

                                    <!-- Status column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg-200px col-xl-120px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.dashboard_status')</div>
                                            </div>
                                            <div class="px-0 col col-lg-12 overflow-hidden">
                                                <div v-if="cont.is_finish==1" class="py-2 px-2">
                                                    <span>対応済み</span>
                                                </div>
                                                <div v-else class="py-2 px-2">未対応</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Status column - End -->

                                    <!-- Property column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg-200px col-xl-120px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.property_id')</div>
                                            </div>
                                            <div class="px-0 col col-lg-12 overflow-hidden">
                                                <div v-if="cont.property" class="py-2 px-2">
                                                    <a :href="cont.property.url.view"  target="_blank" rel="noopener noreferrer">@{{ cont.properties_id }}</a>
                                                </div>
                                                <div v-else class="py-2 px-2">なし</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Property column - End -->

                                    <!-- Content column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-lg ellipsis">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.contents')</div>
                                            </div>
                                            <div class="px-0 col col-xl-12 overflow-hidden">
                                                <div class="py-2 px-2">
                                                    <div class="row mx-n1">
                                                        <div class="px-1 col ellipsis d-flex align-items-center">
                                                            <div class="ellipsis">@{{ cont.text }}</div>
                                                        </div>
                                                        <div class="px-1 col-auto" v-for="modal in [ 'modal-inquiry-' + ( index +1 )]">

                                                            <button type="button" class="btn btn-sm btn-default fs-12 px-2 " data-toggle="modal" :data-target="'#' + modal">
                                                                <span>@lang('label.display')</span>
                                                            </button>

                                                            <!-- Content modal - Start -->
                                                            <div class="modal fade" :id="modal" tabindex="-1" :aria-labelledby="modal" aria-hidden="true">
                                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="exampleModalLabel">@lang('label.contents')</h5>
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <p class="text-wrap" v-html="cont.text"></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- Content modal - End -->

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Content column - End -->

                                    <!-- Column break - Columns below this will start a new row - Start -->
                                    <div class="col-12 d-xl-none"></div>
                                    <!-- Column break - Columns below this will start a new row - End -->

                                    <!-- Detail column - Start -->
                                    <div class="px-0 d-flex flex-column border-left col-12 col-xl-120px">
                                        <div class="border-top d-xl-none"></div>
                                        <div class="row mx-0 flex-nowrap flex-grow-1">
                                            <div class="px-0 col-100px border-right d-xl-none bg-light">
                                                <div class="py-2 px-2">@lang('label.detail')</div>
                                            </div>
                                            <div class="px-0 col col-120px overflow-hidden text-center">
                                                <div class="py-2">
                                                    <div v-if="cont&&cont.url" class="col-12 mt-2 mt-sm-0">
                                                        <a class="btn btn-info btn-sm btn-block" :href="cont.url.detail"  target="_blank" rel="noopener noreferrer">@lang('label.detail')</a>
                                                    </div>
                                                    <div v-else>
                                                        cont: cont もしくはcont.urlが無効の状態です
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Detail column - End -->

                                </div>

                                <div class="border-bottom d-xl-none"></div>
                            </div>
                        </template>

                        <div class="border-bottom d-none d-xl-block"></div>

                    </div>
                </div>
                <!-- Table content - End -->
                </br>
                <span class="float-sm-right"><a href="{{route('admin.customer.contact_history', $id)}}">@lang('label.show_list_contact')</a></span>

            </div>
        </tablelike-scroller>

    </div>
</section>