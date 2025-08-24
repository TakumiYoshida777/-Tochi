<script type="text/x-template" id="map-sidebar-filter">
    <div class>
        <a href="javascript:void(0)" class="btn-filter" @click="sidebarClose = !sidebarClose">
            <img src="{{ asset('frontend/assets/images/icons/icon_map_filter.png') }}" alt="icon-filter" class="img-filter">
            <span>条件で絞り込み</span>
        </a>
        <a href="{{ route('frontend.property.list') }}" class="btn-filter d-flex d-md-none" style="right: 1rem;left: auto;">
            <span>マップ以外で検索</span>
        </a>

        <div :class="['sidebar-left-map', {'d-none' : sidebarClose}]">
            <div class="sidebar-overlay" @click="closeSidebarFilter"></div>
            <div class="content-sidebar">
                <a href="javascript:void(0)" class="btn-icon-close" @click="closeSidebarFilter">
                    <img src="{{ asset('frontend/assets/images/icons/icon_close.png') }}" alt="icon-close">
                </a>
                <form class="form-filter" id="form-filter" action="#" data-parsley-validate="true">
                    <div class="form-group" v-if="showWarningMessage">
                        <label class="label-input px-3">
                            <span class="text-warning">条件にあう物件がありません。条件を変更して再度検索してください。</span>
                        </label>
                    </div>
                    <div class="form-group form-area" v-if="!value.isNonUser">
                        <label class="label-input px-3">
                            <i class="fas fa-square-full mr-3 text-green"></i>
                            <span>エリア</span>
                        </label>
                        <div class="row px-3 mb-2">
                            <div class="col">
                                <label class="radiomark" style="white-space:nowrap;">
                                    希望エリアを表示
                                    <input type="radio" name="selectarea" class="radio" value="favorite" v-model="selectArea" v-on:change="onChangeSelectArea"/>
                                    <span class="radiomark-label"></span>
                                </label>
                            </div>
                            <div class="col">
                                <label class="radiomark">
                                    全物件を表示
                                    <input type="radio" name="selectarea" class="radio" value="area" v-model="selectArea" v-on:change="onChangeSelectArea"/>
                                    <span class="radiomark-label"></span>
                                </label>
                            </div>
                        </div>                        
                        <div class="tab px-3 mb-4">
                            <input type="checkbox" id="chck1" v-model="chck1">
                            <label class="tab-label hide">希望エリア</label>
                            <div class="tab-content">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="label-group-town" v-if="customerDesiredAreas.length>0">
                                            <a href="javaScript:void(0);" class="link checkAll" @click="checkAll('favorite')">すべて選択</a>
                                            <a href="javaScript:void(0);" class="link uncheckAll" @click="uncheckAll('favorite')">すべて解除</a>
                                        </p>
                                    </div>
                                    <div class="col-12 input-flag" v-for="(data,index) in customerDesiredAreas">
                                        <div class="form-group">
                                            <a href="javascript:void(0)" class="form-label-flag" v-if="data.default">
                                                <i class="icon-flag fas fa-flag text-red fs-24"></i>
                                                <p type="text" class="form-control">
                                                    <label class="checkmark-custom">
                                                        @{{data.city.prefecture.name}}@{{data.city.name}}@{{data.city_areas != null ? data.city_areas.display_name :"" }}
                                                        <input type="checkbox" name="favoriteChecked" class="checkbox" :value="index" @change="onChangeFavoriteChecked(index)" v-model="data.checked" checked/>
                                                        <span class="checkmark"></span>
                                                    </label>                           
                                                </p>
                                            </a>
                                            <a href="javascript:void(0)" class="form-label-flag" v-else>
                                                <i class="icon-flag fas fa-flag text-muted fs-24"></i>
                                                <p type="text" class="form-control">
                                                    <label class="checkmark-custom">
                                                        @{{data.city.prefecture.name}}@{{data.city.name}}@{{data.city_areas != null ? data.city_areas.display_name :"" }}
                                                        <input type="checkbox" name="favoriteChecked" class="checkbox" :value="index" @change="onChangeFavoriteChecked(index)" v-model="data.checked" checked/>
                                                        <span class="checkmark"></span>
                                                    </label> 
                                                </p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="label-with-icon pt-3 justify-content-end" @click="showModal">
                                    <img src="{{ asset('frontend/assets/images/icons/icon_add_fav_area.png') }}" alt="icon-plus">
                                    <p class="text-label">お気に入りエリアを追加する</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="label-input px-3">
                            <i class="fas fa-square-full mr-3 text-red"></i>
                            <span>物件種別</span>
                        </label>
                        <div class="row align-items-center px-3" v-if="filters.validatePropertyType">
                            <label class="col parsley-required text-danger">@lang('label.select_one_property_warning')</label>
                        </div>
                        <div class="row align-items-center px-3" v-if="filters.validatePropertyCombi">
                            <label class="col parsley-required text-danger">@lang('label.invalid_property_combination')</label>
                        </div>
                        <div class="row px-3">
                            <div class="col">
                                <label class="checkmark-custom">
                                    土地
                                    <input type="checkbox" name="justLand" v-model="filters.justLand" class="checkbox" @change="checkValidCheckbox('filters.justLand')" />
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            <div class="col">
                                <label class="checkmark-custom">
                                    建売
                                    <input type="checkbox" name="newHouse" v-model="filters.newHouse" class="checkbox" @change="checkValidCheckbox('filters.newHouse')" />
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            <div class="col">
                                <label class="checkmark-custom">
                                    中古
                                    <input type="checkbox" name="secondHouse" v-model="filters.secondHouse" class="checkbox" @change="checkValidCheckbox('filters.secondHouse')" />
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="label-input px-3">
                            <img src="{{ asset('frontend/assets/images/icons/icon_budget.png') }}" alt="icon_budget" class="img-icon-label">
                            <span>予算</span>
                        </label>
                        <!-- ----------------------------- -->
                        <!-- START MINIMUM & MAXIMUM PRICE -->
                        <!-- ----------------------------- -->
                        <div class="mb-5" :class="checkJustLand ? 'd-block' : 'd-none'">
                            <label class="input-form px-3">土地金額</label>
                            <div class="row align-items-center px-3">
                                <div class="col">
                                    <select name="minimum_price" id="minimum_price" v-model="filters.minimum_price" class="form-control"
                                        data-parsley-le="#maximum_price" data-parsley-trigger="input change" @input="trigger('#maximum_price')">
                                        <option :value="0" :selected="!filters.minimum_price">下限なし</option>
                                        <option v-for="( data, index ) in listConsiderAmount" :key="data.value" :value="data.value"
                                            :selected="filters.minimum_price == data.value">@{{ data.value }}万円</option>
                                    </select>
                                    <i class="fa fa-chevron-down"></i>
                                </div>
                                <span>～</span>
                                <div class="col">
                                    <select name="maximum_price" id="maximum_price" v-model="filters.maximum_price" class="form-control"
                                        data-parsley-ge="#minimum_price" data-parsley-trigger="input change" @input="trigger('#minimum_price')">
                                        <option :value="0" :selected="!filters.maximum_price">上限なし</option>
                                        <option v-for="( data, index ) in listConsiderAmount" :key="data.id" :value="data.value"
                                            :selected="filters.maximum_price == data.value">@{{ data.value }}万円</option>
                                    </select>
                                    <i class="fa fa-chevron-down"></i>
                                </div>
                            </div>
                        </div>
                        <!-- ----------------------------- -->
                        <!-- END MINIMUM & MAXIMUM PRICE -->
                        <!-- ----------------------------- -->
                        <!-- ----------------------------- -->
                        <!-- START HOUSE MINIMUM & MAXIMUM PRICE -->
                        <!-- ----------------------------- -->
                        <div class="pt-2 mb-5" :class="checkNewHouse || checkSecondHouse ? 'd-block' : 'd-none'">
                            <label class="input-form px-3">新築建売・中古住宅金額</label>
                            <div class="row align-items-center px-3">
                                <div class="col">
                                    <select name="house_price_minimum" id="house_price_minimum" v-model="filters.house_price_minimum" class="form-control"
                                        data-parsley-le="#house_price_maximum" data-parsley-trigger="input change" @input="trigger('#house_price_maximum')">
                                        <option :value="0" :selected="!filters.house_price_minimum">下限なし</option>
                                        <option v-for="( data, index ) in listConsiderAmount" :key="data.value" :value="data.value"
                                            :selected="filters.house_price_minimum == data.value">@{{ data.value }}万円</option>
                                    </select>
                                    <i class="fa fa-chevron-down"></i>
                                </div>
                                <span>～</span>
                                <div class="col">
                                    <select name="house_price_maximum" id="house_price_maximum" v-model="filters.house_price_maximum" class="form-control"
                                        data-parsley-ge="#house_price_minimum" data-parsley-trigger="input change" @input="trigger('#house_price_minimum')">
                                        <option :value="0" :selected="!filters.house_price_maximum">上限なし</option>
                                        <option v-for="( data, index ) in listConsiderAmount" :key="data.id" :value="data.value"
                                            :selected="filters.house_price_maximum == data.value">@{{ data.value }}万円</option>
                                    </select>
                                    <i class="fa fa-chevron-down"></i>
                                </div>
                            </div>
                        </div>
                        <!-- ----------------------------- -->
                        <!-- END HOUSE MINIMUM & MAXIMUM PRICE -->
                        <!-- ----------------------------- -->
                    </div>
                    <div class="pt-2 form-group">
                        <label class="label-input px-3">
                            <img src="{{ asset('frontend/assets/images/icons/icon_prooerty_size.png') }}" alt="icon_prooerty_size" class="img-icon-label">
                            <span>面積</span>
                        </label>
                        <!-- ----------------------------- -->
                        <!-- START LAND MINIMUM & MAXIMUM AREA -->
                        <!-- ----------------------------- -->
                        <div class="mb-5">
                            <label class="input-form px-3">土地面積</label>
                            <div class="row align-items-center px-3">
                                <div class="col">
                                    <select name="minimum_land_area" id="minimum_land_area" v-model="filters.minimum_land_area" class="form-control"
                                        data-parsley-le="#maximum_land_area" data-parsley-trigger="input change" @input="trigger('#maximum_land_area')">
                                        <option :value="0" :selected="!filters.minimum_land_area">下限なし</option>
                                        <option v-for="( data, index ) in listLandArea" :key="data.id" :value="data.value"
                                            :selected="filters.minimum_land_area == data.value">@{{ data.value }}坪</option>
                                    </select>
                                    <i class="fa fa-chevron-down"></i>
                                </div>
                                <span>～</span>
                                <div class="col">
                                    <select name="maximum_land_area" id="maximum_land_area" v-model="filters.maximum_land_area" class="form-control"
                                        data-parsley-ge="#minimum_land_area" data-parsley-trigger="input change" @input="trigger('#minimum_land_area')">
                                        <option :value="0" :selected="!filters.maximum_land_area">上限なし</option>
                                        <option v-for="( data, index ) in listLandArea" :key="data.id" :value="data.value"
                                            :selected="filters.maximum_land_area == data.value">@{{ data.value }}坪</option>
                                    </select>
                                    <i class="fa fa-chevron-down"></i>
                                </div>
                            </div>
                        </div>
                        <!-- ----------------------------- -->
                        <!-- END LAND MINIMUM & MAXIMUM AREA -->
                        <!-- ----------------------------- -->
                        <!-- ----------------------------- -->
                        <!-- START HOUSE MINIMUM & MAXIMUM AREA -->
                        <!-- ----------------------------- -->
                        <div class="mb-5" :class="checkNewHouse || checkSecondHouse ? 'd-block' : 'd-none'">
                            <label class="input-form px-3">建物面積</label>
                            <div class="row align-items-center px-3">
                                <div class="col">
                                    <select name="house_surface_area_minimum" id="house_surface_area_minimum" v-model="filters.house_surface_area_minimum" class="form-control"
                                        data-parsley-le="#house_surface_area_maximum" data-parsley-trigger="input change" @input="trigger('#house_surface_area_maximum')">
                                        <option :value="0" :selected="!filters.house_surface_area_minimum">下限なし</option>
                                        <option v-for="( data, index ) in listLandArea" :key="data.id" :value="data.value"
                                            :selected="filters.house_surface_area_minimum == data.value">@{{ data.value }}坪</option>
                                    </select>
                                    <i class="fa fa-chevron-down"></i>
                                </div>
                                <span>～</span>
                                <div class="col">
                                    <select name="house_surface_area_maximum" id="house_surface_area_maximum" v-model="filters.house_surface_area_maximum" class="form-control"
                                        data-parsley-ge="#house_surface_area_minimum" data-parsley-trigger="input change" @input="trigger('#house_surface_area_minimum')">
                                        <option :value="0" :selected="!filters.house_surface_area_maximum">上限なし</option>
                                        <option v-for="( data, index ) in listLandArea" :key="data.id" :value="data.value"
                                            :selected="filters.house_surface_area_maximum == data.value">@{{ data.value }}坪</option>
                                    </select>
                                    <i class="fa fa-chevron-down"></i>
                                </div>
                            </div>
                        </div>
                        <!-- ----------------------------- -->
                        <!-- END HOUSE MINIMUM & MAXIMUM AREA -->
                        <!-- ----------------------------- -->
                    </div>
                    <!-- ----------------------------- -->
                    <!-- DATEBUILTMAP -->
                    <!-- ----------------------------- -->
                    <DateBuiltMap :customer="filters" v-model="filters.max_building_age" v-if="checkSecondHouse" :map="true"></DateBuiltMap>
                    <div class="row px-3">
                        <div class="col-12">
                            <button id="mapSearchButton" class="btn btn-primary-round btn-max-320" type="button" @click="sendFilters()">
                                <span>検索する</span>
                            </button>
                        </div>
                        <div class="col-12 d-flex justify-content-center mb-5">
                            <a href="javascript:void(0)" @click="resetFilter()" class="link-with-icon-times">
                                <img src="{{ asset('frontend/assets/images/icons/icon_reset.png') }}" alt="icon-reset">
                                <span>絞り込み条件をリセット</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <FavoritePropertyModal ref="modal" :areas="customerDesiredAreas" v-if="value" @getModal="updateFavorite" />
    </div>
