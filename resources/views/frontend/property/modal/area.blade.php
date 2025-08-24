<script type="text/x-template" id="area-property-asset-modal-tpl">
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header" style="border-bottom: none; background-color: #f5f2e9;">
                    <h5 class="modal-title" id="exampleModalLabel">検索対象の市区町村を選んでください</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="background-color: #f5f2e9;">
                    <div class="form-setting-map">
                        <div class="row">
                            <div class="col-12 col-lg-6 input-flag" v-for="(data,index) in areas">
                                <div class="form-group">
                                    <a href="javascript:void(0)" class="form-label">
                                        <p type="text" class="form-control">@{{ data.pArea ? data.pArea.display_name : null }} @{{ data.prefecture ? data.prefecture.name : null }} @{{ data.city ? '-' + data.city.name : null }} @{{ data.city_areas ? '-' : '' }} @{{ data.city_areas != null ? data.city_areas.display_name : "" }}</p>
                                    </a>
                                    <a href="javascript:void(0)" class="btn-minus" @click="remove(index)">
                                        <i class="icon-flag fas fa-minus-circle fs-24 text-muted"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="content-area-fav">
                                    <div class="label-with-icon">
                                        <img src="{{ asset('frontend/assets/images/icons/icon_add_fav_area.png') }}" alt="icon-plus">
                                        <p class="text-label">対象エリア(宮城県内)を追加</p>
                                    </div>
                                    <div class="form-area-fav">
                                        <form class="form-setting-map" id="form-setting-area" data-parsley-validate="true">
                                            <div class="row">
                                                <div class="col-12 col-md mb-5 mb-lg-5 hide">
                                                    <div class="select-required">
                                                        <select name="prefectures" class="form-control" v-model="valuePrefecture" required data-parsley-required-message="未選択の項目があります。" disabled>
                                                            <option value="" :selected="valuePrefecture">宮城県</option>
                                                            <option v-for="(data,index) in prefectures" :key="data.id" :value="data.id" >@{{ data.name }}</option>
                                                        </select>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-md mb-5 mb-lg-5">
                                                    <div class="select-required">
                                                        <select name="prefecture_area" class="form-control mb-28" v-model="value.valuePrefectureArea" required data-parsley-required-message="未選択の項目があります。" v-if="!isLoadingPrefectureArea">
                                                            <option value="" class="d-none">選択してください</option>
                                                            <option v-for="(data,index) in prefecture_area" :key="data.id" :value="data.id">@{{ data.display_name }}</option>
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
                                                </div>

                                                <div class="col-12 col-md mb-5 mb-lg-5">
                                                    <div class="select-required">
                                                        <select name="city" class="form-control mb-28" v-model="value.valueCity" :disabled="!value.valuePrefectureArea"  v-if="!isLoadingCity">
                                                            <option v-if="value.valuePrefectureArea" value="all">全域</option>
                                                            <option v-if="value.valuePrefectureArea" value="" class="d-none">選択してください</option>
                                                            <optgroup v-for="(data,index) in city" v-if="data.cities.length > 0" :key="data.id" :label="data.group_character">
                                                                <option v-for="(data_city,index) in data.cities" :value="data_city.id" :key="data_city.id">@{{ data_city.name }}</option>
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
                                                </div>
                                                <div class="col-12 col-md mb-5 mb-lg-5">
                                                    <div class="select-required">
                                                        <select name="town" class="form-control mb-28" v-model="value.valueCitiesArea" :disabled="!value.valueCity || !value.valuePrefectureArea" data-parsley-required-message="未選択の項目があります。" v-if="!isLoadingCitiesArea">
                                                            <option v-if="value.valueCity" value="all">全域</option>
                                                            <option v-if="value.valuePrefectureArea" value="" class="d-none">選択してください</option>
                                                            <optgroup v-for="(data,index) in town" v-if="data.cities_areas.length > 0" :label="data.group_character">
                                                                <option v-for="(data_cities,index) in data.cities_areas" :value="data_cities.id">@{{ data_cities.display_name }}</option>
                                                            </optgroup>

                                                        </select>
                                                        <p class="form-control text-center" style="padding: 0.75rem 1rem;height: auto;" v-if="isLoadingCitiesArea">
                                                            <span class="innerset">
                                                                <span class="interface">
                                                                    <i class="fal fa-spin fa-cog fs-24"></i>
                                                                </span>
                                                            </span>
                                                        </p>
                                                        <i class="fa fa-chevron-down"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6 col-lg-4 mx-auto px-lg-0 pt-3 pt-lg-4">
                                                    <button type="button" class="btn btn-primary-round btn-alternate" :class="isLoading ? 'is-loading' : ''"  :disabled="addArea" @click="submit()">
                                                        <span class="innerset">
                                                            <span class="interface">追加</span>
                                                            <span class="interface">
                                                                <i class="fal fa-spin fa-cog"></i>
                                                            </span>
                                                        </span>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: none; background-color: #f5f2e9;">
                    <div class="d-flex align-items-end flex-column">
                        <button class="btn btn-property" type="button" @click="save()">検索</button>
                        <p class="text-red">*追加してから検索してください</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</script>
