<script type="text/x-template" id="property-asset-modal-tpl">
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">管理者に報告</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <form name="form-modal" :id="formID" data-parsley-validate="true">
                    <div class="row form-group">
                        <div class="col-md-4 col-lg-4 col-header mb-2">
                            <strong class="field-title">いずれか１つはチェック※複数チェック可能</strong>
                        </div>
                        <div class="col-md-8 col-lg-8 col-content">
                            <div class="col-12" v-for="(data,index) in selectData">
                                <label class="radio-custom-modal">
                                    @{{data.text}}
                                    <input type="radio" :name="'select'" :key="index" :value="data.value" v-model="item.select" required>
                                    <span class="label-radio-modal"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row form-group" v-if="other">
                        <div class="col-md-4 col-lg-4 col-header mb-2">
                            <strong class="field-title">その他</strong>
                        </div>
                        <div class="col-md-8 col-lg-8 col-content">
                            <input id="other" type="text" name="other" v-model="item.other" class="form-control" 
                                required
                                data-parsley-maxlength="200" 
                                data-parsley-validate-maxlength-message="200 文字以下のみ有効です"
                                data-parsley-trigger="keyup focusout">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-4 col-lg-4 col-header mb-2">
                            <strong class="field-title">自分のメールアドレス</strong>
                        </div>
                        <div class="col-md-8 col-lg-8 col-content">
                            <input id="email" type="email" name="email" v-model="item.email" placeholder="rei@yahoo.co.jp" class="form-control" 
                            data-parsley-maxlength="200"
                            data-parsley-validate-type-message="メールアドレスの書式のみ有効です"
                            data-parsley-validate-maxlength-message="200 文字以下のみ有効です" data-parsley-trigger="keyup focusout">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-property" data-dismiss="modal">キャンセル</button>
              <button type="submit" class="btn btn-property" @click="submit()">管理者に送信</button>
            </div>
          </div>
        </div>
      </div>
</script>
<script>
    @minify
        (function($, io, document, window, undefined) {
            // ----------------------------------------------------------------------
            // Result item
            // ----------------------------------------------------------------------
            Vue.component('PropertyModal', {
                template: '#property-asset-modal-tpl',
                // ------------------------------------------------------------------
                props: {
                    keyIndex: { type: Number },
                    property: { type: Object, required: true },
                },
                // ------------------------------------------------------------------

                data: function() {
                    var data = {
                        selectData: [
                            { id: 1, text: '同一の物件が重複', value: '同一の物件が重複' },
                            { id: 2, text: '物件が販売していない（契約済、取りやめ等）', value: '物件が販売していない（契約済、取りやめ等）' },
                            { id: 3, text: '金額が異なっている', value: '金額が異なっている' },
                            { id: 4, text: '物件情報が異なっている（面積、中古の場合は築年数など）', value: '物件情報が異なっている（面積、中古の場合は築年数など）' },
                            { id: 5, text: '公開されているが非公開となっている', value: '公開されているが非公開となっている' },
                            { id: 6, text: 'その他', value: 'その他' },
                        ],
                        item: {
                            select: null,
                            other: null,
                            email: @json($email),
                            propertyID: this.property.id,
                            propertyUrl: this.property.url.frontend_view,
                            propertyLocation: this.property.location,
                        }
                    };
                    return data;
                },
                // ------------------------------------------------------------------
                // Computed properties
                // ------------------------------------------------------------------
                computed: {
                    other() {
                        if (this.item.select == "その他") {
                            return true;
                        }
                        return false;
                    },
                    formID() {
                        return 'form-modal-' + this.keyIndex;
                    },
                    // Min and max value
                    price: function(){ 
                        var min = io.get( this.property, 'minimum_price' );
                        var max = io.get( this.property, 'maximum_price' );
                        if (min === null && max === null) {
                            return "-";
                        } else {
                            if (min === null) {
                                let minPrice = Vue.filter('numeral')(Vue.filter('toMan')(max), '0,0.[00]');
                                return minPrice + "万円";
                            }
                            if (max === null) {
                                let maxPrice = Vue.filter('numeral')(Vue.filter('toMan')(min), '0,0.[00]');
                                return maxPrice + "万円";
                            }
                            if (min !== null && max !== null) {
                                return minPrice + "~" + maxPrice;
                            }
                        }
                    },
                    land: function(){ 
                        var min = io.get( this.property, 'minimum_land_area' );
                        var max = io.get( this.property, 'maximum_land_area' );
                        if (min === null && max === null) {
                            return "-";
                        } else {
                            if (min === null) {
                                let minPrice = Vue.filter('numeral')(max, '0,0.[00]');
                                let minPriceTsubo = Vue.filter('numeral')(Vue.filter('toTsubo')(max), '0,0.[00]');
                                let allMixPrice = minPrice + "㎡" + "("+ minPriceTsubo +"坪)";
                                return allMixPrice;
                            }
                            if (max === null) {
                                let maxPrice = Vue.filter('numeral')(min, '0,0.[00]');
                                let maxPriceTsubo = Vue.filter('numeral')(Vue.filter('toTsubo')(min), '0,0.[00]');
                                let allMinPrice = maxPrice + "㎡" + "("+ maxPriceTsubo +"坪)";
                                return allMinPrice;
                            }
                            if (min !== null && max !== null) {
                                return allMinPrice + "~" + allMixPrice;
                            }
                        }
                    },
                },
                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // Call to action methods
                // ------------------------------------------------------------------
                methods: {
                    submit: function(e) {
                        // ----------------------------------------------------------
                        let vm = this; let valid = true;
                        // ----------------------------------------------------------
                        var $form = $('#'+vm.formID);
                        var form = $form.parsley();
                        valid = form.validate();
                        // ----------------------------------------------------------
                        // Set validation using parsley
                        // ----------------------------------------------------------
                        if(valid !== false && $('.parsley-errors-list.filled').length == 0) {
                            var url = @json(route('api.send.email'));
                                vm.item.propertyPrice = vm.price;
                                vm.item.propertyLand = vm.land;
                                var request = axios.post( url, vm.item );
                                request.then( function( response ){
                                    if (response.data.status == 'success') {
                                        var message = 'ご報告ありがとうございます。';
                                        vm.$toasted.show( message, { type: 'success' });
                                        $(vm.$el).modal('hide');
                                        vm.item.select = null;
                                        vm.item.other = null;                                     
                                    } else {
                                        var message = '@lang('label.FAILED_UPDATE_MESSAGE')';
                                        vm.$toasted.show( message, { type: 'error' });
                                    }
                                });
                                // Handle other response
                                request.catch( function(e){ console.log( e )});
                                request.finally( function(){ vm.$store.commit( 'setLoading', false ) });
                        } 
                    },
                },
                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // Watchers
                // ------------------------------------------------------------------
                watch: {
                    item: {
                        handler(val){
                            let vm = this;
                            var $form = $('#'+vm.formID);
                            $form.parsley().refresh();
                        },
                        deep: true
                    }
                },
            });
            // ----------------------------------------------------------------------
        }(jQuery, _, document, window));
    @endminify
</script>
