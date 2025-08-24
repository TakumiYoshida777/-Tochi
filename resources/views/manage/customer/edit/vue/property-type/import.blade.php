<script type="text/x-template" id="property-type-tpl">
    <div class="row form-group">
        <div class="col-md-3 col-lg-2 col-header">
            <span v-if="required" class="bg-danger label-required">@lang('label.required')</span>
            <span v-else class="bg-success label-required">@lang('label.optional')</span>
            <!-- Required / Optional labels - End -->

            <!-- Field label - Start -->
            <strong class="field-title">@{{ label }}</strong>
            <!-- Field label - End -->
        </div>
        <div class="col-md-9 col-lg-10 col-content">
            <div class="icheckbox row mx-n2 mt-2 pl-2 mt-md-0">
                <div class="icheck-cyan mr-2 col-3" v-for="(option,index) in options" :key="option.id" :class="'order-'+index">
                    <input type="checkbox" :value="option.id" :id="option.label" name="checkbox" @input="emitCondition" :required="true"
                     :checked="getChecked(option.id)"/>
                    <label :for="option.label" class="mr-5">@{{option.label}}</label>
                </div>
            </div>
        </div>
    </div>

</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        Vue.component( 'PropertyType', {
            // ------------------------------------------------------------------
            template: '#property-type-tpl',
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Aavailable properties
            // ------------------------------------------------------------------
            props: {
                value: { type: Array, required: true },
                required: { type: Boolean, default: false },
                label: {required: true},
                options: { type: Array, required: true }
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Computed properties
            // ------------------------------------------------------------------
            computed: {},
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            methods: {
                // --------------------------------------------------------------
                // This will trigger the v-model update in parent component
                // --------------------------------------------------------------
                emitCondition: function( $event ){
                    this.$emit( 'input', Number($event.target.value) );
                    // ----------------------------------------------------------
                },
                getChecked: function(id) {
                    if(this.value.includes(id)){
                        return true;
                    } else {
                        return false;
                    }
                },
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------
        });
    }( jQuery, _, document, window ));
@endminify </script>