<style>
    .hide {
        display: none;
    }
</style>
@include('frontend.vue.button-action.import')
<script>
    @minify
        (function($, io, document, window, undefined) {
            // ----------------------------------------------------------------------
            // Result item
            // ----------------------------------------------------------------------
            Vue.component('AreaPropertyModal', {
                template: '#area-property-asset-modal-tpl',
                // ------------------------------------------------------------------
                props: {
                    // ------------------------------------------------------------------
                    // VALUE CUSTOMER AREA
                    // ------------------------------------------------------------------
                    areas: {
                        type: Array,
                        required: false
                    },
                },
                // ------------------------------------------------------------------

                data: function() {
                    var data = {
                        api: {
                            prefecture: @json(route('api.location.prefecture')),
                            prefecture_areas: @json(route('api.location.prefecture_areas')),
                            prefecture_area: @json(route('api.location.prefecture_area')),
                            city: @json(route('api.location.city')),
                            town: @json(route('api.location.town')),
                            cities_areas: @json(route('api.location.cities_areas')),
                            store: @json( route( 'frontend.search_settings.store')),
                            storeArea: @json(route('frontend.search_settings.desired_area')),
                        },
                        customerAreas: this.areas,
                        prefectures: [],
                        prefecture_area: [],
                        is_all_show: [],
                        valuePrefecture: 4,
                        city: [],
                        town: [],
                        value: {
                            valuePrefectureArea: '',
                            valueCity: '',
                            valueCitiesArea: ''
                        },
                        idDesired: [],
                        isLoadingCity: false,
                        isLoadingCitiesArea: false,
                        isLoadingPrefectureArea: false,

                        isLoading: false,
                        isPrefectureAll: false,
                        isCityAll: false,
                        prefectureAreaAllId: 41000,
                    };
                    return data;
                },
                // ------------------------------------------------------------------
                // Computed properties
                // ------------------------------------------------------------------
                computed: {
                    isDisabled() {
                        return this.value.valueCity == '' ? true : false;
                    },
                    addArea(){
                        const exist = this.areas.find((obj => function(){
                            if(obj.pArea){
                                return obj.pArea.id === this.value.valuePrefectureArea
                            } else {
                                return false;
                            }
                        }));
                        if(this.value.valuePrefectureArea === this.prefectureAreaAllId && this.value.valueCity === ''){
                            return true;
                        } else if(this.value.valuePrefectureArea === this.prefectureAreaAllId && this.value.valueCity === 'all'){
                            return true;
                        }
                        else if(this.value.valuePrefectureArea === this.prefectureAreaAllId && this.value.valueCity === 'all' && this.value.valueCitiesArea === 'all'){
                            return true;
                        }
                        else {
                            return false;
                        }
                    }
                },
                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // Call to action methods
                // ------------------------------------------------------------------
                methods: {
                    remove: function(index) {
                        // ------------------------------------------------------------------
                        vm = this;
                        // ------------------------------------------------------------------
                        var arr = vm.areas;
                        const filteredItems = arr.slice(0, index).concat(arr.slice(index + 1, arr.length));
                        // ------------------------------------------------------------------
                        vm.customerAreas = filteredItems;
                        // ------------------------------------------------------------------
                        vm.$emit('getModalArea', vm.customerAreas, 'remove');
                        // ------------------------------------------------------------------
                    },
                    loadCity: function(prefecture_id) {
                        var vm = this;
                        if (!prefecture_id) {
                            vm.value.valueCity = '';
                            vm.value.valueCitiesArea = '';
                            vm.isLoadingCity = false;
                            vm.isLoadingCitiesArea = false;
                        } else {
                            if (vm.api.prefecture && prefecture_id) {
                                vm.isLoadingPrefectureArea = true;
                                var request = axios.post(vm.api.prefecture_areas, {
                                    id: prefecture_id
                                });
                                request.then(function(response) {
                                    var status = io.get(response, 'status');
                                    var options = io.get(response, 'data');
                                    if (200 === status && options.length) {
                                        vm.prefecture_area = options;
                                    }
                                });
                                request.finally(function() {
                                    vm.isLoadingPrefectureArea = false;
                                });
                            }
                        }
                    },
                    submit() {
                        var $form = $('#form-setting-area');
                        var form = $form.parsley();
                        valid = form.validate();
                        var vm = this;
                        if (valid !== false && $('.parsley-errors-list.filled').length == 0) {
                            vm.isLoading = true;

                            var arr = {};
                            io.forEach(vm.prefectures, function(value) {
                                if (value.id == vm.valuePrefecture) {
                                    arr.prefecture = value;
                                }
                            });

                            if(vm.value.valuePrefectureArea && vm.value.valuePrefectureArea !== vm.prefectureAreaAllId && !vm.value.valueCity && !vm.value.valueCitiesArea ){
                                io.forEach(vm.prefecture_area, function(value) {
                                    if (value.id == vm.value.valuePrefectureArea) {
                                        arr.pArea = value;
                                    }
                                });
                            } else if(vm.value.valuePrefectureArea !== vm.prefectureAreaAllId && vm.value.valueCity === 'all'){
                                io.forEach(vm.prefecture_area, function(value) {
                                    if (value.id == vm.value.valuePrefectureArea) {
                                        arr.pArea = value;
                                    }
                                });
                            }

                            if (vm.value.valueCity && vm.value.valueCity !== 'all' && vm.value.valueCitiesArea === 'all') {
                                io.forEach(vm.city, function(item) {
                                    io.forEach(item.cities, function(value) {
                                        if (value.id == vm.value.valueCity) {
                                            arr.city = value;
                                        }
                                    });
                                });
                            } else if(vm.value.valueCity && vm.value.valueCitiesArea === ''){
                                io.forEach(vm.city, function(item) {
                                    io.forEach(item.cities, function(value) {
                                        if (value.id == vm.value.valueCity) {
                                            arr.city = value;
                                        }
                                    });
                                });
                            }

                            if (vm.value.valueCitiesArea && vm.value.valueCitiesArea !== 'all') {
                                io.forEach(vm.town, function(item) {
                                    io.forEach(item.cities_areas, function(value) {
                                        if (value.id == vm.value.valueCitiesArea) {
                                            arr.city_areas = value;
                                        }
                                    });
                                });
                            }

                            // 重複チェック
                            var isDuplicate = vm.areas.some(item => {
                                return (
                                    item.prefecture.id === arr.prefecture.id &&
                                    (arr.pArea ? item.pArea.id === arr.pArea.id : !item.pArea) &&
                                    (arr.city ? item.city.id === arr.city.id : !item.city) &&
                                    (arr.city_areas ? item.city_areas.id === arr.city_areas.id : !item.city_areas)
                                );
                            });

                            if(!isDuplicate) {
                                vm.areas.push(arr);
                            }

                            // チェックボックス用のフラグを追加
                            vm.areas = vm.areas.map(area => ({ ...area, checked: true }));

                            vm.$emit('getModalArea', vm.areas, 'update');

                            vm.value.valueCity = '';
                            vm.value.valueCitiesArea = '';
                            vm.value.valuePrefectureArea = '';

                            vm.isLoading = false;
                        }
                    },
                    save() {
                        vm = this;
                        // ------------------------------------------------------------------
                        vm.isLoading = true;
                        var query = {};
                        var selectedAreas = vm.areas.filter(item => item.checked);
                        // ------------------------------------------------------------------
                        var cityAreas = selectedAreas.map(e => e.city_areas ? e.city_areas.id : null );
                        var cities = selectedAreas.map(e => e.city ? e.city.id : null);
                        var prefecture_areas = selectedAreas.map(e => e.pArea ? e.pArea.id : null);
                        // ------------------------------------------------------------------
                        query.cities = cities;
                        query.cityAreas = cityAreas;
                        query.pArea = prefecture_areas;
                        // ------------------------------------------------------------------
                        $(vm.$el).modal('hide');
                        // ------------------------------------------------------------------
                        vm.$emit('getModalArea', query, 'query');
                        // ------------------------------------------------------------------
                        vm.isLoading = false;
                    },

                },
                // ------------------------------------------------------------------
                mounted() {
                    // ------------------------------------------------------------------
                    // LOAD PREFECTURE
                    // ------------------------------------------------------------------
                    if (this.api.prefecture) {
                        var vm = this;
                        var request = axios.post(this.api.prefecture);
                        request.then(function(response) {
                            var status = io.get(response, 'status');
                            var prefectures = io.get(response, 'data');
                            if (200 === status && prefectures.length) {
                                vm.prefectures.length = 0;
                                io.each(prefectures, function(prefecture) {
                                    vm.prefectures.push(prefecture);
                                })
                            }
                        });
                    };
                    // ------------------------------------------------------------------
                    // LOAD CITY
                    // ------------------------------------------------------------------
                    this.loadCity(4);
                    // ------------------------------------------------------------------
                    // RESET VALUE WHEN MODAL CLOSE
                    // ------------------------------------------------------------------
                    $(this.$el).on('hidden.bs.modal', () => {
                        this.value.valueCity = '';
                        this.value.valueCitiesArea = '';
                        this.value.valuePrefectureArea = '';
                        this.save();
                    });
                },
                // ------------------------------------------------------------------
                // Watchers
                // ------------------------------------------------------------------
                watch: {
                    'value.valuePrefectureArea': function(areaID) {
                        var vm = this;
                        vm.value.valueCity = '';

                        if (vm.api.prefecture_area && areaID) {
                            vm.isLoadingCity = true;
                            var request = axios.post(vm.api.prefecture_area, {
                                id: areaID
                            });
                            request.then(async function(response) {
                                var status = await io.get(response, 'status');
                                var options = await io.get(response, 'data');
                                if (200 === status) {
                                    vm.is_all_show = options;
                                    vm.value.valueCitiesArea = '';
                                }

                            });
                        }
                    },
                    'is_all_show': function(all_show) {
                        vm = this;
                        const prefecture_id = vm.valuePrefecture;
                        const prefecture_area_id = vm.value.valuePrefectureArea;

                        var request = axios.post(vm.api.city, {
                            prefecture_id: prefecture_id,
                            prefecture_areas_id: prefecture_area_id
                        });
                        request.then(function(response) {
                            var status = io.get(response, 'status');
                            var options = io.get(response, 'data');
                            if (200 === status && options.length) {
                                vm.city = options;
                            }
                        });
                        request.finally(function() {
                            vm.isLoadingCity = false;
                        });
                    },
                    'value.valueCity': function(cityID) {
                        var vm = this;
                        vm.value.valueCitiesArea = '';

                        if (vm.api.prefecture && cityID) {
                            vm.isLoadingCitiesArea = true;
                            // handle get city area where not all
                            if(vm.value.valueCity && vm.value.valueCity !== 'all'){
                                var request = axios.post(vm.api.cities_areas, {
                                    id: cityID,
                                });
                            // handle get city area where all also pass prefecture area id
                            } else if(vm.value.valueCity === 'all'){
                                var request = axios.post(vm.api.cities_areas, {
                                    id: cityID,
                                    pArea: vm.value.valuePrefectureArea
                                });
                            }
                            request.then(async function(response) {
                                var status = await io.get(response, 'status');
                                var options = await io.get(response, 'data');
                                if (200 === status && options.length) {
                                    vm.town = options;
                                } else {
                                    vm.town = null;
                                }
                            });
                            request.finally(function() {
                                vm.isLoadingCitiesArea = false;
                            });
                        }
                    },
                },
            });
            // ----------------------------------------------------------------------
        }(jQuery, _, document, window));
    @endminify
</script>
