@extends('frontend._base.vueform')
@section('title', $title)
@section('description', '')
@section('page')
    <div class="map-page">
        <map-filter ref="mapfilter" v-model="customer" :options="listPropertyType"
            :filters="filters" @get-update="updateFilters" @call-getMarker="callGetMarker"></map-filter>

        <google-map ref="gmap" class="map-canvas {{ Auth::guard('user')->user() == null ? 'map-canvas-not-login' : '' }}"
            :options="mapOptions" :center="{lat: lat, lng:lng}" :zoom="mapZoom" @zoom_changed="zoomChangeHandle($event)"
            @bounds_changed="boundsChangeHandle($event)" @idle="idle()" @center_changed="updateLatLng($event)"
            @StreetViewPanorama.visible_changed="streetView()">
            <template v-if="markedAreas.length > 0">
                <google-marker v-for="(m, index) in markedAreas" :key="index" :position="{lat: m.lat, lng: m.lng }"
                    :icon="m.icon" :label="m.label" :clickable="true" :draggable="false" @click="markerClick(m)">
                </google-marker>
            </template>
        </google-map>

        <transition name="fade" mode="out-in">
            <template v-if="isTooFarToastShowed">
                <div class="map-toast">
                    <div class="content-toast">
                        物件は縮尺が500m以下で表示されます。
                    </div>
                </div>
            </template>
        </transition>

        <transition name="fade" mode="out-in">
            <template v-if="isLoading && !isTooFarToastShowed">
                <div class="map-toast">
                    <div class="content-toast d-flex align-items-center justify-content-center">
                        <div class="spinner-border mr-2" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        Loading Data..
                    </div>
                </div>
            </template>
        </transition>

    </div>
    @push('vue-scripts')
    
        @include('frontend.map.modal.import')
        @include('frontend.vue.date-built-map.import')
        @include('frontend.vue.input-checkbox.import')
        @relativeInclude('filter')

        <script>
            @minify
                // ----------------------------------------------------------------------
                // Google maps vue references
                // https://www.npmjs.com/package/vue2-google-maps
                // https://github.com/xkjyeah/vue-google-maps/tree/8d6bbac96b0797cf1e5b9537d58920c23ba75bd2/examples
                // send fucntion to child component
                // https://michaelnthiessen.com/pass-function-as-prop/
                // ----------------------------------------------------------------------
                (function($, io, document, window, undefined) {
                    // ----------------------------------------------------------------------
                    // Vue router
                    // ----------------------------------------------------------------------
                    router = {
                        mode: 'history',
                        routes: [{
                            name: 'index',
                            path: '/map',
                            component: {
                                template: '<div/>'
                            }
                        }]
                    };
                    // ----------------------------------------------------------------------
                    // Vuex store - Centralized data
                    // ----------------------------------------------------------------------
                    store = {
                        // ------------------------------------------------------------------
                        // Reactive central data
                        // ------------------------------------------------------------------
                        state: function() {
                            var state = {
                                status: {
                                    mounted: false,
                                    loading: false
                                },
                                customerPropertyType   : @json($customerPropertyType),
                            };
                            return state;
                        },
                        // ------------------------------------------------------------------
                        // Updating state data will need to go through these mutations
                        // ------------------------------------------------------------------
                        mutations: {
                            // --------------------------------------------------------------
                            // Set mounted state
                            // --------------------------------------------------------------
                            setMounted: function(state, mounted) {
                                if (io.isUndefined(mounted)) mounted = true;
                                Vue.set(state.status, 'mounted', !!mounted);
                            },
                            // --------------------------------------------------------------
                            // Set Loading state
                            // --------------------------------------------------------------
                            setLoading: function(state, loading, type) {
                                if (io.isUndefined(loading)) loading = true;
                                Vue.set(state.status, 'loading', !!loading);
                            },
                        }
                        // ------------------------------------------------------------------
                    };
                    // ----------------------------------------------------------------------
                    // Vue mixin
                    // ----------------------------------------------------------------------
                    mixin = {
                        // ------------------------------------------------------------------
                        // Reactive data
                        // ------------------------------------------------------------------
                        data: function() {
                            return {
                                // ------------------------------------------------------------------
                                // create reactive data for map option, lat, long, and logged in customer
                                // ------------------------------------------------------------------
                                mapOptions: {
                                    mapTypeControl: true,
                                    scaleControl: true,
                                    clickableIcons: false,
                                    streetViewControl: false,
                                    zoomControl: true,
                                    zoomControlOptions: {
                                        position: 9
                                    },
                                    fullscreenControl: true,
                                    fullscreenControlOptions: { 
                                        position: 9
                                    },
                                },
                                // ------------------------------------------------------------------
                                // lat and lng for set place method
                                // ------------------------------------------------------------------
                                lat: this.$route.query.lat ? Number(this.$route.query.lat) : Number(@json($lat)),
                                lng: this.$route.query.lng ? Number(this.$route.query.lng) : Number(@json($lng)),
                                // ------------------------------------------------------------------
                                // mapBounds for handle boundsChangeHandle
                                // ------------------------------------------------------------------
                                mapBounds: null,
                                // ------------------------------------------------------------------
                                // isSearchPush for handle setPlace and getMaker when user use search by location
                                // ------------------------------------------------------------------
                                isSearchPush: false,
                                searchText: null,
                                // ------------------------------------------------------------------
                                // push getMaker to markedAreas
                                // ------------------------------------------------------------------
                                markedAreas: [],
                                // ------------------------------------------------------------------
                                // seachBox for get geometry location lat and lng
                                // ------------------------------------------------------------------
                                searchBox: null,
                                // ------------------------------------------------------------------
                                // v-model for filter component
                                // ------------------------------------------------------------------
                                customer: @json($customer),
                                // ------------------------------------------------------------------
                                // list property type for filter component
                                // ------------------------------------------------------------------
                                listPropertyType: {
                                    propertyType: @json($propertyType),
                                    considerAmount: @json($considerAmount),
                                    landArea: @json($landArea),
                                    customerDesiredAreas: @json($customerDesiredAreas),
                                    listCustomerPropertyType: [],
                                    countMarkerArea: null,
                                },
                                // ------------------------------------------------------------------
                                // filters to get data maker
                                // ------------------------------------------------------------------
                                filters: {
                                    // ------------------------------------------------------------------
                                    // get lat and lng by route query or by pass in backend
                                    // ------------------------------------------------------------------
                                    lat: this.$route.query.lat ? Number(this.$route.query.lat) : Number(@json($lat)),
                                    lng: this.$route.query.lng ? Number(this.$route.query.lng) : Number(@json($lng)),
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
                                    // -> check if in route query has value
                                    // -> default value
                                    // ------------------------------------------------------------------
                                    north: this.$route.query.north ? this.$route.query.north : 0,
                                    east: this.$route.query.east ? this.$route.query.east : 0,
                                    south: this.$route.query.south ? this.$route.query.south : 0,
                                    west: this.$route.query.west ? this.$route.query.west : 0,
                                    // ------------------------------------------------------------------
                                    // pass zoom point to route query
                                    // ------------------------------------------------------------------
                                    zoomPoint: this.$route.query.zoomPoint ? Number(this.$route.query.zoomPoint) : Number(14),
                                    // ------------------------------------------------------------------
                                    // set property type if true
                                    // ------------------------------------------------------------------
                                    justLand: this.$route.query.justLand ? this.$route.query.justLand : @json($customer->justLand),
                                    newHouse: this.$route.query.newHouse ? this.$route.query.newHouse : @json($customer->newHouse),
                                    secondHouse: this.$route.query.secondHouse ? this.$route.query.secondHouse : @json($customer->secondHouse),
                                    // ------------------------------------------------------------------
                                    // set max_building_age 
                                    // ------------------------------------------------------------------
                                    max_building_age: this.$route.query.max_building_age ? Number(this.$route.query.max_building_age) : @json($customer->max_building_age),
                                },
                                // ------------------------------------------------------------------
                                // get map zoom
                                // ------------------------------------------------------------------
                                mapZoom: this.$route.query.zoomPoint ? Number(this.$route.query.zoomPoint) : Number(14),
                                // ------------------------------------------------------------------
                                // check if map far to show toast
                                // ------------------------------------------------------------------
                                isTooFarToastShowed: this.$route.query.zoomPoint == undefined || Number(this.$route.query.zoomPoint) >= 14 ? false : true,
                            }
                        },
                        computed: {
                            isLoading() {
                                return this.$store.state.status.loading;
                            },
                        },
                        // ------------------------------------------------------------------
                        // Methods
                        // ------------------------------------------------------------------
                        methods: {
                            streetView: function() {
                                alert("aaa");
                            },
                            // ------------------------------------------------------------------
                            // when mouse dragged, update it's lat and lng
                            // ------------------------------------------------------------------
                            updateLatLng: function(event) {
                                this.filters.lat = event.lat();
                                this.filters.lng = event.lng();
                            },
                            // ------------------------------------------------------------------
                            // if page is idle, update router, it will trigger watcher and execute
                            // get marker
                            // ------------------------------------------------------------------
                            idle: io.debounce(function() {
                                var vm = this;
                                // ------------------------------------------------------------------
                                // ROUTER REPLACE
                                // ------------------------------------------------------------------
                                var query = io.assign({}, vm.$route.query, vm.filters);
                                vm.$router.replace({ name: 'index', query: query }).catch(function() {});
                            }, 500),
                            // ------------------------------------------------------------------
                            // zoom handle, update zoom reactive data
                            // ------------------------------------------------------------------
                            zoomChangeHandle: function(event) {
                                var vm = this;
                                vm.mapZoom = event;
                                vm.filters.zoomPoint = event;
                                // ----------------------------------------------------------
                                // show too far toast message when zoom is < 14
                                // ----------------------------------------------------------
                                if (event < 14) {
                                    vm.isTooFarToastShowed = true;
                                    vm.showTooFarToast();
                                } else {
                                    vm.isTooFarToastShowed = false;
                                }
                                // ----------------------------------------------------------
                            },
                            // ------------------------------------------------------------------
                            // bounds handle, update map bounds reactive data
                            // ------------------------------------------------------------------
                            boundsChangeHandle: function(event) {
                                var vm = this;
                                vm.mapBounds = event;
                                // ------------------------------------------------------------------
                                // also update filters north, east, south, and west (direction) data
                                // ------------------------------------------------------------------
                                if (vm.mapBounds) {
                                    vm.filters.north = vm.mapBounds.getNorthEast().lat();
                                    vm.filters.east = vm.mapBounds.getNorthEast().lng();
                                    vm.filters.south = vm.mapBounds.getSouthWest().lat();
                                    vm.filters.west = vm.mapBounds.getSouthWest().lng();
                                }
                            },
                            // ------------------------------------------------------------------
                            // change place on search, update lat, lng
                            // ------------------------------------------------------------------
                            setPlace(place) {
                                var vm = this;
                                vm.searchBox = place;
                                vm.searchText = place.formatted_address;
                                vm.lat = vm.searchBox.geometry.location.lat();
                                vm.lng = vm.searchBox.geometry.location.lng();
                                // ------------------------------------------------------------------
                                // also update filters lat and lng data, directions are upadated
                                // automatically from @bounds_change listener
                                // ------------------------------------------------------------------
                                vm.filters.lat = vm.lat;
                                vm.filters.lng = vm.lng;
                                vm.mapZoom = 15;
                                vm.isSearchPush = true;
                            },
                            // ------------------------------------------------------------------
                            // get list area from API then render each data as a marker with throttling by 100ms
                            // ------------------------------------------------------------------
                            callGetMarker(submit) {
                                this.getMarker(submit);
                            },
                            getMarker: function (submit = false) {
                                // Set loading
                                const vm = this;
                                vm.$store.commit('setLoading', true);

                                vm.lat = vm.filters.lat;
                                vm.lng = vm.filters.lng;
                                // ------------------------------------------------------------------
                                // if zoom point >= 14 get the area request
                                // ------------------------------------------------------------------
                                if (vm.mapZoom >= 14) {
                                    const url = @json(route('api.propertylist'));
                                    const data = {
                                        cust_id: vm.customer.id,
                                        north: vm.filters.north,
                                        east: vm.filters.east,
                                        south: vm.filters.south,
                                        west: vm.filters.west,
                                        is_search_push: vm.isSearchPush,
                                        search_text: vm.searchText,
                                        uuid: Cookies.get('uuid'),
                                        minimum_land_area: Number(vm.filters.minimum_land_area),
                                        maximum_land_area: Number(vm.filters.maximum_land_area),
                                        minimum_price: Number(vm.filters.minimum_price),
                                        maximum_price: Number(vm.filters.maximum_price),
                                        house_price_minimum: Number(vm.filters.house_price_minimum),
                                        house_price_maximum: Number(vm.filters.house_price_maximum),
                                        house_surface_area_minimum: Number(vm.filters.house_surface_area_minimum),
                                        house_surface_area_maximum: Number(vm.filters.house_surface_area_maximum),
                                        propertyType: {
                                            justLand: vm.filters.justLand,
                                            newHouse: vm.filters.newHouse,
                                            secondHouse: vm.filters.secondHouse,
                                        },
                                        max_building_age: vm.filters.max_building_age
                                    };
                                    var request = axios.post(url, data);
                                    request.then(function(response) {
                                        // ------------------------------------------------------------------
                                        // check condition for filter submit
                                        // ------------------------------------------------------------------
                                        if (submit) {
                                            if (response.data.length <= 0) {
                                                vm.$set(vm.listPropertyType, 'countMarkerArea', true);
                                            } else {
                                                vm.$set(vm.listPropertyType, 'countMarkerArea', false);
                                            }
                                        } 
                                        // ------------------------------------------------------------------
                                        // check condition for without filter submit
                                        // ------------------------------------------------------------------
                                        if (submit == false) {
                                            vm.$set(vm.listPropertyType, 'countMarkerArea', false);
                                        }
                                        vm.isSearchPush = false;
                                        // ------------------------------------------------------------------
                                        // call function to create maker for each response data
                                        // ------------------------------------------------------------------
                                        vm.createMarker(response.data);
                                    });
                                } else {
                                    vm.markedAreas = [];
                                }
                            },
                            // ------------------------------------------------------------------
                            // too far toast handle
                            // ------------------------------------------------------------------
                            showTooFarToast: function() {
                                var vm = this;
                                if (vm.isTooFarToastShowed) {
                                    // ---------------------------------------------------------
                                    // empty the marker immediately
                                    // ---------------------------------------------------------
                                    if (!vm.$route.query.zoomPoint == undefined || vm.$route.query.zoomPoint == undefined < 14) {
                                        vm.markedAreas = [];
                                    }
                                    // ---------------------------------------------------------
                                }
                            },
                            // ------------------------------------------------------------------
                            // create marker for each response data
                            // ------------------------------------------------------------------
                            createMarker: function(markerData) {
                                var vm = this;
                                // ------------------------------------------------------------------
                                // check if there is data for marker ( from server response )
                                // ------------------------------------------------------------------
                                
                                if(!vm.$refs.mapfilter.value.isNonUser) {
                                    var selectArea = vm.$refs.mapfilter.selectArea;
                                    var selectedAreas = vm.listPropertyType.customerDesiredAreas.filter(item => item.checked);
                                    
                                    // 希望エリアが選択されている場合、表示物件のエリアによる抽出を行う
                                    if('favorite' == selectArea) {
                                        const filteredData = markerData.filter(marker => {
                                            return selectedAreas.some(desiredArea => {
                                                return (
                                                marker.town.cities_area_id === desiredArea.cities_area_id &&
                                                marker.town.cities_id === desiredArea.cities_id
                                                );
                                            });
                                        });
                                        markerData = filteredData;
                                    }
                                }

                                if (markerData) {
                                    // ------------------------------------------------------------------
                                    // if there is new area, create the marker
                                    // ------------------------------------------------------------------
                                    vm.markedAreas = markerData;
                                    // ------------------------------------------------------------------
                                    if (vm.markedAreas) { // newMarker
                                        vm.markedAreas.map(item => {
                                            // ------------------------------------------------------------------
                                            // update item lat and lng format to number, because marker element
                                            // only accept number
                                            // ------------------------------------------------------------------
                                            item.lat = Number(item.lat);
                                            item.lng = Number(item.lng);
                                            
                                            // ------------------------------------------------------------------
                                            // create marker label
                                            // ------------------------------------------------------------------
                                            if (item.browsed) {
                                                var markerLabel = {
                                                    color: "#676767",
                                                    fontFamily: "Arial",
                                                    fontSize: "20px",
                                                    fontWeight: "bold",
                                                    text: String(item.label),
                                                };
                                            } else {
                                                var markerLabel = {
                                                    color: "#FF5A50", // "#da380c",
                                                    fontFamily: "Arial",
                                                    fontSize: "20px",
                                                    fontWeight: "bold",
                                                    text: String(item.label),
                                                };
                                            }
                                            // ------------------------------------------------------------------
                                            // condition for marker image
                                            // There are 8 type image by all conditions 2(new) * 2(fav) * 2(area)
                                            // ------------------------------------------------------------------
                                            // if customer already browsed all property of that area.
                                            if (item.new && item.fav == false && item.area == false) {
                                                var imageUrl = "frontend/assets/images/bg_plot_new.png";
                                                if (item.browsed) {
                                                    imageUrl = "frontend/assets/images/bg_browsed_plot_new.png";
                                                }
                                                var image = {
                                                    url: imageUrl,
                                                    scaledSize: new google.maps.Size(66, 40),
                                                    labelOrigin: new google.maps.Point(47,20)
                                                };
                                            }
                                            // if marker data is fav area only
                                            else if (item.area && item.new == false && item.fav == false) {
                                                var imageUrl = "frontend/assets/images/bg_plot_fav_area.png";
                                                if (item.browsed) {
                                                    imageUrl = "frontend/assets/images/bg_browsed_plot_fav_area.png";
                                                }
                                                var image = {
                                                    url: imageUrl,
                                                    scaledSize: new google.maps.Size(46, 40),
                                                    labelOrigin: new google.maps.Point(18,20)
                                                };
                                            }
                                            // if marker data is fav only
                                            else if (item.fav && item.new == false && item.area == false) {
                                                var imageUrl = "frontend/assets/images/bg_plot_fav_property.png";
                                                if (item.browsed) {
                                                    imageUrl = "frontend/assets/images/bg_browsed_plot_fav_property.png";
                                                }
                                                var image = {
                                                    url: imageUrl,
                                                    scaledSize: new google.maps.Size(46, 40),
                                                    labelOrigin: new google.maps.Point(18,20)
                                                };
                                            }
                                            // if marker data is fav and new
                                            else if (item.fav && item.new && item.area == false) {
                                                var imageUrl = "frontend/assets/images/bg_plot_fav_property_new.png";
                                                if (item.browsed) {
                                                    imageUrl = "frontend/assets/images/bg_browsed_plot_fav_property_new.png";
                                                }
                                                var image = {
                                                    url: imageUrl,
                                                    scaledSize: new google.maps.Size(72, 42),
                                                    labelOrigin: new google.maps.Point(44,22)
                                                };
                                            }
                                            // if marker data is area and new
                                            else if (item.area && item.new && item.fav == false) {
                                                var imageUrl = "frontend/assets/images/bg_plot_fav_area_new.png";
                                                if (item.browsed) {
                                                    imageUrl = "frontend/assets/images/bg_browsed_plot_fav_area_new.png";
                                                }
                                                var image = {
                                                    url: imageUrl,
                                                    scaledSize: new google.maps.Size(70, 40),
                                                    labelOrigin: new google.maps.Point(42,20)
                                                };
                                            }
                                            // if marker data is area and fav
                                            else if (item.area && item.new == false && item.fav) {
                                                var imageUrl = "frontend/assets/images/bg_plot_full.png";
                                                if (item.browsed) {
                                                    imageUrl = "frontend/assets/images/bg_browsed_plot_full.png";
                                                }
                                                var image = {
                                                    url: imageUrl,
                                                    scaledSize: new google.maps.Size(50, 40),
                                                    labelOrigin: new google.maps.Point(19,20)
                                                };
                                            }
                                            // if marker data is area, fav, and new
                                            else if (item.area && item.new && item.fav) {
                                                var imageUrl = "frontend/assets/images/bg_plot_full_new.png";
                                                if (item.browsed) {
                                                    imageUrl = "frontend/assets/images/bg_browsed_plot_full_new.png";
                                                }
                                                var image = {
                                                    url: imageUrl,
                                                    scaledSize: new google.maps.Size(70, 40),
                                                    labelOrigin: new google.maps.Point(42,20)
                                                };
                                            }
                                            // if marker data is new and without user login
                                            else if (item.new) {
                                                var imageUrl = "frontend/assets/images/bg_plot_new.png";
                                                if (item.browsed) {
                                                    imageUrl = "frontend/assets/images/bg_browsed_plot_new.png";
                                                }
                                                var image = {
                                                    url: imageUrl,
                                                    scaledSize: new google.maps.Size(66, 40),
                                                    labelOrigin: new google.maps.Point(47,20)
                                                };
                                            }
                                            // if marker data are all false
                                            else {
                                                var imageUrl = 'frontend/assets/images/bg_plot.png';
                                                if (item.browsed) {
                                                    imageUrl = "frontend/assets/images/bg_browsed.png";
                                                }
                                                var image = {
                                                    url: imageUrl,
                                                    scaledSize: new google.maps.Size(37, 35),
                                                    labelOrigin: new google.maps.Point(18,18)
                                                };
                                            }
                                            // ------------------------------------------------------------------

                                            // ------------------------------------------------------------------
                                            // add data to item object
                                            // ------------------------------------------------------------------
                                            item.icon = image;
                                            item.label = markerLabel;
                                            item.section_id = String(item.section_id);
                                            item.title =  String(item.name);
                                            // ------------------------------------------------------------------
                                        });
                                    } else {
                                        vm.markedAreas = [];
                                    }
                                }
                                // ------------------------------------------------------------------
                                // if there is no data from server, empty array of the displayed area
                                // ------------------------------------------------------------------
                                else {
                                    vm.markedAreas = [];
                                }
                                // ------------------------------------------------------------------
                                // Set loading false
                                // ------------------------------------------------------------------
                                vm.$store.commit('setLoading', false);
                            },
                            // ------------------------------------------------------------------
                            // update filters
                            // ------------------------------------------------------------------
                            updateFilters: function(value) {
                                var vm = this;

                                if (value) {
                                    vm.getMarker(value);
                                } else {
                                    vm.getMarker();
                                }
                            },
                            // ------------------------------------------------------------------
                            // marker on click
                            // ------------------------------------------------------------------
                            markerClick: function(marker) {
                                // --------------------------------------------------------------
                                var vm = this;
                                // --------------------------------------------------------------
                                // property list URL
                                // --------------------------------------------------------------
                                const propertyUrl = @json(route('frontend.property.list'));
                                // --------------------------------------------------------------
                                // marker location prefecture + city + town
                                // --------------------------------------------------------------
                                const location = `&location=${marker.town.city.prefecture.name}${marker.town.city.name}${marker.town.name}`;
                                // --------------------------------------------------------------
                                // Search Condition
                                // --------------------------------------------------------------
                                const justLand = vm.filters.justLand;
                                const newHouse = vm.filters.newHouse;
                                const secondHouse = vm.filters.secondHouse;
                                const minPrice = Number(vm.filters.minimum_price);
                                const maxPrice = Number(vm.filters.maximum_price);
                                const minLandArea = Number(vm.filters.minimum_land_area);
                                const maxLandArea = Number(vm.filters.maximum_land_area);
                                const minHousePrice = Number(vm.filters.house_price_minimum);
                                const maxHousePrice = Number(vm.filters.house_price_maximum);
                                const minHouseLandArea = Number(vm.filters.house_surface_area_minimum);
                                const maxHouseLandArea = Number(vm.filters.house_surface_area_maximum);
                                const maxBuildingAge = Number(vm.filters.max_building_age);
                                // --------------------------------------------------------------
                                // search condition for C11
                                // --------------------------------------------------------------
                                var searchCondition = null;
                                searchCondition = `?minimum_price=${minPrice}&maximum_price=${maxPrice}&minimum_land_area=${minLandArea}&maximum_land_area=${maxLandArea}&house_price_minimum=${minHousePrice}&house_price_maximum=${maxHousePrice}&house_surface_area_minimum=${minHouseLandArea}&house_surface_area_maximum=${maxHouseLandArea}&justLand=${justLand}&newHouse=${newHouse}&secondHouse=${secondHouse}&max_building_age=${maxBuildingAge}`;
                                // --------------------------------------------------------------
                                // construct URL with location and search condition as query string
                                // --------------------------------------------------------------
                                const url = `${propertyUrl}${searchCondition}${location}`;
                                // --------------------------------------------------------------
                                localStorage.setItem('mapQueryParams', new URLSearchParams(vm.filters).toString());
                                window.location.href = url;
                            },
                        },
                        // ------------------------------------------------------------------
                        // Watchers
                        // ------------------------------------------------------------------
                        watch: {
                            // --------------------------------------------------------------
                            // Watch the route changes
                            // This will run everytime the route is changing
                            // It runs immediately after page load
                            // --------------------------------------------------------------
                            $route: {
                                immediate: true,
                                handler: function(route) {
                                    var vm = this;
                                    // ------------------------------------------------------
                                    // Map the query object to parse "false" and "true" values
                                    // ------------------------------------------------------
                                    var query = io.mapValues( route.query, function( value ){
                                        value = io.trim( io.lowerCase( value ));
                                        if( 'false' == value ) return false;
                                        if( 'true' == value ) return true;
                                        return value;
                                    });
                                    // ------------------------------------------------------------------
                                    // check if route has query
                                    // ------------------------------------------------------------------
                                    if (io.isEmpty(query)) return;
                                    // ------------------------------------------------------------------
                                    // call update filters method, to update customer newest search history
                                    // ------------------------------------------------------------------
                                    else {
                                        vm.filters.justLand = query.justLand;
                                        vm.filters.newHouse = query.newHouse;
                                        vm.filters.secondHouse = query.secondHouse;
                                        vm.updateFilters();
                                    }
                                }
                            },
                        },
                        // ------------------------------------------------------------------
                        // Created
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
                            if(serverData) {
                                // データを加工して新しいプロパティを追加
                                vm.listPropertyType.customerDesiredAreas = serverData.map(area => ({ ...area, checked: true }));
                            }
                        },
                    };
                }(jQuery, _, document, window));
            @endminify
        </script>
    @endpush
@endsection