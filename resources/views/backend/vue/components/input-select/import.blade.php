<script type="text/x-template" id="generic-input-select-tpl">
    <div class="row form-group">
        <div class="col-md-3 col-lg-2 col-header">

            <!-- Required / Optional labels - Start -->
            <span v-if="required" class="bg-danger label-required">@lang('label.required')</span>
            <span v-else class="bg-success label-required">@lang('label.optional')</span>
            <!-- Required / Optional labels - End -->

            <!-- Field label - Start -->
            <strong class="field-title">@{{ label }}</strong>
            <!-- Field label - End -->

        </div>
        <div class="col-md-9 col-lg-10 col-content">
            <select class="form-control" :value="selected" @input="inputSelected" :disabled="!options.length">
                <option value=""></option>
                <option v-for="option in options" :key="option.id" :value="option.id" :selected="selected == option.id">@{{ option.label }}</option>
            </select>
        </div>
    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        Vue.component( 'InputSelect', {
            // ------------------------------------------------------------------
            template: '#generic-input-select-tpl',
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Aavailable properties
            // ------------------------------------------------------------------
            props: {
                value: { required: true },
                required: { type: Boolean, default: false },
                label: { type: String, default: '@lang('property.create.label.status')' },
                options: { type: Array, required: true }
            },
            // ------------------------------------------------------------------
            computed: {
                selected: function(){ return this.value },
            },
            // ------------------------------------------------------------------
            methods: {
                // --------------------------------------------------------------
                inputSelected: function( $event ){ 
                    // ----------------------------------------------------------
                    this.$emit( 'input', $event.target.value ); // Trigger v-model update                    
                    // ----------------------------------------------------------
                }
                // --------------------------------------------------------------
            },
            // ------------------------------------------------------------------
        });
    }( jQuery, _, document, window ));
@endminify </script>
