@extends('frontend._base.vueform')

@section('title', $title)
@section('description', '')

@section('form-content')
<div class="fav-section">
    <div class="d-flex flex-lg-row flex-sm-column">
        <map-filter v-if="!checkLocation" ref="mapfilter" v-model="customer" :options="listPropertyType" :filters="filters" @get-update="updateFilters" ></map-filter>

        <div class="container pb-5 mt-5 mt-lg-0">
            <!-- Content - Start -->
            <div class="row">
                <div class="col-12 col-lg-10 mx-auto">
                    <div class="content">
                        <div class="content-header mb-4 mb-lg-3" v-if="isLocationValid">
                            <div class="row d-flex justify-content-end">

                                @if (Auth::guard('user')->user())
                                    <div class="col col-md-auto">
                                        <div class="box-fav-area w-auto flex-grow-1">
                                            <div class="row mx-n2 flex-grow-1">
                                                <div class="px-2 col d-flex align-items-center">

                                                    <div class="label-text">
                                                        <img src="{{ asset('frontend/assets/images/icons/icon_fav_area.png') }}" alt="icon-flag">
                                                        <span>希望エリア</span>
                                                    </div>

                                                </div>
                                                <div class="px-2 col-auto disabled-cursor-switch">

                                                    <!-- Add as Desired Area button - Start -->
                                                    <switch-toggle v-model="$store.state.toggleDisabled ? 'true' : state.location.desired" :api="state.api.toggleDesired"
                                                        :data="{ location: state.location.query }" id="add-desired-area" size="lg" :disabled="$store.state.toggleDisabled">
                                                    </switch-toggle>
                                                    <!-- Add as Desired Area button - End -->

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <template v-if="$store.state.toggleDisabled">
                                        <div class="col-12 my-3 d-block d-md-flex justify-content-end">
                                            <p class="text-left text-danger" style="font-size: 0.82rem">※市区町村で登録されています。<br>変更する際は、
                                            <a href="{{ route('frontend.search_settings') }}" class="ext-primary" style="text-decoration: underline;">My設定</a>から変更をお願いします。</p>
                                        </div>
                                    </template>
                                @endif

                                <div class="col-12 mt-4 mb-2 my-md-4">

                                    <!-- Location label - Start -->
                                    <h2 class="title title-pages justify-content-center m-0">
                                        <span class="text-title">@{{ prefecture.name + city.name + town.name }}</span>
                                    </h2>
                                    <!-- Location label - End -->

                                </div>

                            </div>
                        </div>
                        <div class="content-body content-icon-fav">

                            <!-- Empty properties placeholder - Start -->
                            <div v-if="!isLoading && !properties.length" class="section-notif-no-data">
                                <div class="container">
                                    <div class="content text-center">
                                        <img src="{{ asset('frontend/assets/images/icons/bg_error.png') }}" alt="img-no-data">
                                        <span>該当する物件はありません。</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Empty properties placeholder - End -->

                            <template v-else>
                                <div class="row">

                                    <!-- Property card preloader - Start -->
                                    <template v-if="isLoading">
                                        <div class="col-12 col-xl-6 mb-3 mb-md-4 d-flex flex-column" v-for="i in 2">
                                            <property-card-preloader></property-card-preloader>
                                        </div>
                                    </template>
                                    <!-- Property card preloader - End -->

                                    <!-- Property card - Start -->
                                    <template v-else>
                                        <div class="col-12 col-xl-6 mb-3 mb-md-4 d-flex flex-column" v-for="( property, propertyIndex ) in properties" :key="property.id">
                                            <property-card :property="property" :index="propertyIndex"></property-card>
                                        </div>
                                    </template>
                                    <!-- Property card - End -->

                                </div>

                                <!-- Pagination - Start -->
                                <div class="text-center mt-3">
                                    <pagination v-model="pagination" v-if="!isLoading"></pagination>
                                </div>
                                <!-- Pagination - End -->

                                <!-- Back button - Start -->
                                <div class="text-center mt-5">
                                    <a href="javascript: window.history.back();" class="btn btn-property">
                                        <div class="row mx-n1 mx-md-n2 d-flex">
                                            <div class="px-1 col-auto">
                                                <i class="fa fa-chevron-left"></i>
                                            </div>
                                            <div class="px-1 col-auto">
                                                <span>戻る</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <!-- Back button - End -->

                            </template>

                        </div>
                    </div>
                </div>
            </div>
            <!-- Content - End -->
        </div>
    </div>
    <!-- Dummy router view - Start -->
    <router-view></router-view>
    <!-- Dummy router view - End -->
