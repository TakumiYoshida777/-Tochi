<script type="text/x-template" id="favorite-property-asset-modal-tpl">
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header" style="border-bottom: none; background-color: #f5f2e9;">
                    <h5 class="modal-title" id="exampleModalLabel">検索対象の市区町村を選択してください</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="background-color: #f5f2e9;">
                    <div class="form-setting-map">
                        <div class="row">
                            <div class="col-12 col-lg-6 input-flag" v-for="(data,index) in customerDesiredAreas">
                                <div class="form-group">
                                    <a href="javascript:void(0)" class="form-label-flag" @click="addFavorite(index)" v-if="data.default">
                                        <i class="icon-flag fas fa-flag text-red fs-24"></i>
                                        <p type="text" class="form-control">@{{ data.city.prefecture.name }}@{{ data.city.name }}@{{ data.city_areas != null ? data.city_areas.display_name : "" }}</p>
                                    </a>
                                    <a href="javascript:void(0)" class="form-label-flag" @click="addFavorite(index)" v-else>
                                        <i class="icon-flag fas fa-flag text-muted fs-24"></i>
                                        <p type="text" class="form-control">@{{ data.city.prefecture.name }}@{{ data.city.name }}@{{ data.city_areas != null ? data.city_areas.display_name : "" }}</p>
                                    </a>
                                    <a v-if="!data.default" href="javascript:void(0)" class="btn-minus" @click="remove(index)">
                                        <i class="icon-flag fas fa-minus-circle fs-24 text-muted"></i>
                                    </a>
                                    <a v-else class="btn-minus">
                                        <span style="width: 24px" class="d-block"></span>
                                    </a>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="content-area-fav">
                                    <div class="label-with-icon">
                                        <img src="{{ asset('frontend/assets/images/icons/icon_add_fav_area.png') }}" alt="icon-plus">
                                        <p class="text-label">希望エリア(宮城県内)を追加する</p>
                                    </div>
                                    <div class="form-area-fav">
                                        <form class="form-setting-map" id="form-setting-map" data-parsley-validate="true">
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
                                                        <select name="city" class="form-control mb-28" v-model="value.valueCity" :disabled="!value.valuePrefectureArea" required data-parsley-required-message="未選択の項目があります。" v-if="!isLoadingCity">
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

                                                <div class="row px-3 parent" v-if="town.length > 0">
                                                    <div class="col-12">
                                                        <p class="label-group-town mb-3">
                                                            <a href="javaScript:void(0);" class="link checkAll" @click="checkAll">すべての地域を選択</a>
                                                            <a href="javaScript:void(0);" class="link uncheckAll" @click="uncheckAll">すべての地域を解除</a>
                                                        </p>
                                                    </div>
                                                    <div class="col-12 parent" v-for="(area,index) in town" :key="index">
                                                        <p class="label-group-town mb-3 font-weight-bold check-flex" v-if="area.cities_areas.length > 0">
                                                            @{{area.group_character}}
                                                            <a href="javaScript:void(0);" class="link checkAll area" @click="checkAllInArea(index)">すべて選択</a>
                                                            <a href="javaScript:void(0);" class="link uncheckAll area" @click="uncheckAllInArea(index)">すべて解除</a>
                                                        </p>
                                                        <div class="form-group row" v-if="area.cities_areas.length > 0">

                                                            <div class="col-lg-3 col-6 mb-2" v-for="(data_cities,index) in area.cities_areas" :key="index">
                                                                <label class="checkmark-custom font-weight-bold">
                                                                    @{{data_cities.display_name}}
                                                                    <input type="checkbox" :value="data_cities.id" :id="data_cities.id" v-model="value.valueCitiesArea"
                                                                        class="checkbox"/>
                                                                    <span class="checkmark"></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6 col-lg-4 mx-auto px-lg-0 pt-3 pt-lg-4">
                                                    <button type="button" class="btn btn-primary-round btn-alternate" :class="isLoading ? 'is-loading' : ''" :disabled="isDisabled" @click="submit()">
                                                        <span class="innerset">
                                                            <span class="interface">追加して検索する</span>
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
                {{-- <div class="modal-footer" style="border-top: none; background-color: #f5f2e9;">
                    <button class="btn btn-property" type="button" @click="save()">検索</button>
                </div> --}}
            </div>
        </div>
    </div>
