<script type="text/x-template" id="generic-empty-image-placeholder-tpl">
    <img :src="noImage" v-if="type"/>
    <img :src="source" v-else/>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        Vue.component( 'ImagePlaceholder', {
            // ------------------------------------------------------------------
            template: '#generic-empty-image-placeholder-tpl',
            // ------------------------------------------------------------------

            // ------------------------------------------------------------------
            // Aavailable properties
            // ------------------------------------------------------------------
            props: {
                source: { type: String, default: @json( asset( config( 'const.image_placeholder' )))},
                noImage: { type: String, default: @json( asset( config( 'const.no_image' )))},
                type: { type: Boolean, default: false },
            },
            // ------------------------------------------------------------------
        });
    }( jQuery, _, document, window ));
@endminify </script>
