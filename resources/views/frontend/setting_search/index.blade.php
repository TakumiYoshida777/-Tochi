@extends('frontend._base.vueform')
@section('title', $title)
@section('description', '')
@section('form-content')

<div class="section-setting">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-10 mx-auto">
                <div class="content">
                    <div class="content-header">
                        <h2 class="title title-pages">
                            <img src="{{ asset('frontend/assets/images/icons/icon_my_setting.png') }}" alt="icon_my_setting" class="icon-title">
                            <span class="text-title">My設定</span>
                        </h2>
                    </div>
                    <div class="content-body">
                        <div class="form-setting">
                            <div class="row">
                                <div class="col-12">
                                    <p class="label-form">物件種別</p>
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
                                                    <input type="checkbox" name="justLand" v-model="justLand" class="checkbox" form="form-setting-customer" @change="checkValidCheckbox('justLand')" />
                                                    <span class="checkmark"></span>
                                                </label>
                                            </div>
                                            <!--<input-check-box v-model="justLand" name="justLand" label="土地"></input-check-box>-->
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label class="checkmark-custom">
                                                    新築建売
                                                    <input type="checkbox" name="newHouse" v-model="newHouse" class="checkbox" form="form-setting-customer" @change="checkValidCheckbox('newHouse')" />
                                                    <span class="checkmark"></span>
                                                </label>
                                            </div>
                                            <!--<input-check-box v-model="newHouse" name="newHouse"  label="新築建売"></input-check-box>-->
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label class="checkmark-custom">
                                                    中古住宅
                                                    <input type="checkbox" name="secondHouse" v-model="secondHouse" class="checkbox" form="form-setting-customer" @change="checkValidCheckbox('secondHouse')" />
                                                    <span class="checkmark"></span>
                                                </label>
                                            </div>
                                            <!--<input-check-box v-model="secondHouse" name="secondHouse"  label="中古住宅"></input-check-box>-->
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <p class="label-form">希望エリア</p>
                                    <p class="note">赤い旗マークのエリアがトチサーチの初期表示位置となります。指定するにはエリアをクリック/タップしてください。</p>
                                    <div class="row">
                                        <div class="col-12 col-lg-6 input-flag" v-for="(data,index) in customerArea">
                                            <div class="form-group">
                                                <a href="javascript:void(0)" class="form-label-flag" @click="addFavorite(index)" v-if="data.default">
                                                    <i class="icon-flag fas fa-flag text-red fs-24"></i>
                                                    <p type="text" class="form-control">@{{data.city.prefecture.name}}@{{data.city.name}}@{{data.city_areas != null ? data.city_areas.display_name :"" }}</p>
                                                </a>
                                                <a href="javascript:void(0)" class="form-label-flag" @click="addFavorite(index)" v-else>
                                                    <i class="icon-flag fas fa-flag text-muted fs-24"></i>
                                                    <p type="text" class="form-control">@{{data.city.prefecture.name}}@{{data.city.name}}@{{data.city_areas != null  ? data.city_areas.display_name :"" }}</p>
                                                </a>
                                                <a v-if="!data.default" href="javascript:void(0)" class="btn-minus" v-on:click="remove(index)">
                                                    <i class="icon-flag fas fa-minus-circle fs-24 text-muted"></i>
                                                </a>
                                                <a v-else class="btn-minus">
                                                    <span style="width: 24px" class="d-block"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="content-area-fav">
                                                <div class="label-with-icon">
                                                    <img src="{{ asset('frontend/assets/images/icons/icon_add_fav_area.png') }}" alt="icon-plus">
                                                    <p class="text-label">希望エリア(宮城県内)を追加する</p>
                                                </div>
                                                <div class="form-area-fav">
                                                    <form class="form-setting" data-parsley>
                                                        <div class="row">
                                                            <div class="col-12 col-md mb-3 mb-lg-0 hide">
                                                                <div class="select-required">
                                                                    <select name="prefectures" class="form-control" v-model="valuePrefecture" required data-parsley-required-message="未選択の項目があります。" disabled>
                                                                        <option value="" :selected="valuePrefecture">宮城県</option>
                                                                        <option v-for="(data,index) in prefectures" :key="data.id" :value="data.id">@{{data.name}}</option>
                                                                    </select>
                                                                    <i class="fa fa-chevron-down"></i>
                                                                </div>
                                                            </div>

                                                            <div class="col-12 col-md mb-3 mb-lg-0">
                                                                <div class="select-required">
                                                                    <select name="prefecture_area" class="form-control" v-model="value.valuePrefectureArea" required data-parsley-required-message="未選択の項目があります。" v-if="!isLoadingPrefectureArea">
                                                                        <option value="" class="d-none">選択してください</option>
                                                                        <option v-for="(data,index) in prefecture_area" :key="data.id" :value="data.id">@{{data.display_name}}</option>
                                                                    </select>
                                                                    <p class="form-control text-center" style="padding: 0.75rem 1rem;height: auto;" v-if="isLoadingPrefectureArea">
                                                                        <span class="innerset">
                                                                            <span class="interface">
                                                                                <i class="fal fa-spin fa-cog fs-24"></i>
                                                                            </span>
                                                                        </span>
                                                                    </p>
                                                                    <i class="fa fa-chevron-down"></i>
                                                                </div>
                                                                <div class="mb-lg-4"></div>
                                                            </div>

                                                            <div class="col-12 col-md mb-3 mb-lg-0">
                                                                <div class="select-required">
                                                                    <select name="city" class="form-control" v-model="value.valueCity" :disabled="!value.valuePrefectureArea" required data-parsley-required-message="未選択の項目があります。" v-if="!isLoadingCity">
                                                                        <option v-if="value.valuePrefectureArea" value="" class="d-none">選択してください</option>
                                                                        <optgroup v-for="(data,index) in city" v-if="data.cities.length > 0" :label="data.group_character">
                                                                            <option v-for="(data_city,index) in data.cities" :value="data_city.id">@{{data_city.name}}</option>
                                                                        </optgroup>
                                                                    </select>
                                                                    <p class="form-control text-center" style="padding: 0.75rem 1rem;height: auto;" v-if="isLoadingCity">
                                                                        <span class="innerset">
                                                                            <span class="interface">
                                                                                <i class="fal fa-spin fa-cog fs-24"></i>
                                                                            </span>
                                                                        </span>
                                                                    </p>
                                                                    <i class="fa fa-chevron-down"></i>
                                                                </div>
                                                                <div class="mb-lg-4"></div>
                                                            </div>
                                                            {{-- <div class="col-12 col-md mb-5 mb-lg-0">
                                                                <div class="select-required"> --}}
                                                            {{-- <select :multiple="value.valueCity ? true : false " name="town" class="form-control pr-0" v-model="value.valueCitiesArea" :disabled="!value.valueCity || !value.valuePrefectureArea" v-if="!isLoadingCitiesArea"  data-parsley-required-message="未選択の項目があります。">
                                                                        <option v-if="value.valuePrefectureArea" value="" class="d-none">選択してください</option>
                                                                        <optgroup v-for="(data,index) in town" v-if="data.cities_areas.length > 0" :label="data.group_character">
                                                                            <option v-for="(data_cities,index) in data.cities_areas" :value="data_cities.id">@{{data_cities.display_name}}</option>
                                                            </optgroup>
                                                            </select> --}}

                                                            {{-- <v-select multiple v-model="value.valueCitiesArea" :options="town" label="cities_areas.display_name" /> --}}
                                                            {{-- <p class="form-control text-center" style="padding: 0.75rem 1rem;height: auto;" v-if="isLoadingCitiesArea">
                                                                        <span class="innerset">
                                                                            <span class="interface">
                                                                                <i class="fal fa-spin fa-cog fs-24"></i>
                                                                            </span>
                                                                        </span>
                                                                    </p>
                                                                    <i class="fa fa-chevron-down"></i>
                                                                </div>
                                                            </div> --}}
                                                        </div>
                                                        <div class="row parent" v-if="town.length > 0">
                                                            <div class="col-12">
                                                                <p class="label-form">
                                                                    <a href="javaScript:void(0);" class="link checkAll" @click="checkAll">すべての地域を選択</a>
                                                                    <a href="javaScript:void(0);" class="link uncheckAll" @click="uncheckAll">すべての地域を解除</a>
                                                                </p>
                                                            </div>
                                                            <div class="col-12 parent" v-for="(area,index) in town" :key="index">
                                                                <p class="label-form check-flex" v-if="area.cities_areas.length > 0">
                                                                    @{{area.group_character}}
                                                                    <a href="javaScript:void(0);" class="link checkAll area" @click="checkAllInArea(index)">すべて選択</a>
                                                                    <a href="javaScript:void(0);" class="link uncheckAll area" @click="uncheckAllInArea(index)">すべて解除</a>
                                                                </p>
                                                                <div class="form-group row" v-if="area.cities_areas.length > 0">

                                                                    <div class="col-lg-2 col-6" v-for="(data_cities,index) in area.cities_areas" :key="index">
                                                                        <label class="checkmark-custom">
                                                                            @{{data_cities.display_name}}
                                                                            <input type="checkbox" :value="data_cities.id" :id="data_cities.id" v-model="value.valueCitiesArea" class="checkbox" />
                                                                            <span class="checkmark"></span>
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-6 col-lg-4 mx-auto px-lg-0 pt-3 pt-lg-4">
                                                                <button-action v-model="isLoading" type="submit" label="追加する"></button-action>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <form id="form-setting-customer" class="form-setting-customer" data-parsley-customer>
                                        <div class="row mt-4">
                                            <div v-if="justLand" class="col-12 col-lg-6 mb-5">
                                                <div class="content-land">
                                                    <p class="label-form">土地金額</p>
                                                    <div class="row">
                                                        <div class="col-12 d-flex align-items-center px-0">
                                                            <div class="col">
                                                                <div class="select-required">
                                                                    <select name="minimum_price" id="minimum_price" v-model="customers.minimum_price" class="form-control" data-parsley-le="#maximum_price" data-parsley-trigger="input change" @input="trigger('#maximum_price')">
                                                                        <option :value="0" :selected="!customers.minimum_price">下限なし</option>
                                                                        <option v-for="( data, index ) in listConsiderAmount" :key="data.value" :value="data.value" :selected="customers.minimum_price == data.value">@{{ data.value }}万円</option>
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
                                                </div>
                                            </div>
                                            <div v-if="newHouse || secondHouse" class="col-12 col-lg-6 mb-5">
                                                <div class="content-land">
                                                    <p class="label-form">新築建売・中古住宅金額</p>
                                                    <div class="row">
                                                        <div class="col-12 d-flex align-items-center px-0">
                                                            <div class="col">
                                                                <select name="house_price_minimum" id="house_price_minimum" v-model="customers.house_price_minimum" class="form-control" data-parsley-le="#house_price_maximum" data-parsley-trigger="input change" @input="trigger('#house_price_maximum')">
                                                                    <option :value="0" :selected="!customers.house_price_minimum">下限なし</option>
                                                                    <option v-for="( data, index ) in listConsiderAmount" :key="data.id" :value="data.value" :selected="customers.house_price_minimum == data.value">@{{ data.value }}万円</option>
                                                                </select>
                                                                <i class="fa fa-chevron-down"></i>
                                                            </div>
                                                            <span>～</span>
                                                            <div class="col">
                                                                <select name="house_price_maximum" id="house_price_maximum" v-model="customers.house_price_maximum" class="form-control" data-parsley-ge="#house_price_minimum" data-parsley-trigger="input change" @input="trigger('#house_price_minimum')">
                                                                    <option :value="0" :selected="!customers.house_price_maximum">上限なし</option>
                                                                    <option v-for="( data, index ) in listConsiderAmount" :key="data.id" :value="data.value" :selected="customers.house_price_maximum == data.value">@{{ data.value }}万円</option>
                                                                </select>
                                                                <i class="fa fa-chevron-down"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-6 mb-5">
                                                <div class="content-land">
                                                    <p class="label-form">土地面積</p>
                                                    <div class="row">
                                                        <div class="col-12 d-flex align-items-center px-0">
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
                                                </div>
                                            </div>
                                            <div v-if="newHouse || secondHouse" class="col-12 col-lg-6 mb-5">
                                                <div class="content-land">
                                                    <p class="label-form">建物面積</p>
                                                    <div class="row">
                                                        <div class="col-12 d-flex align-items-center px-0">
                                                            <div class="col">
                                                                <select name="house_surface_area_minimum" id="house_surface_area_minimum" v-model="customers.house_surface_area_minimum" class="form-control" data-parsley-le="#house_surface_area_maximum" data-parsley-trigger="input change" @input="trigger('#house_surface_area_maximum')">
                                                                    <option :value="0" :selected="!customers.house_surface_area_minimum">下限なし</option>
                                                                    <option v-for="( data, index ) in listLandArea" :key="data.id" :value="data.value" :selected="customers.house_surface_area_minimum == data.value">@{{ data.value }}坪</option>
                                                                </select>
                                                                <i class="fa fa-chevron-down"></i>
                                                            </div>
                                                            <span>～</span>
                                                            <div class="col">
                                                                <select name="house_surface_area_maximum" id="house_surface_area_maximum" v-model="customers.house_surface_area_maximum" class="form-control" data-parsley-ge="#house_surface_area_minimum" data-parsley-trigger="input change" @input="trigger('#house_surface_area_minimum')">
                                                                    <option :value="0" :selected="!customers.house_surface_area_maximum">上限なし</option>
                                                                    <option v-for="( data, index ) in listLandArea" :key="data.id" :value="data.value" :selected="customers.house_surface_area_maximum == data.value">@{{ data.value }}坪</option>
                                                                </select>
                                                                <i class="fa fa-chevron-down"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- ----------------------------- -->
                                            <!-- DATEBUILTMAP -->
                                            <!-- ----------------------------- -->
                                            <div v-if="secondHouse" class="col-12">
                                                <date-built-map :customer="customers" v-model="customers.max_building_age"></date-built-map>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-11 col-lg-4 mx-auto mt-48 px-lg-0">
                                                <button-action v-model="isLoadingCustomer" type="submit" label="上記の内容で保存する"></button-action>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" href="{{ asset( 'plugins/icheck-bootstrap/icheck-bootstrap.min.css' )}}">
