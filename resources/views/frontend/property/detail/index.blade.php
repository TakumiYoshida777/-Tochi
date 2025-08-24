@extends('frontend._base.vueform')
@section('title', $title)
@section('description', '')
@section('form-content')
@php
$isGuest = !Auth::guard('user')->user();
$currenCustomer = Auth::guard('user')->check() ? Auth::guard('user')->user() : null;
@endphp
<div class="section-property-detail" v-if="properties">
    <div class="content-slider">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <template v-if="properties.property_photos.length > 0">
                    <div class="swiper-slide" v-for="(data, index) in properties.property_photos">
                        <ratiobox v-if="data && data.file">
                            <img :src="data.file.url.image" v-bind:alt="data.file.name" class="w-100 img-slider">
                        </ratiobox>
                    </div>
                </template>
                <!--
                    <template v-else>
                        <div class="swiper-slide">
                            <ratiobox>
                                <image-placeholder alt="Empty Image"></image-placeholder>
                            </ratiobox>
                        </div>
                    </template>
                    -->
            </div>
            <!-- swiper navigation -->
            <div class="swiper-button-next">
                <i class="fa fa-chevron-right"></i>
            </div>
            <div class="swiper-button-prev">
                <i class="fa fa-chevron-left"></i>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-10 mx-auto">
                <div class="content">
                    <div class="content-label">
                        <div class="row">
                            <div class="col">
                                <div class="list-badge h-auto row mx-n1">
                                    <div v-if="hasIsReserveLabel" class="px-1 col-auto">
                                        <property-label type="is_reserve" :property="properties" padding="3"></property-label>
                                    </div>
                                    <div v-if="hasNewLabel" class="px-1 col-auto">
                                        <property-label type="new" :property="properties" padding="3"></property-label>
                                    </div>
                                    <div v-if="hasUpdatedLabel" class="px-1 col-auto">
                                        <property-label type="updated" :property="properties" padding="3"></property-label>
                                    </div>
                                    <div v-if="hasNoConditionLabel" class="px-1 col-auto">
                                        <property-label type="noCondition" :property="properties" padding="3"></property-label>
                                    </div>
                                    <div v-if="hasReinsLabel" class="px-1 col-auto">
                                        <property-label type="isReins" :property="properties" padding="3"></property-label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                @if (Auth::guard('user')->user())
                                <!-- Favorite button - Start -->
                                <button-favorite v-model="properties.favorited" :property="properties"></button-favorite>
                                <!-- Favorite button - End -->
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="content-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="content-description">
                                    <div class="row">
                                        <div class="col">
                                            <h2 class="title">@{{properties.location}}</h2>
                                        </div>
                                        <div class="col-auto">
                                            <div v-if="hasJustLandLabel" class="px-1 col-auto">
                                                <property-label type="justLand" :property="properties" padding="3"></property-label>
                                            </div>
                                            <div v-if="hasNewHouseLabel" class="px-1 col-auto">
                                                <property-label type="newHouse" :property="properties" padding="3"></property-label>
                                            </div>
                                            <div v-if="hasSecondHouseLabel" class="px-1 col-auto">
                                                <property-label type="secondHouse" :property="properties" padding="3"></property-label>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="price" v-if="properties.minimum_price == null || properties.minimum_price == 0 && properties.maximum_price == null || properties.maximum_price == 0">
                                        -
                                    </p>
                                    <p class="price" v-else-if="properties.minimum_price && properties.maximum_price">
                                        @{{ properties.minimum_price | toManDisplay }} ~ @{{ properties.maximum_price | toManDisplay  }} <display-land-area :property="properties" v-if="propertyTypeLandArea"></display-land-area>
                                    </p>
                                    <p class="price" v-else-if="properties.minimum_price && properties.maximum_price == null || properties.maximum_price == 0">
                                        @{{ properties.minimum_price | toManDisplay }} <display-land-area :property="properties" v-if="propertyTypeLandArea"></display-land-area>
                                    </p>
                                    <p class="price" v-else-if="properties.minimum_price == null || properties.minimum_price == 0 && properties.maximum_price">
                                        @{{ properties.maximum_price | toManDisplay }} <display-land-area :property="properties" v-if="propertyTypeLandArea"></display-land-area>
                                    </p>
                                    <p class="price" v-else>-</p>
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <div class="content-specs">
                                                <div class="list-specs">
                                                    <span class="title-specs">土地</span>
                                                    <span class="text-specs w-auto" v-if="properties.minimum_land_area && properties.maximum_land_area">
                                                        @{{ properties.minimum_land_area | numeral('0,0') }}m² (@{{ properties.minimum_land_area | toTsubo | numeral('0,0')}}坪) ~ @{{ properties.maximum_land_area | numeral('0,0') }}m² (@{{ properties.maximum_land_area | toTsubo | numeral('0,0')}}坪)
                                                    </span>
                                                    <span class="text-specs w-auto" v-else-if="properties.minimum_land_area && properties.maximum_land_area == null || properties.maximum_land_area == 0">
                                                        @{{ properties.minimum_land_area | numeral('0,0') }}m² (@{{ properties.minimum_land_area | toTsubo | numeral('0,0')}}坪)
                                                    </span>
                                                    <span class="text-specs w-auto" v-else-if="properties.minimum_land_area == null | properties.minimum_land_area == 0 && properties.maximum_land_area">
                                                        @{{ properties.maximum_land_area | numeral('0,0') }}m² (@{{ properties.maximum_land_area | toTsubo | numeral('0,0')}}坪)
                                                    </span>
                                                    <span class="text-specs w-auto" v-else>-</span>
                                                </div>
                                                <div class="list-specs" v-if="hasNewHouseLabel || hasSecondHouseLabel">
                                                    <span class="title-specs">建物面積</span>
                                                    <span class="text-specs w-auto" v-if="properties.house_surface_area_minimum && properties.house_surface_area_maximum">
                                                        @{{ properties.house_surface_area_minimum | numeral('0,0') }}m² (@{{ properties.house_surface_area_minimum | toTsubo | numeral('0,0')}}坪) ~ @{{ properties.house_surface_area_maximum | numeral('0,0') }}m² (@{{ properties.house_surface_area_maximum | toTsubo | numeral('0,0')}}坪)
                                                    </span>
                                                    <span class="text-specs w-auto" v-else-if="properties.house_surface_area_minimum && properties.house_surface_area_maximum == null || properties.house_surface_area_maximum == 0">
                                                        @{{ properties.house_surface_area_minimum | numeral('0,0') }}m² (@{{ properties.house_surface_area_minimum | toTsubo | numeral('0,0')}}坪)
                                                    </span>
                                                    <span class="text-specs w-auto" v-else-if="properties.house_surface_area_minimum == null | properties.house_surface_area_minimum == 0 && properties.house_surface_area_maximum">
                                                        @{{ properties.house_surface_area_maximum | numeral('0,0') }}m² (@{{ properties.house_surface_area_maximum | toTsubo | numeral('0,0')}}坪)
                                                    </span>
                                                    <span class="text-specs w-auto" v-else>-</span>
                                                </div>
                                                <div class="list-specs" v-if="hasNewHouseLabel || hasSecondHouseLabel">
                                                    <span class="title-specs">間取り</span>
                                                    <span class="text-specs w-auto">@{{properties.house_layout ? properties.house_layout.label : ''}}</span>
                                                </div>
                                                <div class="list-specs" v-if="hasNewHouseLabel || hasSecondHouseLabel">
                                                    <span class="title-specs">完成時期<br>(築年月)</span>
                                                    <span class="text-specs w-auto">@{{properties.ja.date_built}}</span>
                                                </div>
                                                <div class="list-specs">
                                                    <span class="title-specs">最終更新日</span>
                                                    <span class="text-specs">@{{properties.ja.updated_at}}</span>
                                                </div>
                                                <div class="list-specs">
                                                    <span class="title-specs">物件ID</span>
                                                    <span class="text-specs">@{{properties.id}}</span>
                                                </div>
                                                <div class="list-specs align-items-start" v-if="properties.property_flyers.length > 0">
                                                    <span class="title-specs">チラシ</span>
                                                    <span class="text-specs">
                                                        <a v-for="(data, index) in properties.property_flyers" class="text-primary d-none d-md-block" target="_blank" :href="data.file.url.image">@{{ data && data.file ? data.file.url.original_name + '(' + convertByte(data.file.size_byte,true) + ')' : '-'}}<br></a>
                                                    </span>
                                                </div>
                                                <div v-else class="list-specs">
                                                    <span class="title-specs">チラシ</span>
                                                    <span class="text-specs">-</span>
                                                </div>
                                                <div class="row">
                                                    <span class="col-sm-12 d-md-none">
                                                        <a v-for="(data, index) in properties.property_flyers" class="text-primary" target="_blank" :href="data.file.url.image">@{{ data && data.file ? data.file.url.original_name + '(' + convertByte(data.file.size_byte,true) + ')' : '-'}}<br></a>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="content-specs">
                                                <div class="list-specs">
                                                    <span class="title-specs">用途地域</span>
                                                    <span class="text-specs">@{{properties.zone_type ? properties.zone_type.label : '-' }}</span>
                                                </div>
                                                <div v-if="hasJustLandLabel" class="list-specs">
                                                    <span class="title-specs">地目</span>
                                                    <span class="text-specs">@{{properties.property_classification ? properties.property_classification.label : '-'}}</span>
                                                </div>
                                                <div class="list-specs">
                                                    <span class="title-specs">建ぺい率</span>
                                                    <span class="text-specs">@{{properties.building_land_ratio ? decToPercent(properties.building_land_ratio) : '-'}}</span>
                                                </div>
                                                <div class="list-specs">
                                                    <span class="title-specs">容積率</span>
                                                    <span class="text-specs">@{{properties.floor_land_ratio ? decToPercent(properties.floor_land_ratio) : '-'}}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-note">ご覧いただいている物件は販売終了している可能性がございます。<br class="d-none d-lg-block">詳しくは以下よりお問い合わせください。</p>

                                <div class="alert d-flex align-items-center" style="background-color: #FBDFD4" v-if="properties.is_reserve">
                                    <i class="fal fa-exclamation-circle fa-2x pr-2 text-danger"></i>
                                    <p class="text-danger">この物件は"予約/契約 済"となりました。現在、お取引できない可能性が高いです。</p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-lg-6 mb-3 mb-lg-0">
                                <div class="company-info content-inquiry">
                                    <h2 class="title">電話でのお問い合わせ</h2>
                                    <template>
                                        <a href="tel:05037335390" class="btn-call">
                                            <i class="fa fa-phone fa-flip-horizontal"></i>
                                            <span>050-3615-1795</span>
                                        </a>
                                    </template>
                                    <div>
                                        <p>株式会社Beyond ets</p>
                                        <p>国土交通大臣（１）第9999号</p>
                                        <p>宮城県宮城郡利府町新中道3丁目1-1イオンモール新利府　南館１F　建てるジャーナル店</p>
                                    </div>
                                </div>
                            </div>

                            <!-- The inquiry form - Start -->
                            @relativeInclude('inquiry.index')
                            <!-- The inquiry form - End -->
                            {{-- Popup before sumbit inquiry --}}

                            <!-- Button trigger modal -->
                            <button id="btnPopup" type="button" class="btn btn-primary d-none" data-toggle="modal" data-target="#exampleModal">
                                Launch demo modal
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>{{$textNotificationModal}}</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button id="btnClosePopup" type="button" class="btn btn-secondary bg-secondary" data-dismiss="modal">キャンセル</button>
                                            <button @click="submitForm" type="button" class="btn btn-danger bg-danger">OK</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div v-else class="flex-grow-1 d-flex flex-column justify-content-center">
    <div class="section-notif-no-data p-0">
        <div class="container">
            <div class="row pt-5">
                <div class="col-12 pt-5">
                    <div class="content text-center">
                        <img src="{{ asset('frontend/assets/images/icons/bg_error.png') }}" alt="img-no-data">
                        <span>{{$errormessage}}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@push('css')