</script>
<style>
    .checkAll, .uncheckAll {
        display: inline-block;
        font-weight: 400;
        text-decoration: underline;
    }

    .check-flex {
        display: flex;
        align-items: flex-end;
    }

    .checkAll.area, .uncheckAll.area {
        font-size: 90%!important;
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
@include('frontend.vue.button-action.import')
<script>
    @minify
        (function($, io, document, window, undefined) {
            // ----------------------------------------------------------------------
            // Result item
            // ----------------------------------------------------------------------
            Vue.component('FavoritePropertyModal', {
                template: '#favorite-property-asset-modal-tpl',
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
                            valueCitiesArea: [],
                        },
                        idDesired: [],
                        isLoadingCity: false,
                        isLoadingCitiesArea: false,
                        isLoadingPrefectureArea: false,
                        isMethodCalled : false,
                        isLoading: false,
                    };
                    return data;
                },
                // ------------------------------------------------------------------
                // Computed properties
                // ------------------------------------------------------------------
                computed: {
                    customerDesiredAreas() {
                        return this.customerAreas;
                    },
                    isDisabled() {
                        return this.value.valueCity == '' ? true : false;
                    }
                },
                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // Call to action methods
                // ------------------------------------------------------------------
                methods: {
                    addFavorite: function(index) {
                        if (this.customerAreas[index].default) {
                            return;
                        }

                        for (var i = 0; i < this.customerAreas.length; i++) {
                            this.customerAreas[i].default = false;
                            if (i == index) {
                                this.customerAreas[i].default = true;
                            }
                        }
                    },
                    remove: function(index) {
                        vm = this;
                        if (vm.customerAreas[index].default) {
                            return;
                        }
                        if (!confirm("希望エリアを削除しますか？")) {
                            return;
                        }

                        var arr = vm.customerAreas;
                        const filteredItems = arr.slice(0, index).concat(arr.slice(index + 1, arr
                            .length));
                        vm.idDesired.push(vm.customerAreas[index].id);
                        vm.customerAreas = filteredItems;
                        vm.$emit('getModalProperty', vm.customerAreas, 'remove');
                    },
                    loadCity: function(prefecture_id) {
                        var vm = this;
                        if (!prefecture_id) {
                            vm.value.valueCity = '';
                            vm.value.valueCitiesArea = [];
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
                        var $form = $('#form-setting-map');
                        var form = $form.parsley();
                        valid = form.validate();
                        var vm = this;
                        if (valid !== false && $('.parsley-errors-list.filled').length == 0) {
                            vm.isLoading = true;
                            var url = vm.api.store;
                            var data = {};
                            var formData = new FormData();
                            data.cities_id = vm.value.valueCity;
                            data.cities_area_id = vm.value.valueCitiesArea;
                            formData.append( 'dataset', JSON.stringify( data ));
                            var request = axios.post(url, formData);
                            request.then(function(response) {
                                if (response.data) {
                                    if (response.data.status == "success") {
                                        // var message = '変更を保存する場合は「上記の内容で保存する」ボタンを押してください。';
                                        // vm.$toasted.show(message, {
                                        //     type: 'success'
                                        // });
                                        var response = response.data.desired;
                                        console.log(response);
                                        response.city_areas.forEach((element, index) => {
                                            // 重複をチェックする
                                            const isDuplicate = vm.customerDesiredAreas.some(item =>
                                                item.cities_id === response.city.id &&
                                                (item.cities_area_id === (element.id != null ? element.id : null))
                                            );
                                            if(!isDuplicate) {
                                                vm.customerDesiredAreas.push({
                                                    cities_id :  response.city.id,
                                                    city :  response.city,
                                                    default : false,
                                                    id : response.id[index],
                                                    location : null,
                                                    cities_area_id : element.id != null ? element.id : null,
                                                    city_areas : element,
                                                    checked: true,
                                                });
                                            }
                                        });

                                        vm.value.valueCity = '';
                                        vm.value.valueCitiesArea = [];
                                        vm.value.valuePrefectureArea = '';
                                        vm.town = [];

                                        $(vm.$el).modal('hide');
                                        vm.$emit('getModal', array, 'change');

                                    } else {
                                        var message = '@lang('label.FAILED_CREATE_MESSAGE ')';
                                        vm.$toasted.show(message, {
                                            type: 'error'
                                        });
                                    }
                                }
                            });
                            request.catch( function(e){ console.log( e )});
                            request.finally( function(){ vm.isLoading = false; });

                        }
                    },
                    save() {
                        vm = this;
                        vm.isLoading = true;
                        var data = {};
                        var formData = new FormData();
                        var url = vm.api.storeArea;
                        var selectedAreas = vm.customerAreas.filter(item => item.checked);
                        // console.log(selectedAreas);
                        data.customerAreas = vm.customerAreas;
                        formData.append('dataset', JSON.stringify(data));
                        var request = axios.post(url, formData);
                        request.then( function( response ){
                            if( response.data ){
                                if(response.data.status == "success"){
                                    var array = {};
                                    array.customerAreas = selectedAreas;
                                    array.default = response.data.data;
                                    array.cities = selectedAreas.map(e => e.cities_id);
                                    array.cityAreas = selectedAreas.map(e => e.cities_area_id);
                                    $(vm.$el).modal('hide');
                                    vm.$emit('getModalProperty', array, 'change');
                                } else {
                                    var message = '@lang('label.FAILED_UPDATE_MESSAGE')';
                                    vm.$toasted.show( message, { type: 'error' });
                                }
                            }
                        });
                        request.catch( function(e){ console.log( e )});
                        request.finally( function(){ vm.isLoading = false; });

                        var query = {};
                        // ------------------------------------------------------------------
                        var cityAreas = vm.areas.map(e => e.city_areas ? e.city_areas.id : null );
                        var cities = vm.areas.map(e => e.city ? e.city.id : null);
                        var prefecture_areas = vm.areas.map(e => e.pArea ? e.pArea.id : null);
                        // ------------------------------------------------------------------
                        query.cities = cities;
                        query.cityAreas = cityAreas;
                        query.pArea = prefecture_areas;
                        // ------------------------------------------------------------------
                        $(vm.$el).modal('hide');
                        // ------------------------------------------------------------------
                        vm.$emit('getModalProperty', query, 'query');
                        // ------------------------------------------------------------------
                        vm.isLoading = false;
                    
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
                    }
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
                        this.value.valueCitiesArea = [];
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
                        vm.town = [];

                        if (vm.api.prefecture_area && areaID) {
                            vm.isLoadingCity = true;
                            var request = axios.post(vm.api.prefecture_area, {
                                id: areaID
                            });
                            request.then(function(response) {
                                var status = io.get(response, 'status');
                                var options = io.get(response, 'data');
                                if (200 === status) {
                                    vm.is_all_show = options;
                                    vm.value.valueCitiesArea = [];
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
                        vm.value.valueCitiesArea = [];
                        vm.town = [];

                        if (vm.api.prefecture && cityID) {
                            vm.isLoadingCitiesArea = true;
                            var request = axios.post(vm.api.cities_areas, {
                                id: cityID
                            });
                            request.then(function(response) {
                                var status = io.get(response, 'status');
                                var options = io.get(response, 'data');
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
