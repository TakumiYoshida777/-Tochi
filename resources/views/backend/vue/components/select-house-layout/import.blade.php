<script type="text/x-template" id="tablelike-select-house-layout-tpl">
    <div class="row form-group">
        <div class="col-md-3 col-lg-2 col-header">

            <!-- Required / Optional labels - Start -->
            <span v-if="required" class="bg-danger label-required">@lang('label.required')</span>
            <span v-else class="bg-success label-required">@lang('label.optional')</span>
            <!-- Required / Optional labels - End -->

            <!-- Field label - Start -->
            <strong class="field-title" :class="this.filedColor">@{{ label }}</strong>
            <!-- Field label - End -->

        </div>
        <div class="col-md-9 col-lg-10 col-content">
            <div class="row mx-n2 mt-2 mt-md-0">
                <div class="px-2 col-12 col-content">
                    <select class="form-control form-control-sm " :value="house_layout" @input="inputHouseLayout">
                        <option value=""></option>
                        <option v-for="option in this.options" :key="option.id" :value="option.id" :selected="house_layout == option.id">@{{ option.label }}</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        Vue.component( 'SelectHouseLayout', {
            // ------------------------------------------------------------------
            template: '#tablelike-select-house-layout-tpl',
            props: {
                value: Number,
                options: Array,
                direction: String,
                label: String,
                required: {type: Boolean, default: false},
            },
            // ------------------------------------------------------------------
            data: function(){
                return {
                    defaults: {
                        label: '@lang('label.perpage')'
                    }
                }
            },
            // ------------------------------------------------------------------
            computed: {
                house_layout: function(){ return this.value},
                config: function(){ return io.defaults({}, this._props, this.defaults )},
            },
            // ------------------------------------------------------------------
            methods: {
                // --------------------------------------------------------------
                inputHouseLayout: function( $event ){
                    this.$emit( 'input', io.parseInt( $event.target.value )),
                    this.$emit( 'change', $event );
                }
                // --------------------------------------------------------------
            }
            // ------------------------------------------------------------------
        });
    }( jQuery, _, document, window ));
@endminify </script>

