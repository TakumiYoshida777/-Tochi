<script type="text/x-template" id="generic-input-date-tpl">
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
            <date-picker :value="value" :type="type" class="w-100" input-class="form-control" :input-class="inputSize" 
                :format="format" valueType="format" @input="onInput">
            </date-picker>            
        </div>
    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        Vue.component( 'InputDate', {
            // ------------------------------------------------------------------
            template: '#generic-input-date-tpl',
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Aavailable properties
            // ------------------------------------------------------------------
            props: {
                value: { required: true },
                id: { type: String, default: null },
                type: { type: String, default: 'date' },
                format: { type: String, default: 'YYYY-MM-DD' },
                required: { type: Boolean, default: false },
                label: { type: String, default: 'Label' },
                size: { type: String, default: 'md' },
                filedColor:{ type:String , default:'text-black' }
            },
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            computed: {
                // --------------------------------------------------------------
                // Input size
                // --------------------------------------------------------------
                inputSize: function(){
                    var size = io.toLower( io.trim( this.size ));
                    if( !size || 'md' == size ) return null;
                    return 'form-control-' +size;
                }
                // --------------------------------------------------------------
            },
            methods: {
                onInput: function(e){
                    this.$emit('input', e);
                }
            }
            // ------------------------------------------------------------------
        });
    }( jQuery, _, document, window ));
@endminify </script>