<link rel="stylesheet" href="{{ asset( 'plugins/icheck-bootstrap/icheck-bootstrap.min.css' )}}">
@endpush

@push('vue-scripts')
<!-- Preloaders - Start -->
@include('backend.vue.components.page-loader.import')
@include('backend.vue.components.mask-loader.import')
@include('backend.vue.components.image-placeholder.import')
@include('backend.vue.components.ratiobox.import')
<!-- Preloaders - End -->

<!-- Frontend components - Start -->
@include('frontend.vue.button-action.import')
@include('frontend.vue.property-label.import')
@include('frontend.vue.button-favorite.import')
@include('frontend.vue.display-land-area.import')
<!-- Frontend components - End -->

<script>
    @minify
        (function ($, io, document, window, undefined) {
            // ----------------------------------------------------------------------
            // Vue root component
            // ----------------------------------------------------------------------
            window.queue = {}; // Event queue
            // ----------------------------------------------------------------------
            // Vue router
            // ----------------------------------------------------------------------
            router = {
                mode: 'history',
            };
            // ----------------------------------------------------------------------

            // ----------------------------------------------------------------------
            // Vuex store - Centralized data
            // ----------------------------------------------------------------------
            store = {
                // ------------------------------------------------------------------
                // Reactive central data
                // ------------------------------------------------------------------
                state: function () {
                    // --------------------------------------------------------------
                    var state = {
                        status: {
                            mounted: false,
                            loading: false
                        },
                        cancellation: {
                            loading: false
                        },
                        preset: {
                            // -----------------------------------------------------
                            // API endpoints
                            // -----------------------------------------------------
                            api: {
                                store: @json(route('frontend.property.store', $idProperties)),
                                storeCustomer: @json(route('api.property.uuid', $idProperties)),
                            },
                            // -----------------------------------------------------
                        },
                        result: {
                            data: [@json($property)],
                        }
                    };
                    // --------------------------------------------------------------

                    // --------------------------------------------------------------
                    return state;
                    // --------------------------------------------------------------
                },
                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // Updating state data will need to go through these mutations
                // ------------------------------------------------------------------
                mutations: {
                    refreshParsley: function () {
                        setTimeout(function () {
                            var $form = $('form[data-parsley]');
                            $form.parsley().refresh();
                        });
                    },
                    // --------------------------------------------------------------

                    // --------------------------------------------------------------
                    // Set loading state
                    // --------------------------------------------------------------
                    setLoading: function (state, loading) {
                        if (io.isUndefined(loading)) loading = true;
                        Vue.set(state.status, 'loading', !!loading);
                    },
                    // --------------------------------------------------------------

                    // --------------------------------------------------------------
                    // Set mounted state
                    // --------------------------------------------------------------
                    setMounted: function (state, mounted) {
                        if (io.isUndefined(mounted)) mounted = true;
                        Vue.set(state.status, 'mounted', !!mounted);
                    },
                    // --------------------------------------------------------------
                }
                // ------------------------------------------------------------------
            };
            // ----------------------------------------------------------------------

            // ----------------------------------------------------------------------
            // Vue mixin
            // ----------------------------------------------------------------------
            mixin = {
                // ------------------------------------------------------------------
                // Reactive data
                // ------------------------------------------------------------------
                data: function () {
                    return {

                        // Inquiry model
                        inquiry: {

                            // Customer information
                            name: null,
                            email: null,

                            // Phone Number
                            phone: null,

                            // The category
                            category: null,

                            // Referrer
                            referrer: null,

                            //shop
                            shop: null,

                            // The booking time
                            bookingDate: null,
                            bookingTime: null,

                            // Visitors
                            adultVisitor: null,
                            childVisitor: null,

                            // Inquiry content
                            content: null,

                            // The property detail
                            detail: @json($email_body) ? ? '',

                        },

                        // Timepicker options
                        timepickerOptions: [],

                        text: '',
                        text_detail: @json($email_body) ? ? '',
                        customer_email: '',
                        currentCustomer: @json($currenCustomer),
                        isGuestActive: @json($isGuest),
                    }
                },
                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // On mounted hook
                // ------------------------------------------------------------------
                mounted: function () {
                    this.$store.commit('setMounted', true);
                    $(document).trigger('vue-loaded', this);
                    setTimeout(() => {
                        this.storeBeforeLogin();
                    }, 500);

                },
                // ------------------------------------------------------------------
                // ------------------------------------------------------------------
                // Created
                // ------------------------------------------------------------------
                created() {


                    // Timepicker option config
                    var config = {
                        interval: 30,
                        separator: ':',
                        start: '09:00',
                        end: '17:00',
                    };

                    // Populate the timepicker options
                    this.timepickerOptions = this.composeTimepickerOptions(config);

                },
                // ------------------------------------------------------------------
                // Computed
                // ------------------------------------------------------------------
                computed: {
                    properties: function () {
                        return this.$store.state.result.data[0];
                    },
                    building_conditions: function () {
                        return this.properties.building_conditions;
                    },
                    // --------------------------------------------------------------
                    // Loading and mounted status
                    // --------------------------------------------------------------
                    isLoading: function () {
                        return this.$store.state.status.loading
                    },
                    isMounted: function () {
                        return this.$store.state.status.mounted
                    },
                    // --------------------------------------------------------------

                    // -------------------------------------------------------------
                    // Reference shortcuts
                    // -------------------------------------------------------------
                    preset: function () {
                        return this.$store.state.preset
                    },
                    // -------------------------------------------------------------

                    // --------------------------------------------------------------
                    // Property labels
                    // --------------------------------------------------------------
                    hasNewLabel: function () {
                        return io.get(this.$store.state.result.data[0], 'label.new')
                    },
                    hasUpdatedLabel: function () {
                        return io.get(this.$store.state.result.data[0], 'label.updated')
                    },
                    hasNoConditionLabel: function () {
                        return io.get(this.$store.state.result.data[0], 'label.noCondition')
                    },
                    hasIsReserveLabel: function () {
                        return io.get(this.$store.state.result.data[0], 'label.isReserve')
                    },
                    hasReinsLabel: function () {
                        return io.get(this.$store.state.result.data[0], 'label.isReins')
                    },
                    hasJustLandLabel: function () {
                        return io.get(this.$store.state.result.data[0], 'property_types_id') == 1
                    },
                    hasNewHouseLabel: function () {
                        return io.get(this.$store.state.result.data[0], 'property_types_id') == 2
                    },
                    hasSecondHouseLabel: function () {
                        return io.get(this.$store.state.result.data[0], 'property_types_id') == 3
                    },
                    // --------------------------------------------------------------
                    propertyTypeLandArea() {
                        return this.properties.property_type.id === 1
                    },
                },
                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // Methods
                // ------------------------------------------------------------------
                methods: {
                    decToPercent(value) {
                        const result = parseFloat(value);
                        return result + '%';
                    },
                    convertByte: function (bytes, si = false, dp = 1) {
                        const thresh = si ? 1000 : 1024;
                        if (Math.abs(bytes) < thresh) {
                            return bytes + ' B';
                        }
                        const units = si ?
                            ['kB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'] :
                            ['KiB', 'MiB', 'GiB', 'TiB', 'PiB', 'EiB', 'ZiB', 'YiB'];
                        let u = -1;
                        const r = 10 ** dp;
                        do {
                            bytes /= thresh;
                            ++u;
                        } while (Math.round(Math.abs(bytes) * r) / r >= thresh && u < units.length - 1);
                        return bytes.toFixed(dp) + ' ' + units[u];
                    },

                    storeBeforeLogin: function () {
                        var vm = this;
                        var state = vm.$store.state;
                        var uuid = Cookies.get('uuid') ? ? null;
                        //get login status from php variable with json method
                        var isGuest = @json($isGuest);
                        // Only store non-registered/guest user
                        // if (isGuest == true) { // update store when user is guest and login user
                        const data = {
                            uuid: uuid,
                        };
                        var url = io.get(state.preset, 'api.storeCustomer');

                        const self = this;
                        var request = axios.post(url, data);
                        request.then(function (response) {}).catch((err) => {
                            console.log(err);
                        });
                        // }
                    },

                    // Compose the timepicker options
                    composeTimepickerOptions: function (options) {

                        var result = []; // The result container

                        var interval = io.get(options, 'interval') || 30; // The internal
                        var separator = io.get(options, 'separator') || ':'; // The separator character

                        var timeStart = io.get(options, 'start') || null; // Time start
                        var timeEnd = io.get(options, 'end') || null; // Time end

                        // Loop 24 times
                        io.times(24, function (hour) {

                            // Get the leading-zero hour string
                            var strHour = String(hour).padStart(2, '0');

                            // Loop the minute dynamically based on the interval
                            var minuteLoop = parseInt(60 / interval);
                            io.times(minuteLoop, function (minute) {

                                // Get the leading-zero minute step
                                var minuteStep = minute * interval;
                                var strMinute = String(minuteStep).padStart(2, '0');

                                // Push the result
                                result.push(`${strHour}${separator}${strMinute}`);

                            });
                        });

                        // If config has time start
                        if (timeStart) {
                            start = result.indexOf(timeStart);
                            result = result.slice(start);
                        }

                        // If config has time end
                        if (timeEnd) {
                            end = result.indexOf(timeEnd);
                            result = result.slice(0, end + 1);
                        }

                        // Return the result
                        return result;
                    },

                    // Reset the inquiry form
                    resetInquiryForm: function () {
                        var vm = this;
                        vm.inquiry = io.assign(vm.inquiry, {

                            // Customer info
                            name: null,
                            email: null,

                            // Phone Number
                            phone: null,

                            // The category
                            category: null,

                            // Referrer
                            referrer: null,

                            //Shop
                            shop: null,

                            // The booking time
                            bookingDate: null,
                            bookingTime: null,

                            // Visitors
                            adultVisitor: null,
                            childVisitor: null,

                            // Inquiry content
                            content: null,

                        });
                    },

                    gtag_report_conversion(url) {
                        var callback = function () {
                            if (typeof (url) != 'undefined') {
                                window.location = url;
                            }
                        };
                        gtag('event', 'conversion', {
                            'send_to': 'AW-10880393130/0FqQCLHdvbADEKq_lsQo',
                            'event_callback': callback
                        });
                        return false;
                    },
                    async submitForm() {
                        // Set the loading state
                        let vm = this;
                        let btnCloseModal = document.getElementById("btnClosePopup");
                        btnCloseModal.click();
                        var state = vm.$store.state;
                        vm.$store.commit('setLoading', true);

                        // Success message
                        var successMessage = '@lang('
                        label.contact_inquiry_submitted ')';
                        var failedMessage = '@lang('
                        label.FAILED_UPDATE_MESSAGE ')';

                        // Request URL and payload
                        var data = vm.inquiry;
                        // check if category checked is not 'recommendation'
                        if (data.category !== 'recommendation') {
                            data.shop = null,
                                data.bookingDate = null;
                            data.bookingTime = null;
                            data.adultVisitor = null;
                            data.childVisitor = null;
                        }
                        var url = io.get(state.preset, 'api.store');

                        let response = await axios.post(url, {
                            dataset: data
                        });

                        if (response.data.status === 'success') {
                            // Scroll the screen to top
                            window.scrollTo(0, {
                                easing: 'easeOutQuart'
                            });
                            // Show the toasted notification
                            vm.$toasted.show(successMessage, {
                                type: 'success'
                            });

                            // Reset the inquiry form
                            vm.resetInquiryForm();
                            vm.gtag_report_conversion(window.location.href);
                            return; // Exit
                        }
                        // else show error message
                        vm.$toasted.show(failedMessage, {
                            type: 'error'
                        });

                        vm.$store.commit('setLoading', false);
                    },
                },
                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // Watchers
                // ------------------------------------------------------------------
                watch: {

                    'inquiry.bookingDate': function (value) {
                        if (!value) this.inquiry.bookingTime = null;
                    },

                    'inquiry.adultVisitor': function (value) {
                        if (!value) this.inquiry.childVisitor = null;
                    }
                }
                // ------------------------------------------------------------------
            };
            // ----------------------------------------------------------------------
            if (@json($property)) {
                $(document).on('vue-loaded', function (event, vm) {

                    // Dom objects
                    var $window = $(window);
                    var $form = $('form[data-parsley]');

                    // Form and action queue reference
                    var form = $form.parsley();
                    var queue = window.queue;

                    // Vuex store reference
                    var store = vm.$store;
                    var state = vm.$store.state;

                    // Success message
                    var successMessage = '@lang('
                    label.contact_inquiry_submitted ')';
                    var failedMessage = '@lang('
                    label.FAILED_UPDATE_MESSAGE ')';

                    form.on('form:validated', function () {
                        // Check the form validity
                        var validForm = form.isValid();
                        if (!validForm) navigateValidation(validForm);

                        // On valid validation
                        else {
                            let btnPopup = document.getElementById("btnPopup");
                            btnPopup.click();
                            // vm.$store.commit( 'setLoading', true );

                            // // Request URL and payload
                            // var data = vm.inquiry;
                            // // check if category checked is not 'recommendation'
                            // if(data.category !== 'recommendation'){
                            //     data.shop = null,
                            //     data.bookingDate = null;
                            //     data.bookingTime = null;
                            //     data.adultVisitor = null;
                            //     data.childVisitor = null;
                            // }
                            // var url = io.get( state.preset, 'api.store' );

                            // // Do the request
                            // queue.save = axios.post( url, { dataset: data });

                            // // On success
                            // queue.save.then( function( response ){
                            //     if( response.data ){

                            //         // Scroll the screen to top
                            //         $window.scrollTo( 0, { easing: 'easeOutQuart' });

                            //         // On success response
                            //         if( 'success' === response.data.status ){

                            //             // Show the toasted notification
                            //             vm.$toasted.show( successMessage, { type: 'success' });

                            //             // Reset the inquiry form
                            //             vm.resetInquiryForm();
                            //             vm.gtag_report_conversion(window.location.href);
                            //             return; // Exit
                            //         }

                            //         // Otherwise, display the failed message
                            //         vm.$toasted.show( failedMessage, { type: 'error' });
                            //     }
                            // });

                            // // Handle other response
                            // queue.save.catch( function(e){ console.log( e )});
                            // queue.save.finally( function(){ vm.$store.commit( 'setLoading', false ) });

                            // return false;
                        }
                    }).on('form:submit', function () {
                        return false
                    });
                });
            }
        }(jQuery, _, document, window));
    @endminify

</script>
@endpush