</script>
<style>
    .hide {
        display: none!important;
    }

    .tab-content {
        border: none!important; 
    }

    #chck1 + label + .tab-content > .row {
        max-height: 50vh!important;
        overflow-y: auto;
    }

    .form-area .form-group .form-label-flag .icon-flag {
        display: none;
    }

    .map-page .sidebar-left-map .content-sidebar .form-filter .input-flag .form-group .form-label-flag .form-control {
        padding-left: 0.75em;
    }

</style>
<script>
    @minify
        // ----------------------------------------------------------------------
        // If access by login user
        // ----------------------------------------------------------------------
        (function($, io, document, window, undefined) {
            // ----------------------------------------------------------------------
            // Result item
            // ----------------------------------------------------------------------
            Vue.component('MapFilter', {
                // ------------------------------------------------------------------
                template: '#map-sidebar-filter',
                props: {
                    value: { type: Object, required: false },
                    filters: { type: Object, required: false },
                    options: { type: Object, required: false },
                },
                // ------------------------------------------------------------------
                data: function() {
                    // --------------------------------------------------------------
                    var data = {
                        sidebarClose: true,
                        applyCondition: false,
                        accrodion: true,

                        beforeMinPriceValue: null,
                        beforeMaxPriceValue: null,
                        beforeHouseMinPriceValue: null,
                        beforeHouseMaxPriceValue: null,
                        beforeMinLandAreaValue: null,
                        beforeMaxLandAreaValue: null,
                        beforeHouseMinLandAreaValue: null,
                        beforeHouseMaxLandAreaValue: null,
                        beforeJustLand: null,
                        beforeNewHouse: null,
                        beforeSecondHouse: null,
                        beforeBuildingAge: null,

                        selectArea: 'favorite',
                        chck1 : true,
                        chck2 : false
                    };
                    // --------------------------------------------------------------
                    return data;
                    // --------------------------------------------------------------
                },
                // ------------------------------------------------------------------
                // Computed properties
                // ------------------------------------------------------------------
                computed: {
                    // get list consider amound
                    listConsiderAmount() {
                        var amount = this.options.considerAmount;
                        return amount.map(elem => ({
                            id: elem.id,
                            value: Vue.filter('toMan')(elem.value),
                        }));
                    },
                    // get list land area
                    listLandArea() {
                        var areas = this.options.landArea;
                        return areas.map(elem => ({
                            id: elem.id,
                            value: Vue.filter('numeral')(Vue.filter('toTsubo')(elem.value), '0,0'),
                        }));
                    },
                    // customer disired areas
                    customerDesiredAreas() {
                        return this.options.customerDesiredAreas;
                    },
                    // check filter if just land is true
                    checkJustLand() {
                        if (this.filters.justLand === true || this.filters.justLand === "true") {
                            return true
                        }
                        return false;
                    },
                    // check filter if just land is true
                    checkNewHouse() {
                        if (this.filters.newHouse === true || this.filters.newHouse === "true") {
                            return true
                        }
                        return false;
                    },
                    // check filter if secondHouse is true
                    checkSecondHouse() {
                        if (this.filters.secondHouse === true || this.filters.secondHouse === "true") {
                            return true;
                        }
                        return false;
                    },
                    showWarningMessage() {
                        return this.options.countMarkerArea;
                    }
                },
                // ------------------------------------------------------------------
                // ------------------------------------------------------------------
                // Call to action methods
                // ------------------------------------------------------------------
                methods: {
                    // ------------------------------------------------------------------
                    // reset filter to initial customer value
                    // ------------------------------------------------------------------
                    resetFilter: function() {
                        var vm = this;
                        // ------------------------------------------------------------------
                        // update filter with default user price and land area value
                        // ------------------------------------------------------------------
                        vm.filters.minimum_price = vm.value.minimum_price;
                        vm.filters.maximum_price = vm.value.maximum_price;
                        vm.filters.minimum_land_area = vm.value.minimum_land_area;
                        vm.filters.maximum_land_area = vm.value.maximum_land_area;
                        vm.filters.house_price_minimum = vm.value.house_price_minimum;
                        vm.filters.house_price_maximum = vm.value.house_price_maximum;
                        vm.filters.house_surface_area_minimum = vm.value.house_surface_area_minimum;
                        vm.filters.house_surface_area_maximum = vm.value.house_surface_area_maximum;
                        vm.filters.max_building_age = vm.value.max_building_age;
                        vm.filters.justLand = vm.value.justLand;
                        vm.filters.newHouse = vm.value.newHouse;
                        vm.filters.secondHouse = vm.value.secondHouse;
                        vm.filters.validatePropertyType = false;
                        vm.filters.validatePropertyCombi = false;
                    },
                    // ------------------------------------------------------------------
                    // send function to parent method
                    // ------------------------------------------------------------------
                    sendFilters: io.debounce(function() {
                        const vm = this;
                        var $form = $('#form-filter');
                        var form = $form.parsley();
                        valid = form.validate();

                        if (vm.filters.justLand !== true && vm.filters.newHouse !== true && vm.filters.secondHouse !== true) {
                            valid = false; // if no checkbox chossen make validation false
                        }
                        if (vm.filters.justLand === true && (vm.filters.newHouse === true || vm.filters.secondHouse === true)) {
                            valid = false; // if no checkbox chossen make validation false
                        }

                        if (valid !== false && $('.parsley-errors-list.filled').length == 0) {
                            // -------------------------------------------------
                            // STORE SAVE PROPERTY TYPE
                            // -------------------------------------------------
                            const url = @json(route('api.userSetting'));
                            const data = {
                                cust_id: vm.value.id,
                                minimum_land_area: Number(vm.filters.minimum_land_area),
                                maximum_land_area: Number(vm.filters.maximum_land_area),
                                minimum_price: Number(vm.filters.minimum_price),
                                maximum_price: Number(vm.filters.maximum_price),
                                house_price_minimum: Number(vm.filters.house_price_minimum),
                                house_price_maximum: Number(vm.filters.house_price_maximum),
                                house_surface_area_minimum: Number(vm.filters.house_surface_area_minimum),
                                house_surface_area_maximum: Number(vm.filters.house_surface_area_maximum),
                                justLand: vm.filters.justLand,
                                newHouse: vm.filters.newHouse,
                                secondHouse: vm.filters.secondHouse,
                                validatePropertyType: vm.filters.validatePropertyType,
                                validatePropertyCombi: vm.filters.validatePropertyCombi,
                                max_building_age: vm.filters.max_building_age,
                            };
                            var request = axios.post(url, data);
                            request.then((response) => {
                                if (vm.value.id) {
                                    vm.filters.minimum_price = response.data.customer.minimum_price;
                                    vm.filters.maximum_price = response.data.customer.maximum_price;
                                    vm.filters.minimum_land_area = response.data.customer.minimum_land_area;
                                    vm.filters.maximum_land_area = response.data.customer.maximum_land_area;
                                    vm.filters.house_price_minimum = response.data.customer.house_price_minimum;
                                    vm.filters.house_price_maximum = response.data.customer.house_price_maximum;
                                    vm.filters.house_surface_area_minimum = response.data.customer.house_surface_area_minimum;
                                    vm.filters.house_surface_area_maximum = response.data.customer.house_surface_area_maximum;
                                    vm.filters.max_building_age = response.data.customer.max_building_age;
                                }
                            }).catch((err) => {
                                console.log(err);
                            }).finally(() => {
                                // ------------------------------------------------------------------
                                // update vue router, it will also trigger the render (in parent watcher)
                                // ------------------------------------------------------------------
                                vm.options.countMarkerArea = true;
                                vm.$emit('get-update', vm.options.countMarkerArea);
                                localStorage.setItem('mapQueryParams', new URLSearchParams(vm.filters).toString());
                                vm.sidebarClose = true;
                                vm.applyCondition = true;
                                vm.options.countMarkerArea = false;
                                // ------------------------------------------------------------------
                            });
                        }
                    }, 500),
                    // ------------------------------------------------------------------
                    // reset filter when x button or sidebar overlay is clicked
                    // ------------------------------------------------------------------
                    closeSidebarFilter: function() {
                        this.sidebarClose = !this.sidebarClose;
                    },
                    // ------------------------------------------------------------------
                    // triger when user input select box
                    // ------------------------------------------------------------------
                    trigger: function(target) {
                        $(target).trigger('input');
                    },
                    // ------------------------------------------------------------------
                    // show modal
                    // ------------------------------------------------------------------
                    showModal() {
                        var vm = this;
                        var element = vm.$refs.modal.$el;
                        $(element).modal('show');
                    },
                    // ------------------------------------------------------------------
                    // update loaction favorite
                    // ------------------------------------------------------------------
                    updateFavorite(value, type) {
                        if (type == 'remove') {
                            this.sidebarClose = false;
                            this.options.customerDesiredAreas = value;
                        } else {
                            this.sidebarClose = true;
                            this.filters.lat = value.default.lat;
                            this.filters.lng = value.default.lng;
                            this.options.countMarkerArea = true;
                            this.$emit('get-update', this.options.countMarkerArea);
                            this.options.countMarkerArea = false;
                        }
                    },

                    checkValidCheckbox: function (str) {

                        var vm = this;

                        if (vm.filters.justLand !== true && vm.filters.newHouse !== true && vm.filters.secondHouse !== true) {
                            vm.filters.validatePropertyType = true;
                        } else {
                            vm.filters.validatePropertyType = false;
                        }
                        if ((vm.filters.justLand === true) && (vm.filters.newHouse === true || vm.filters.secondHouse === true)) {
                            vm.filters.validatePropertyCombi = true;
                        } else {
                            vm.filters.validatePropertyCombi = false;
                        }
                    },

                    onChangeSelectArea:function(value) {
                        var vm = this;

                        if(vm.selectArea == 'favorite') {
                            vm.chck1 = true;
                            vm.chck2 = false;
                            vm.selectArea = 'favorite';
                            vm.options.targetArea = vm.options.customerDesiredAreas;
                            
                            // FavoritePropertyModal コンポーネントの ref を取得
                            const favoriteModal = this.$refs.modal;

                            // マーカー描画
                            this.options.countMarkerArea = true;
                            this.$emit('get-update', this.options.countMarkerArea);
                            this.options.countMarkerArea = false;
                            
                        } else if(vm.selectArea == 'area') {
                            vm.chck1 = false;
                            vm.chck2 = true;

                            // マーカー描画
                            this.options.countMarkerArea = true;
                            this.$emit('get-update', this.options.countMarkerArea);
                            this.options.countMarkerArea = false;
                        }
                    },
                    
                    onChangeFavoriteChecked: function(index) {
                        var vm = this;

                        // マーカー描画
                        this.options.countMarkerArea = true;
                        this.$emit('get-update', this.options.countMarkerArea);
                        this.options.countMarkerArea = false;                    
                    },
                    // エリア内のすべてのチェックボックスにチェックを入れるメソッド
                    checkAll(type) {
                        var vm = this;
                        if(type=='favorite') {
                            vm.options.customerDesiredAreas.forEach(item => {
                                item.checked = true;
                            });

                            // マーカー描画
                            this.options.countMarkerArea = true;
                            this.$emit('get-update', this.options.countMarkerArea);
                            this.options.countMarkerArea = false;

                        }
                    },
                    uncheckAll(type) {
                        var vm = this;

                        if(type=='favorite') {
                            vm.options.customerDesiredAreas.forEach(item => {
                                item.checked = false;
                            });

                            // マーカー描画
                            this.options.countMarkerArea = true;
                            this.$emit('get-update', this.options.countMarkerArea);
                            this.options.countMarkerArea = false;

                        }
                    },
                },
                created: function () {
                    var vm = this;

                    vm.filters.justLand = false;
                    vm.filters.newHouse = false;
                    vm.filters.secondHouse = false;

                    if(localStorage.getItem('justLand')==null && localStorage.getItem('newHouse')==null && localStorage.getItem('secondHouse')==null) {
                        vm.filters.justLand = true;
                        vm.filters.newHouse = false;
                        vm.filters.secondHouse = false;
                    }

                    if (localStorage.getItem('justLand')) {
                        vm.filters.justLand = true;
                    }

                    if (localStorage.getItem('newHouse')) {
                        vm.filters.newHouse = true;
                    }

                    if (localStorage.getItem('secondHouse')) {
                        vm.filters.secondHouse = true;
                    }

                    vm.checkValidCheckbox();
                },
                mounted() {
                    var vm = this;
                    // エリア選択の初期値を設定する
                    if(vm.value.isNonUser) {
                        vm.selectArea = 'area';
                        vm.chck1 = false;
                        vm.chck2 = true;
                    } else {
                        // FavoritePropertyModal コンポーネントの ref を取得
                        const favoriteModal = this.$refs.modal;

                        // FavoritePropertyModal の save() 関数を呼び出す
                        favoriteModal.save();
                    }
                },
                // ------------------------------------------------------------------
                // Wacthers
                // ------------------------------------------------------------------
                watch: {
                    sidebarClose: function(value) {
                        var vm = this;
                        var $form = $('#form-filter');
                        $form.parsley().reset();
                        var query = io.mapValues(vm.$route.query, function(value) {
                            value = io.trim(io.lowerCase(value));
                            if ('false' == value) return false;
                            if ('true' == value) return true;
                            return value;
                        });
                        if (!value) {
                            vm.applyCondition = false;
                            vm.beforeMinPriceValue = vm.filters.minimum_price;
                            vm.beforeMaxPriceValue = vm.filters.maximum_price;
                            vm.beforeHouseMinPriceValue = vm.filters.house_price_minimum;
                            vm.beforeHouseMaxPriceValue = vm.filters.house_price_maximum;
                            vm.beforeMinLandAreaValue = vm.filters.minimum_land_area;
                            vm.beforeMaxLandAreaValue = vm.filters.maximum_land_area;
                            vm.beforeHouseMinLandAreaValue = vm.filters.house_surface_area_minimum;
                            vm.beforeHouseMaxLandAreaValue = vm.filters.house_surface_area_maximum;
                            vm.beforeJustLand = vm.filters.justLand;
                            vm.beforeNewHouse = vm.filters.newHouse;
                            vm.beforeSecondHouse = vm.filters.secondHouse;
                            vm.beforeBuildingAge = vm.filters.max_building_age;
                        } else {
                            if (!vm.applyCondition) {
                                vm.filters.minimum_price = vm.beforeMinPriceValue;
                                vm.filters.maximum_price = vm.beforeMaxPriceValue;
                                vm.filters.house_price_minimum = vm.beforeHouseMinPriceValue;
                                vm.filters.house_price_maximum = vm.beforeHouseMaxPriceValue;
                                vm.filters.minimum_land_area = vm.beforeMinLandAreaValue;
                                vm.filters.maximum_land_area = vm.beforeMaxLandAreaValue;
                                vm.filters.house_surface_area_minimum = vm.beforeHouseMinLandAreaValue;
                                vm.filters.house_surface_area_maximum = vm.beforeHouseMaxLandAreaValue;
                                vm.filters.justLand = vm.beforeJustLand;
                                vm.filters.newHouse = vm.beforeNewHouse;
                                vm.filters.secondHouse = vm.beforeSecondHouse;
                                vm.filters.max_building_age = vm.beforeBuildingAge;
                            } else {
                                vm.beforeMinPriceValue = vm.$route.query.minimum_price;
                                vm.beforeMaxPriceValue = vm.$route.query.maximum_price;
                                vm.beforeHouseMinPriceValue = vm.$route.query.house_price_minimum;
                                vm.beforeHouseMaxPriceValue = vm.$route.query.house_price_maximum;
                                vm.beforeMinLandAreaValue = vm.$route.query.minimum_land_area;
                                vm.beforeMaxLandAreaValue = vm.$route.query.maximum_land_area;
                                vm.beforeHouseMinLandAreaValue = vm.$route.query.house_surface_area_minimum;
                                vm.beforeHouseMaxLandAreaValue = vm.$route.query.house_surface_area_maximum;
                                vm.beforeJustLand = vm.$route.query.justLand;
                                vm.beforeNewHouse = vm.$route.query.newHouse;
                                vm.beforeSecondHouse = vm.$route.query.secondHouse;
                                vm.beforeBuildingAge = vm.$route.query.max_building_age;
                            }
                        }
                    },
                }
            });
        }(jQuery, _, document, window));
    @endminify
</script>