<style>
    .note {
        padding-bottom: 1rem;
    }

    .checkAll,
    .uncheckAll {
        display: inline-block;
        font-weight: 400;
        text-decoration: underline;
    }

    .check-flex {
        display: flex;
        align-items: flex-end;
    }

    .checkAll.area,
    .uncheckAll.area {
        font-size: 90% !important;
    }

    .checkAll.area {
        margin-left: auto;
    }

    .uncheckAll {
        margin-left: 8px;
    }

    .hide {
        display: none;
    }

</style>
@endpush

@push('vue-scripts')
<!-- Frontend components - Start -->
@include('frontend.vue.button-action.import')
@include('frontend.vue.date-built-map.import')
@include('frontend.vue.input-checkbox.import')
<!-- Frontend components - End -->
<script>
    @minify
        (function ($, io, document, window, undefined) {
            window.queue = {};
            router = {
                mode: 'history',
                routes: [{
                    name: 'index',
                    path: '/search_settings',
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
                            loading: false,
                            mountedCustomer: false,
                            loadingCustomer: false,
                        },
                        cancellation: {
                            loading: false
                        },
                        preset: {
                            api: {
                                prefecture: @json(route('api.location.prefecture')),
                                prefecture_areas: @json(route('api.location.prefecture_areas')),
                                prefecture_area: @json(route('api.location.prefecture_area')),
                                city: @json(route('api.location.city')),
                                town: @json(route('api.location.town')),
                                cities_areas: @json(route('api.location.cities_areas')),
                                store: @json(route('frontend.search_settings.store')),
                                customer: @json(route('frontend.search_settings.customer')),
                            },
                        },
                        customerPropertyType: @json($customerPropertyType),
                        propertyType: @json($propertyType),
                        result: null,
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
                    setLoadingCustomer: function (state, loadingCustomer) {
                        if (io.isUndefined(loadingCustomer)) loadingCustomer = true;
                        Vue.set(state.status, 'loadingCustomer', !!loadingCustomer);
                    },
                    setMountedCustomer: function (state, mountedCustomer) {
                        if (io.isUndefined(mountedCustomer)) mountedCustomer = true;
                        Vue.set(state.status, 'mountedCustomer', !!mountedCustomer);
                    },
                }
            };
            mixin = {
                data: function () {
                    return {
                        customerDesiredAreas: @json($customerDesiredAreas),
                        considerAmount: @json($considerAmount),
                        landArea: @json($landArea),
                        customer: @json($customer),
                        isLoadingCity: false,
                        isLoadingCitiesArea: false,
                        isLoadingPrefectureArea: false,
                        isMethodCalled: false,
                        prefectures: [],
                        prefecture_area: [],
                        isAllShow: [],
                        valuePrefecture: 4,
                        city: [],
                        town: [],
                        value: {
                            valuePrefectureArea: '',
                            valueCity: '',
                            valueCitiesArea: [],
                        },
                        idDesired: [],
                        listCustomerPropertyType: [],
                        justLand: false,
                        newHouse: false,
                        secondHouse: false,
                        validatePropertyType: false,
                        validatePropertyCombi: false,
                    }
                },
                created: function () {
                    if (this.$store.state.preset.api.prefecture) {
                        var vm = this;
                        var request = axios.post(this.$store.state.preset.api.prefecture);
                        request.then(function (response) {
                            var status = io.get(response, 'status');
                            var prefectures = io.get(response, 'data');
                            if (200 === status && prefectures.length) {
                                vm.prefectures.length = 0;
                                io.each(prefectures, function (prefecture) {
                                    vm.prefectures.push(prefecture);
                                })
                            }
                        });
                    };

                    this.$store.state.customerPropertyType.forEach(function (key) {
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
                    this.$store.commit('setMountedCustomer', true);
                    $(document).trigger('vue-loaded', this);
                    this.loadCity(4);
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
                    isLoadingCustomer: function () {
                        return this.$store.state.status.loadingCustomer
                    },
                    isMountedCustomer: function () {
                        return this.$store.state.status.mountedCustomer
                    },
                    propertyTypeOptions: function () {
                        return io.get(this.$store.state, 'propertyType')
                    },
                },
                methods: {
                    addFavorite: function (index) {
                        if (this.customerDesiredAreas[index].default) {
                            return;
                        }

                        for (var i = 0; i < this.customerDesiredAreas.length; i++) {
                            this.customerDesiredAreas[i].default = false;
                            if (i == index) {
                                this.customerDesiredAreas[i].default = true;
                            }
                        }
                    },
                    remove: function (index) {
                        vm = this;
                        if (vm.customerArea[index].default) {
                            return;
                        }
                        if (!confirm("希望エリアを削除しますか？")) {
                            return;
                        }

                        var arr = vm.customerDesiredAreas;
                        const filteredItems = arr.slice(0, index).concat(arr.slice(index + 1, arr.length));
                        vm.idDesired.push(vm.customerArea[index].id);
                        vm.customerDesiredAreas = filteredItems;
                    },
                    loadCity: function (prefecture_id) {
                        var vm = this;
                        if (!prefecture_id) {
                            vm.value.valueCity = '';
                            vm.value.valueCitiesArea = [];
                            vm.isLoadingCity = false;
                            vm.isLoadingCitiesArea = false;
                        } else {
                            if (this.$store.state.preset.api.prefecture && prefecture_id) {
                                vm.isLoadingPrefectureArea = true;
                                var request = axios.post(this.$store.state.preset.api.prefecture_areas, {
                                    id: prefecture_id
                                });
                                request.then(function (response) {
                                    var status = io.get(response, 'status');
                                    var options = io.get(response, 'data');
                                    if (200 === status && options.length) {
                                        vm.prefecture_area = options;
                                    }
                                });
                                request.finally(function () {
                                    vm.isLoadingPrefectureArea = false;
                                });
                            }
                        }
                    },

                    // Trigger input-event on the target element
                    trigger: function (target) {
                        $(target).trigger('input');
                    },

                    // エリア内のすべてのチェックボックスにチェックを入れるメソッド
                    checkAll() {
                        // すべての都市のIDを取得
                        const allCitiesIds = this.town.flatMap(area => area.cities_areas.map(city => city.id));

                        // 重複を避けて新しい項目を追加
                        this.value.valueCitiesArea = [...new Set([...this.value.valueCitiesArea, ...allCitiesIds])];

                    },
                    uncheckAll() {
                        this.value.valueCitiesArea = [];
                    },
                    // エリア内のすべてのチェックボックスにチェックを入れるメソッド
                    checkAllInArea(index) {
                        // エリアごとのデータ
                        const area = this.town[index];

                        // エリア内の各都市のデータ
                        const citiesAreas = area.cities_areas;

                        // チェックボックスの値を更新
                        this.value.valueCitiesArea = [...new Set([...this.value.valueCitiesArea, ...citiesAreas.map(city => city.id)])];
                    },
                    uncheckAllInArea(index) {
                        // エリアごとのデータ
                        const area = this.town[index];

                        // エリア内の各都市のデータ
                        const citiesAreas = area.cities_areas;

                        // チェックボックスの値からエリア内の都市のidを取り除く
                        this.value.valueCitiesArea = this.value.valueCitiesArea.filter(id => !citiesAreas.map(city => city.id).includes(id));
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
                    'valuePrefecture': function (prefecture_id) {
                        this.loadCity(prefecture_id);
                    },
                    'value.valuePrefectureArea': function (areaID) {
                        var vm = this;
                        vm.value.valueCity = '';
                        vm.town = [];

                        if (this.$store.state.preset.api.prefecture_area && areaID) {
                            vm.isLoadingCity = true;
                            var request = axios.post(this.$store.state.preset.api.prefecture_area, {
                                id: areaID
                            });
                            request.then(function (response) {
                                var status = io.get(response, 'status');
                                var options = io.get(response, 'data');
                                if (200 === status) {
                                    vm.isAllShow = options;
                                    vm.value.valueCitiesArea = [];
                                }
                            });
                        }
                    },
                    'isAllShow': function (all_show) {
                        vm = this;
                        const prefecture_id = vm.valuePrefecture;
                        const prefecture_area_id = vm.value.valuePrefectureArea;

                        var request = axios.post(this.$store.state.preset.api.city, {
                            prefecture_id: prefecture_id,
                            prefecture_areas_id: prefecture_area_id
                        });
                        request.then(function (response) {
                            var status = io.get(response, 'status');
                            var options = io.get(response, 'data');
                            if (200 === status && options.length) {
                                vm.city = options;
                            }
                        });
                        request.finally(function () {
                            vm.isLoadingCity = false;
                        });

                    },
                    'value.valueCity': function (cityID) {
                        var vm = this;
                        vm.value.valueCitiesArea = [];
                        vm.town = [];

                        if (this.$store.state.preset.api.prefecture && cityID) {
                            vm.isLoadingCitiesArea = true;
                            var request = axios.post(this.$store.state.preset.api.cities_areas, {
                                id: cityID
                            });
                            request.then(function (response) {
                                var status = io.get(response, 'status');
                                var options = io.get(response, 'data');
                                if (200 === status && options.length) {
                                    vm.town = options;
                                } else {
                                    vm.town = null;
                                }
                            });
                            request.finally(function () {
                                vm.isLoadingCitiesArea = false;
                            });
                        }
                    },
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
                        deep: true
                    }
                }
            };

            $(document).on('vue-loaded', function (event, vm) {
                var $window = $(window);
                var $form = $('form[data-parsley]');
                var form = $form.parsley();
                var queue = window.queue;
                var store = vm.$store;
                // ------------------------------------------------------------------
                // Form Customer
                var $formcustomer = $('form[data-parsley-customer]');
                var formcustomer = $formcustomer.parsley();
                // ------------------------------------------------------------------
                form.on('form:validated', function () {

                    var validForm = form.isValid();

                    if (validForm == false) navigateValidation(validForm);
                    else {
                        var state = vm.$store.state;
                        vm.$store.commit('setLoading', true);
                        var data = {};
                        var formData = new FormData();
                        var url = io.get(state.preset, 'api.store');
                        data.cities_id = vm.value.valueCity;
                        data.cities_area_id = vm.value.valueCitiesArea;
                        formData.append('dataset', JSON.stringify(data));
                        var options = {
                            headers: {
                                'Content-Type': 'multipart/form-data'
                            }
                        };
                        queue.save = axios.post(url, formData, options); // Do the request
                        queue.save.then(function (response) {
                            vm.$store.commit('setLoading', true);
                            if (response.data) {
                                if (response.data.status == "success") {
                                    // var message = '変更を保存する場合は「上記の内容で保存する」ボタンを押してください。';
                                    // vm.$toasted.show( message, { type: 'success' });
                                    var response = response.data.desired;

                                        response.city_areas.forEach(element => {
                                            
                                        // 重複をチェックする
                                        const isDuplicate = vm.customerDesiredAreas.some(item =>
                                            item.cities_id === response.city.id &&
                                            (item.cities_area_id === (element.id != null ? element.id : null))
                                        );

                                        if(!isDuplicate) {

                                            vm.customerDesiredAreas.push({
                                                cities_id: response.city.id,
                                                city: response.city,
                                                default: false,
                                                id: -1,
                                                location: null,
                                                cities_area_id: element.id != null ? element.id : null,
                                                city_areas: element,
                                            });
                                        }
                                    });

                                    vm.value.valueCity = '';
                                    vm.value.valueCitiesArea = [];
                                    vm.value.valuePrefectureArea = '';
                                    vm.town = [];

                                } else {
                                    var message = '@lang('
                                    label.FAILED_CREATE_MESSAGE ')';
                                    vm.$toasted.show(message, {
                                        type: 'error'
                                    });
                                }
                            }
                        });
                        // Handle other response
                        queue.save.catch(function (e) {
                            console.log(e)
                        });
                        queue.save.finally(function () {
                            vm.$store.commit('setLoading', false)
                        });
                        return false;
                    }
                }).on('form:submit', function () {
                    return false
                });
                // ------------------------------------------------------------------
                // On form submit Customer
                // ------------------------------------------------------------------
                formcustomer.on('form:validated', function () {
                    var validForm = formcustomer.isValid();

                    if (vm.justLand !== true && vm.newHouse !== true && vm.secondHouse !== true) {
                        validForm = false; // if no checkbox chossen make validation false
                        vm.validatePropertyType = true;
                    }
                    if (vm.justLand === true && (vm.newHouse === true || vm.secondHouse === true)) {
                        validForm = false; // if no checkbox chossen make validation false
                        vm.validatePropertyCombi = true;
                    }

                    vm.style = validForm;
                    if (validForm == false) navigateValidation(validForm);
                    else {
                        var state = vm.$store.state;
                        vm.$store.commit('setLoadingCustomer', true);
                        var data = {};
                        var formData = new FormData();
                        var url = io.get(state.preset, 'api.customer');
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
                        data.customerPropertyType = propertyType;
                        data.minimum_price = vm.customer.minimum_price;
                        data.maximum_price = vm.customer.maximum_price;
                        data.house_price_minimum = vm.customer.house_price_minimum;
                        data.house_price_maximum = vm.customer.house_price_maximum;
                        data.minimum_land_area = vm.customer.minimum_land_area;
                        data.maximum_land_area = vm.customer.maximum_land_area;
                        data.house_surface_area_minimum = vm.customer.house_surface_area_minimum;
                        data.house_surface_area_maximum = vm.customer.house_surface_area_maximum;
                        data.customer_desired_areas = vm.customerDesiredAreas;
                        data.max_building_age = vm.customer.max_building_age;
                        formData.append('dataset', JSON.stringify(data));
                        var options = {
                            headers: {
                                'Content-Type': 'multipart/form-data'
                            }
                        };
                        queue.save = axios.post(url, formData, options); // Do the request
                        queue.save.then(function (response) {
                            vm.$store.commit('setLoadingCustomer', true);
                            if (response.data) {
                                if (response.data.status == "success") {
                                    var redirectPage = @json(route('frontend.map'));
                                    window.location.href = redirectPage;
                                } else {
                                    var message = '@lang('
                                    label.FAILED_UPDATE_MESSAGE ')';
                                    vm.$toasted.show(message, {
                                        type: 'error'
                                    });
                                }
                            }
                        });
                        // Handle other response
                        queue.save.catch(function (e) {
                            console.log(e)
                        });
                        queue.save.finally(function () {
                            vm.$store.commit('setLoadingCustomer', false)
                        });
                        return false;
                    }
                }).on('form:submit', function () {
                    return false
                });
            });
        }(jQuery, _, document, window));
    @endminify

</script>
@endpush