</div>

@endsection
@push('vue-scripts')

@include('frontend.vue.switch-toggle.import')
@include('frontend.vue.pagination.import')

@include('frontend.vue.property-card.import')
@include('frontend.vue.property-card-preloader.import')

@include('frontend.property.filter')
@include('frontend.vue.input-checkbox.import')

@include('frontend.property.modal.favorite')
@include('frontend.property.modal.area')
@include('frontend.vue.date-built-map.import')

<script> @minify
(function( $, io, document, window, undefined ){
    // ----------------------------------------------------------------------
    // Vue router
    // ----------------------------------------------------------------------
    router = {
        mode: 'history',
        routes: [{
            name: 'index', path: '/property',
            component: { template: '<div/>' }
        }]
    };
    // ----------------------------------------------------------------------


    // ----------------------------------------------------------------------
    // Vuex store
    // ----------------------------------------------------------------------
    store = {
        // ------------------------------------------------------------------
        // Reactive states
        // ------------------------------------------------------------------
        state: function(){
            // --------------------------------------------------------------
            var state = {
                // ----------------------------------------------------------
                status: { loading: false },     // Page status
                // ----------------------------------------------------------

                // ----------------------------------------------------------
                // APIs in this page
                // ----------------------------------------------------------
                api: {
                    toggleDesired: @json( route( 'frontend.property.location.desired'))
                },
                // ----------------------------------------------------------
                customerPropertyType : @json($customerPropertyType),
                // ----------------------------------------------------------
                // Server data containers
                // ----------------------------------------------------------
                result: {},                         // Result container
                location: @json( $location ),       // Initial location properties data
                toggleDisabled: @json( $location->toggleDisabled),
                // ----------------------------------------------------------
            };
            // --------------------------------------------------------------

            // --------------------------------------------------------------
            return state;
            // --------------------------------------------------------------
        },
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Mutations
        // ------------------------------------------------------------------
        mutations: {
            // --------------------------------------------------------------
            // Set page loading status
            // --------------------------------------------------------------
            setLoading: function( state, loading ){
                if( io.isUndefined( loading )) loading = true;
                Vue.set( state.status, 'loading', loading );
            },
            // --------------------------------------------------------------
            // Set main paginated result
            // --------------------------------------------------------------
            setResult: function( state, result ){
                Vue.set( state, 'result', result );
            },
            // --------------------------------------------------------------
            // Set main location properties
            // --------------------------------------------------------------
            setLocation: function( state, location ){
                Vue.set( state, 'location', location );
            },
            // --------------------------------------------------------------
        }
        // ------------------------------------------------------------------
    };
    // ----------------------------------------------------------------------
    // Vue mixin
    // ----------------------------------------------------------------------
    mixin = {
        data: function(){
            var data = {
                customer: @json($customer),
                // ------------------------------------------------------------------
                // list property type for filter component
                // ------------------------------------------------------------------
                listPropertyType: {
                    propertyType: @json($propertyType),
                    listCustomerPropertyType: [],
                    considerAmount: @json($considerAmount),
                    landArea: @json($landArea),
                    customerDesiredAreas: @json( $customerDesiredAreas ),
                    searchArea: [],
                    targetArea: [],
                },
                filters: {
                    // ------------------------------------------------------------------
                    // -> check if in route query has value
                    // -> check if from controller has value (from logged in customer)
                    // ------------------------------------------------------------------
                    minimum_price: this.$route.query.minimum_price ? Number(this.$route.query.minimum_price) : Number(@json($customer->minimum_price)),
                    maximum_price: this.$route.query.maximum_price ? Number(this.$route.query.maximum_price) : Number(@json($customer->maximum_price)),
                    minimum_land_area: this.$route.query.minimum_land_area ? Number(this.$route.query.minimum_land_area) : Number(@json($customer->minimum_land_area)),
                    maximum_land_area: this.$route.query.maximum_land_area ? Number(this.$route.query.maximum_land_area) : Number(@json($customer->maximum_land_area)),
                    house_price_minimum: this.$route.query.house_price_minimum ? Number(this.$route.query.house_price_minimum) : Number(@json($customer->house_price_minimum)),
                    house_price_maximum: this.$route.query.house_price_maximum ? Number(this.$route.query.house_price_maximum) : Number(@json($customer->house_price_maximum)),
                    house_surface_area_minimum: this.$route.query.house_surface_area_minimum ? Number(this.$route.query.house_surface_area_minimum) : Number(@json($customer->house_surface_area_minimum)),
                    house_surface_area_maximum: this.$route.query.house_surface_area_maximum ? Number(this.$route.query.house_surface_area_maximum) : Number(@json($customer->house_surface_area_maximum)),
                    // ------------------------------------------------------------------
                    // set property type if true
                    // ------------------------------------------------------------------
                    justLand: this.$route.query.justLand ? this.$route.query.justLand : @json($customer->justLand) ?? true,
                    newHouse: this.$route.query.newHouse ? this.$route.query.newHouse : @json($customer->newHouse) ??  true,
                    secondHouse: this.$route.query.secondHouse ? this.$route.query.secondHouse : @json($customer->secondHouse) ?? true,
                    // ------------------------------------------------------------------
                    // set max_building_age
                    // ------------------------------------------------------------------
                    max_building_age: this.$route.query.max_building_age ? Number(this.$route.query.max_building_age) : @json($customer->max_building_age),
                },
            };
            return data;
        },
        // ------------------------------------------------------------------
        // Computed properties
        // ------------------------------------------------------------------
        computed: {
            // --------------------------------------------------------------
            state: function(){ return this.$store.state },
            isLoading: function(){ return io.get( this.state, 'status.loading' )},
            // --------------------------------------------------------------
            // Location information
            // --------------------------------------------------------------
            location: function(){ return io.get( this.state, 'location' )},
            desired: function(){ return io.get( this.location, 'desired' )},
            // --------------------------------------------------------------
            town: function(){ return io.get( this.location, 'town' )},
            city: function(){ return io.get( this.town, 'city' )},
            prefecture: function(){ return io.get( this.city, 'prefecture' )},
            // --------------------------------------------------------------
            // Location validity where all town, city, prefecture data are present
            // --------------------------------------------------------------
            isLocationValid: function(){ return this.town && this.city && this.prefecture },
            // --------------------------------------------------------------
            // Paginated properties
            // --------------------------------------------------------------
            pagination: function(){ return io.get( this.state, 'result' )},
            properties: function(){ return io.get( this.state, 'result.data' ) || []},
            // --------------------------------------------------------------
            checkLocation: function() { return this.$route.query.hasOwnProperty('location') },
        },
        // ------------------------------------------------------------------
        methods: {
            updateFilters: function(value, type) {
                var vm = this;
                
                if (type == 'area') {
                    var newArrayCityAreas = value.cityAreas.filter(function (el, key) {
                        return el != null;
                    });
                    var uniqueCityAreas = newArrayCityAreas.filter((v, i, a) => a.indexOf(v) === i);

                    var newArrayCities = value.cities.filter(function (el, key) {
                        return value.cityAreas[key] == null;
                    });
                    var uniqueCities = newArrayCities.filter((v, i, a) => a.indexOf(v) === i);

                    var newArrayPrefectures = value.pArea.filter(function (el, key) {
                        return el != null;
                    });
                    var uniquePAreas = newArrayPrefectures.filter((v, i, a) => a.indexOf(v) === i);

                    vm.filters.cityAreas = uniqueCityAreas;
                    vm.filters.cities = uniqueCities;
                    vm.filters.pArea = uniquePAreas;

                }
                if (type == 'favorite') {
                    var newArrayCityAreas = value.cityAreas.filter(function (el, key) {
                        return el != null;
                    });
                    var uniqueCityAreas = newArrayCityAreas.filter((v, i, a) => a.indexOf(v) === i);
                    var newArrayCities = value.cities.filter(function (el, key) {
                        return value.cityAreas[key] == null;
                    });
                    var uniqueCities = newArrayCities.filter((v, i, a) => a.indexOf(v) === i);
                    vm.filters.cityAreas = uniqueCityAreas;
                    vm.filters.cities = uniqueCities;
                    if(value.pArea) {
                        vm.filters.pArea = value.pArea.id;
                    } else {
                        vm.filters.pArea = '';
                    }
                    
                }

                var query = io.assign({}, vm.$route.query, vm.filters);
                vm.$router.replace({ name: 'index', query: query }).catch( function(){});
            },
            updateResults: function(route) {
                // ------------------------------------------------------
                var vm = this, store = this.$store;
                var url = @json( route( 'frontend.property.list.filter'));
                var query = io.get( vm.$route, 'query' );
                // ------------------------------------------------------
                if (route) {
                    // ------------------------------------------------------
                    // Perform data request
                    // ------------------------------------------------------
                    var request = axios.post( url, { filter: route });
                    store.commit( 'setLoading' ); // Set loading state
                    // -----------------------------------------------------
                    // ------------------------------------------------------
                    // On success
                    // ------------------------------------------------------
                    request.then( function( response ){
                        // --------------------------------------------------
                        var status = io.get( response, 'status' );
                        var result = io.get( response, 'data.result' );
                        var location = io.get( response, 'data.location' );
                        var targetArea = io.get( response, 'data.targetArea' );
                        // --------------------------------------------------
                        if( 200 === status ){
                            if( result ){
                                // ------------------------------------------
                                // Find out if current page exceeds the last available page
                                // ------------------------------------------
                                var currentPage = io.get( result, 'current_page' );
                                var lastPage = io.get( result, 'last_page' );
                                // ------------------------------------------
                                // If it does, navigate back to the last available page
                                // ------------------------------------------
                                if( currentPage > lastPage ){
                                    var query = io.assign({}, route, { page: lastPage });
                                    vm.$router.replace({ name: 'index', query: query }).catch( function(){});
                                }
                                // ------------------------------------------
                                // ------------------------------------------
                                store.commit( 'setResult', result ); // Commit the paginated data
                                // ------------------------------------------
                            }
                            // ----------------------------------------------
                            // ----------------------------------------------
                            // If location data is returned, commit them
                            // ----------------------------------------------
                            if( location ) store.commit( 'setLocation', location );
                            // ----------------------------------------------
                            // ----------------------------------------------
                            // TARGET AREA
                            // ----------------------------------------------
                            vm.listPropertyType.targetArea = targetArea;
                        }
                        // --------------------------------------------------
                    });
                    // ------------------------------------------------------
                    // ------------------------------------------------------
                    request.finally( function(){ store.commit( 'setLoading', false )});
                    // ------------------------------------------------------
                }
            }
        },
        // ------------------------------------------------------------------
        created(){
            var vm = this;
            if (vm.$store.state.customerPropertyType) {
                vm.$store.state.customerPropertyType.forEach(function (key) {
                    if (key.property_types_id) {
                        vm.listPropertyType.listCustomerPropertyType.push(key.property_types_id);
                    }
                    if (key.property_types_id == 1) {
                        vm.justLand = true;
                        vm.filters.justLand = true;
                    }
                    if (key.property_types_id == 2) {
                        vm.newHouse = true;
                        vm.filters.newHouse = true;
                    }
                    if (key.property_types_id == 3) {
                        vm.secondHouse = true;
                        vm.filters.secondHouse = true;
                    }
                });
            }

            // サーバーサイドからのデータを取得
            const serverData = @json($customerDesiredAreas);
            // データを加工して新しいプロパティを追加
            vm.listPropertyType.customerDesiredAreas = serverData.map(area => ({ ...area, checked: true }));            
        },
        // ------------------------------------------------------------------
        // Watchers
        // ------------------------------------------------------------------
        watch: {
            // --------------------------------------------------------------
            // Route watcher
            // This will run everytine the route changes
            // --------------------------------------------------------------
            $route: {
                immediate: true,
                // deep: true,
                handler: function( route ){
                    // ------------------------------------------------------
                    var vm = this, store = this.$store;
                    var query = io.get( route, 'query' );
                    // ------------------------------------------------------
                    // ------------------------------------------------------
                    var page = io.get( query, ['page']);
                    if (vm.checkLocation) {
                        vm.filters.location = query.location;
                        // ------------------------------------------------------
                        // Route redirection
                        // ------------------------------------------------------
                        if( !page ){
                            var data = io.assign(query, { page: 1 });
                            vm.$router.replace({ name: 'index', query: data }).catch( function(){});
                        }
                    } else {
                        if( !page ){
                            var data = io.assign({}, vm.filters, { page: 1 });
                            vm.$router.replace({ name: 'index', query: data }).catch( function(){});
                        }
                    }

                    // map
                    if (io.isEmpty(query)) return;
                    else vm.updateResults(query);
                }
            }
            // --------------------------------------------------------------
        }
        // ------------------------------------------------------------------
    };
    // ----------------------------------------------------------------------
}( jQuery, _, document, window ));
@endminify </script>
@endpush
