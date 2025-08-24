<script type="text/x-template" id="property-date-built-map-tpl">
    <div class="form-group">
        <label class="label-input" :class="map ? 'px-3' : ''">
            <span>築年数</span>
        </label>
        <div class="row align-items-center col-content" :class="map ? 'px-3' : ''">
            <div :class="isMap" class="mb-3" v-for="(data,index) in selectData">
                <label class="radiomark">
                    @{{ data.label }}
                    <input type="radio" :checked="data.value == checkedValue" :name="'select'" :key="index" :value="data.value" @input="emitCondition" :disabled="disabled">
                    <span class="radiomark-label"></span>
                </label>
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
            Vue.component('DateBuiltMap', {
                template: '#property-date-built-map-tpl',
                // ------------------------------------------------------------------
                props: {
                    customer: { type: Object, required: true },
                    map: { type: Boolean, default: false },
                    disabled: { type: Boolean, default: false },
                },
                // ------------------------------------------------------------------

                data: function() {
                    var data = {
                        selectData: [
                            { id: 1, label: '指定なし', value: 0 },
                            { id: 2, label: '3年以内', value: 3 },
                            { id: 3, label: '5年以内', value: 5 },
                            { id: 4, label: '10年以内', value: 10 },
                            { id: 5, label: '15年以内', value: 15 },
                            { id: 6, label: '20年以内', value: 20 },
                            { id: 6, label: '25年以内', value: 25 },
                            { id: 6, label: '30年以内', value: 30 },
                            { id: 6, label: '35年以内', value: 35 },
                            { id: 6, label: '40年以内', value: 40 },
                        ]
                    };
                    return data;
                },
                // ------------------------------------------------------------------
                // Computed properties
                // ------------------------------------------------------------------
                computed: {
                    checkedValue: function() { return io.parseInt( this.customer.max_building_age ) },
                    isMap: function() {
                        if (this.map) {
                            return "col-6";
                        }
                        return "col-lg-3 col-6";
                    }
                },
                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // Call to action methods
                // ------------------------------------------------------------------
                methods: {
                    // --------------------------------------------------------------
                    // This will trigger the v-model update in parent component
                    // --------------------------------------------------------------
                    emitCondition: function( $event ){
                        var condition = io.parseInt( $event.target.value );
                        this.$emit( 'input', condition );
                    },
                },
                // ------------------------------------------------------------------

                // ------------------------------------------------------------------
                // Watchers
                // ------------------------------------------------------------------
                watch: {},
            });
            // ----------------------------------------------------------------------
        }(jQuery, _, document, window));
    @endminify
</script>
