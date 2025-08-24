<script type="text/x-template" id="generic-input-checkbox-tpl">    
    <div class="form-group">
        <!-- <label class="checkmark-custom">
            @{{ label }}
            <input type="checkbox" @input="inputSelected" :id="field" :value="value" class="checkbox" :checked="checked">
            <span class="checkmark"></span>
        </label> -->
        <label class="checkmark-custom">
            @{{ label }}            
            <input type="checkbox" :checked="value == true" :value="value" :id="name" :name="name" @input="$emit( 'input', $event.target.checked )"
            :true-value="true" :false-value="false" :required="required" class="checkbox"/>
            <span class="checkmark"></span>
        </label>
    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        Vue.component( 'InputCheckBox', {
            // ------------------------------------------------------------------
            template: '#generic-input-checkbox-tpl',            
            // ------------------------------------------------------------------
            // Available properties
            // ------------------------------------------------------------------
            props: {
                value: { required: true },
                name: { type: String, required: true },
                label: { type: String, required: true },
                required: { type: Boolean, default: false }
            },
        });
    }( jQuery, _, document, window ));
@endminify </script>
