@extends('frontend._base.vueform')
@section('title', $title)
@section('description', '')
@section('form-content')
<div class="section-form-start">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-10 mx-auto">
                <div class="content">
                    <form class="form form-start" data-parsley>
                        {{-- -------------------------------- --}}
                        {{-- MULTIPLE SELET START --}}
                        {{-- -------------------------------- --}}
                        <div class="form-group">
                            <label class="label-input">
                                <i class="fas fa-square-full mr-3 text-red"></i>
                                <span>物件種別</span>
                            </label>
                            <div class="row align-items-center" v-if="validatePropertyType">
                                <label class="col parsley-required text-danger">@lang('label.select_one_property_warning')</label>
                            </div>
                            <div class="row align-items-center" v-if="validatePropertyCombi">
                                <label class="col parsley-required text-danger">@lang('label.invalid_property_combination')</label>
                            </div>
                            <div class="row align-items-center">
                                <div class="col">
                                    <div class="form-group">
                                        <label class="checkmark-custom">
                                            土地
                                            <input type="checkbox" name="justLand" v-model="justLand" class="checkbox" @change="checkValidCheckbox('justLand')" />
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <!--<input-check-box v-model="justLand" name="justLand" label="土地"></input-check-box>-->
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="checkmark-custom">
                                            新築建売
                                            <input type="checkbox" name="newHouse" v-model="newHouse" class="checkbox" @change="checkValidCheckbox('newHouse')" />
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <!--<input-check-box v-model="newHouse" name="newHouse"  label="新築建売"></input-check-box>-->
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label class="checkmark-custom">
                                            中古住宅
                                            <input type="checkbox" name="secondHouse" v-model="secondHouse" class="checkbox" @change="checkValidCheckbox('secondHouse')" />
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <!--<input-check-box v-model="secondHouse" name="secondHouse"  label="中古住宅"></input-check-box>-->
                                </div>
                            </div>
                        </div>
                        {{-- -------------------------------- --}}
                        {{-- MULTIPLE SELET END --}}
                        {{-- -------------------------------- --}}
                        {{-- -------------------------------- --}}
                        {{-- AREA FAVORITE START --}}
                        {{-- -------------------------------- --}}
                        <div class="form-group mb-50">
                            <label class="label-input">
                                <img src="{{ asset('frontend/assets/images/icons/icon_fav_area.png') }}" alt="icon_fav_area" class="img-icon-label">
                                <span>希望エリア</span>
                            </label>
                            <div class="row" v-if="customerArea.length > 0">
                                <div class="col-12 col-md-6 col-lg-4 mb-2" v-for="(data,index) in customerArea">
                                    <label class="radio-custom">
                                        @{{data.city.prefecture.name}}@{{data.city.name}}@{{data.city_areas != null ? data.city_areas.display_name :"" }}
                                        <input type="radio" name="customerDesiredAreas" id="customerDesiredAreas" @click="getValue(index)" :value="data.id" required　 data-parsley-errors-container="#favarit_area_list" data-parsley-error-message="エリアを選択してください。" :checked="data.default">
                                        <span class="label-radio"></span>
                                    </label>
                                </div>
                                <div class="row col-12">
                                    <div id="favarit_area_list" class="col-12"></div>
                                </div>
                            </div>
                            <div class="row" v-else>
                                <div class="col-12 col-md-12 col-lg-12">
                                    <label>お気に入り登録しているエリアはありません。</label>
                                </div>
                            </div>
                        </div>
                        {{-- -------------------------------- --}}
                        {{-- AREA FAVORITE END --}}
                        {{-- -------------------------------- --}}
                        <div class="form-group mb-50">
                            <label class="label-input">
                                <img src="{{ asset('frontend/assets/images/icons/icon_budget.png') }}" alt="icon_budget" class="img-icon-label">
                                <span>予算</span>
                            </label>
                            <div class="row">
                                {{-- -------------------------------- --}}
                                {{-- MINIMUM TO MAXIMUM PRICE START --}}
                                {{-- -------------------------------- --}}
                                <div v-if="justLand" class="col-12 col-md-6 col-lg-6" :class="justLand && listCustomerPropertyType.length == 1 || newHouse || secondHouse ? 'pb-5 pb-md-0': ''">
                                    <label class="input-form">土地金額</label>
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <div class="select-required">
                                                <select name="minimum_price" id="minimum_price" v-model="customers.minimum_price" class="form-control" data-parsley-le="#maximum_price" data-parsley-trigger="input change" @input="trigger('#maximum_price')">
                                                    <option :value="0" :selected="!customers.minimum_price">下限なし</option>
                                                    <option v-for="( data, index ) in listConsiderAmount" :key="data.value" :value="data.value" :selected="customers.minimum_price === data.value">@{{ data.value }}万円</option>
                                                </select>
                                                <i class="fa fa-chevron-down"></i>
                                            </div>
                                        </div>
                                        <span>～</span>
                                        <div class="col">
                                            <div class="select-required">
                                                <select name="maximum_price" id="maximum_price" v-model="customers.maximum_price" class="form-control" data-parsley-ge="#minimum_price" data-parsley-trigger="input change" @input="trigger('#minimum_price')">
                                                    <option :value="0" :selected="!customers.maximum_price">上限なし</option>
                                                    <option v-for="( data, index ) in listConsiderAmount" :key="data.id" :value="data.value" :selected="customers.maximum_price == data.value">@{{ data.value }}万円</option>
                                                </select>
                                                <i class="fa fa-chevron-down"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- -------------------------------- --}}
                                {{-- MINIMUM TO MAXIMUM PRICE END --}}
                                {{-- -------------------------------- --}}
                                {{-- -------------------------------- --}}
                                {{-- MINIMUM TO MAXIMUM PRICE HOUSE START --}}
                                {{-- -------------------------------- --}}
                                <div v-if="newHouse || secondHouse" class="col-12 col-md-6 col-lg-6" :class="newHouse || secondHouse ? 'mb-md-0': 'pb-5'">
                                    <label class="input-form">新築建売・中古住宅金額</label>
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <select name="house_price_minimum" id="house_price_minimum" class="form-control" v-model="customers.house_price_minimum" data-parsley-le="#house_price_maximum" data-parsley-trigger="input change" @input="trigger('#house_price_maximum')">
                                                <option :value="0" :selected="!customers.house_price_minimum">下限なし</option>
                                                <option v-for="( data, index ) in listConsiderAmount" :key="data.id" :value="data.value" :selected="customers.house_price_minimum == data.value">@{{ data.value }}万円</option>
                                            </select>
                                            <i class="fa fa-chevron-down"></i>
                                        </div>
                                        <span>～</span>
                                        <div class="col">
                                            <select name="house_price_maximum" id="house_price_maximum" class="form-control" v-model="customers.house_price_maximum" data-parsley-ge="#house_price_minimum" data-parsley-trigger="input change" @input="trigger('#house_price_minimum')">
                                                <option :value="0" :selected="!customers.house_price_maximum">上限なし</option>
                                                <option v-for="( data, index ) in listConsiderAmount" :key="data.id" :value="data.value" :selected="customers.house_price_maximum == data.value">@{{ data.value }}万円</option>
                                            </select>
                                            <i class="fa fa-chevron-down"></i>
                                        </div>
                                    </div>
                                </div>
                                {{-- -------------------------------- --}}
                                {{-- MINIMUM TO MAXIMUM PRICE HOUSE END --}}
                                {{-- -------------------------------- --}}
                            </div>
                        </div>
                        <div class="form-group mb-5">
                            <label class="label-input">
                                <img src="{{ asset('frontend/assets/images/icons/icon_prooerty_size.png') }}" alt="icon_prooerty_size" class="img-icon-label">
                                <span>面積</span>
                            </label>
                            <div class="row">
                                {{-- -------------------------------- --}}
                                {{-- MINIMUM TO MAXIMUM LAND AREA START --}}
                                {{-- -------------------------------- --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <label class="input-form">土地面積</label>
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <select name="minimum_land_area" id="minimum_land_area" v-model="customers.minimum_land_area" class="form-control" data-parsley-le="#maximum_land_area" data-parsley-trigger="input change" @input="trigger('#maximum_land_area')">
                                                <option :value="0" :selected="!customers.minimum_land_area">下限なし</option>
                                                <option v-for="( data, index ) in listLandArea" :key="data.id" :value="data.value" :selected="customers.minimum_land_area == data.value">@{{ data.value }}坪</option>
                                            </select>
                                            <i class="fa fa-chevron-down"></i>
                                        </div>
                                        <span>～</span>
                                        <div class="col">
                                            <select name="maximum_land_area" id="maximum_land_area" v-model="customers.maximum_land_area" class="form-control" data-parsley-ge="#minimum_land_area" data-parsley-trigger="input change" @input="trigger('#minimum_land_area')">
                                                <option :value="0" :selected="!customers.maximum_land_area">上限なし</option>
                                                <option v-for="( data, index ) in listLandArea" :key="data.id" :value="data.value" :selected="customers.maximum_land_area == data.value">@{{ data.value }}坪</option>
                                            </select>
                                            <i class="fa fa-chevron-down"></i>
                                        </div>
                                    </div>
                                </div>
                                {{-- -------------------------------- --}}
                                {{-- MINIMUM TO MAXIMUM LAND AREA END --}}
                                {{-- -------------------------------- --}}
                                {{-- -------------------------------- --}}
                                {{-- MINIMUM TO MAXIMUM LAND AREA HOUSE START --}}
                                {{-- -------------------------------- --}}
                                <div v-if="newHouse || secondHouse" class="col-12 col-md-6 col-lg-6" :class="!justLand || newHouse || secondHouse ? 'pt-5 pt-md-0': ''">
                                    <label class="input-form">建物面積</label>
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <select name="house_surface_area_minimum" id="house_surface_area_minimum" class="form-control" v-model="customers.house_surface_area_minimum" data-parsley-le="#house_surface_area_maximum" data-parsley-trigger="input change" @input="trigger('#house_surface_area_maximum')">
                                                <option :value="0" :selected="!customers.house_surface_area_minimum">下限なし</option>
                                                <option v-for="( data, index ) in listLandArea" :key="data.id" :value="data.value" :selected="customers.house_surface_area_minimum == data.value">@{{ data.value }}坪</option>
                                            </select>
                                            <i class="fa fa-chevron-down"></i>
                                        </div>
                                        <span>～</span>
                                        <div class="col">
                                            <select name="house_surface_area_maximum" id="house_surface_area_maximum" class="form-control" v-model="customers.house_surface_area_maximum" data-parsley-ge="#house_surface_area_minimum" data-parsley-trigger="input change" @input="trigger('#house_surface_area_minimum')">
                                                <option :value="0" :selected="!customers.house_surface_area_maximum">上限なし</option>
                                                <option v-for="( data, index ) in listLandArea" :key="data.id" :value="data.value" :selected="customers.house_surface_area_maximum == data.value">@{{ data.value }}坪</option>
                                            </select>
                                            <i class="fa fa-chevron-down"></i>
                                        </div>
                                    </div>
                                </div>
                                {{-- -------------------------------- --}}
                                {{-- MINIMUM TO MAXIMUM LAND AREA HOUSE END --}}
                                {{-- -------------------------------- --}}
                            </div>
                        </div>
                        <!-- ----------------------------- -->
                        <!-- DATEBUILTMAP -->
                        <!-- ----------------------------- -->
                        {{-- <date-built-map :customer="customers" v-model="customers.max_building_age" v-if="secondHouse"></date-built-map> --}}
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary-round btn-max-320">
                                    <span>物件を表示する</span>
                                </button>
                            </div>
                            <div class="col-12 d-flex justify-content-center pt-2">
                                <p class="text-red">※選択した検索条件は、My設定に反映されます。</p>
                            </div>
                            <div class="col-12 d-flex justify-content-center">
                                <a href="{{ route('frontend.search_settings') }}" class="link-with-icon-play">
                                    <i class="fa fa-caret-right"></i>
                                    <span>MY設定を変更する</span>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('vue-scripts')
<!-- Frontend components - Start -->
@include('frontend.vue.date-built-map.import')
<!-- Frontend components - End -->
<script>
    @minify
        (function ($, io, document, window, undefined) {
            window.queue = {};
            router = {
                mode: 'history',
                routes: [{
                    name: 'index',
                    path: '/customer_start',
                    component: {
                        template: '<div/>'
                    }
                }],
            };
            store = {
                state: function () {
                    var state = {
                        status: {
                            mounted: false,
                            loading: false
                        },
                        preset: {
                            api: {
                                map: @json(route('frontend.map')),
                                store: @json(route('frontend.map.store')),
                            },
                        },
                        result: null
                    };
                    return state;
                },
                mutations: {
                    setLoading: function (state, loading) {
                        if (io.isUndefined(loading)) loading = true;
                        Vue.set(state.status, 'loading', !!loading);
                    },
                    setMounted: function (state, mounted) {
                        if (io.isUndefined(mounted)) mounted = true;
                        Vue.set(state.status, 'mounted', !!mounted);
                    },
                }
            };
            mixin = {
                data: function () {
                    return {
                        customerDesiredAreas: @json($desiredArea),
                        considerAmount: @json($considerAmount),
                        landArea: @json($landArea),
                        customer: @json($customerDetail),
                        customerDesired: [],
                        propertyType: @json($propertyType),
                        justLand: false,
                        newHouse: false,
                        secondHouse: false,
                        customerPropertyType: @json($customerPropertyType),
                        listCustomerPropertyType: [],
                        validatePropertyType: false,
                        validatePropertyCombi: false,
                    }
                },
                created: function () {
                    var vm = this;
                    vm.customerArea.forEach(function (key) {
                        if (key.default == true) {
                            vm.customerDesired = key.id;
                        }
                    });
                    vm.customerPropertyType.forEach(function (key) {
                        if (key.property_types_id) {
                            vm.listCustomerPropertyType.push(key.property_types_id);
                        }
                        if (key.property_types_id == 1) {
                            vm.justLand = true;
                        }
                        if (key.property_types_id == 2) {
                            vm.newHouse = true;
                        }
                        if (key.property_types_id == 3) {
                            vm.secondHouse = true;
                        }
                    });
                    if (localStorage.getItem('justLand')) {
                        vm.justLand = true;
                    }
                    if (localStorage.getItem('newHouse')) {
                        vm.newHouse = true;
                    }
                    if (localStorage.getItem('secondHouse')) {
                        vm.secondHouse = true;
                    }

                    vm.checkValidCheckbox();
                },
                mounted: function () {
                    this.$store.commit('setMounted', true);
                    $(document).trigger('vue-loaded', this);
                },
                computed: {
                    customers: function () {
                        return this.customer
                    },
                    customerArea: function () {
                        return this.customerDesiredAreas
                    },
                    listConsiderAmount() {
                        var amount = this.considerAmount;
                        return amount.map(elem => ({
                            id: elem.id,
                            value: Vue.filter('toMan')(elem.value),
                        }));
                    },
                    listLandArea() {
                        var areas = this.landArea;
                        return areas.map(elem => ({
                            id: elem.id,
                            value: Vue.filter('numeral')(Vue.filter('toTsubo')(elem.value), '0,0'),
                        }));
                    },
                    isLoading: function () {
                        return this.$store.state.status.loading
                    },
                    isMounted: function () {
                        return this.$store.state.status.mounted
                    },
                },
                methods: {
                    // ==========================================
                    // GET VALUE
                    // ==========================================
                    getValue: function (index) {
                        var vm = this;
                        vm.customerDesired = vm.customerArea[index].id;
                    },
                    // ==========================================
                    // Trigger input-event on the target element
                    // ==========================================
                    trigger: function (target) {
                        $(target).trigger('input');
                    },

                    checkValidCheckbox: function (str) {

                        var vm = this;


                        if (vm.justLand !== true && vm.newHouse !== true && vm.secondHouse !== true) {
                            vm.validatePropertyType = true;
                        } else {
                            vm.validatePropertyType = false;
                        }
                        if ((vm.justLand === true) && (vm.newHouse === true || vm.secondHouse === true)) {
                            vm.validatePropertyCombi = true;
                        } else {
                            vm.validatePropertyCombi = false;
                        }

                    }
                },
                watch: {
                    listCustomerPropertyType: {
                        handler(val) {
                            var vm = this;
                            const justLand = val.some(el => el == 1);
                            const newHouse = val.some(el => el == 2);
                            const secondHouse = val.some(el => el == 3);
                            if (!justLand) vm.justLand = false;
                            else vm.justLand = true;
                            if (!newHouse) vm.newHouse = false;
                            else vm.newHouse = true;
                            if (!secondHouse) vm.secondHouse = false;
                            else vm.secondHouse = true;
                        },
                        deep: true,
                    },
                }
            };

            $(document).on('vue-loaded', function (event, vm) {
                var $window = $(window);
                var $form = $('form[data-parsley]');
                var form = $form.parsley();
                var queue = window.queue;
                var store = vm.$store;

                form.on('form:validated', function () {
                    var validForm = form.isValid();

                    if (vm.justLand !== true && vm.newHouse !== true && vm.secondHouse !== true) {
                        validForm = false; // if no checkbox chossen make validation false
                        vm.validatePropertyType = true;
                    }
                    if (vm.justLand === true && (vm.newHouse === true || vm.secondHouse === true)) {
                        validForm = false; // if no checkbox chossen make validation false
                        vm.validatePropertyCombi = true;
                    }
                    if (validForm == false) navigateValidation(validForm);
                    else {
                        var state = vm.$store.state;
                        vm.$store.commit('setLoading', true);
                        var url = io.get(state.preset, 'api.store');
                        var urlMap = io.get(state.preset, 'api.map');
                        var propertyType = [];
                        if (vm.justLand == true) {
                            propertyType.push(1);
                            localStorage.setItem('justLand', 1);
                        } else {
                            localStorage.removeItem('justLand');
                        }
                        if (vm.newHouse == true) {
                            propertyType.push(2);
                            localStorage.setItem('newHouse', 2);
                        } else {
                            localStorage.removeItem('newHouse');
                        }
                        if (vm.secondHouse == true) {
                            propertyType.push(3);
                            localStorage.setItem('secondHouse', 3);
                        } else {
                            localStorage.removeItem('secondHouse');
                        }
                        const data = {
                            customer_desired_areas: vm.customerDesired,
                            minimum_price: vm.customers.minimum_price,
                            maximum_price: vm.customers.maximum_price,
                            minimum_land_area: vm.customers.minimum_land_area,
                            maximum_land_area: vm.customers.maximum_land_area,
                            house_price_minimum: vm.customers.house_price_minimum,
                            house_price_maximum: vm.customers.house_price_maximum,
                            house_surface_area_maximum: vm.customers.house_surface_area_maximum,
                            house_surface_area_minimum: vm.customers.house_surface_area_minimum,
                            customer_property_types: propertyType,
                            // max_building_age: vm.customers.max_building_age,
                        };
                        var request = axios.post(url, data);
                        request.then(function (response) {
                            if (response.data.status == 'success') {
                                window.location.href = urlMap;
                            } else {
                                var message = '@lang('
                                label.FAILED_UPDATE_MESSAGE ')';
                                vm.$toasted.show(message, {
                                    type: 'error'
                                });
                            }
                        });
                        // Handle other response
                        request.catch(function (e) {
                            console.log(e)
                        });
                        request.finally(function () {
                            vm.$store.commit('setLoading', false)
                        });
                    }
                }).on('form:submit', function () {
                    return false
                });
            });
        }(jQuery, _, document, window));
    @endminify

</script>
@endpush


@push('css')
<style>
    #parsley-id-multiple-customer-desired-areas>li {
        font-size: 15px;
        color: red;
    }

</style>
@endpush
