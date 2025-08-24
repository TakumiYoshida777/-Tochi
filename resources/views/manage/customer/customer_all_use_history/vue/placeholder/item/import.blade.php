<script type="text/x-template" id="tablelike-placeholder-item-tpl">
    <div class="tablelike-item border-top border-right mt-2 mt-lg-0 glimmer">
        <div class="row mx-0">

            <!-- Date column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-250px col-xl-150px">
                <placeholder-column></placeholder-column>
            </div>
            <!-- Date column - End -->

            <!-- Customer name - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-150px">
                <div class="border-top d-lg-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Customer name - End -->

            <!-- Flag button - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-210px col-xl-60px">
                <div class="border-top d-lg-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Flag button - End -->

            <div class="col-12 d-xl-none"></div>

            <!-- In charge staff column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-180px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- In charge staff  column - End -->

            <div class="col-12 d-xl-none"></div>

            <!-- Action type - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-180px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Action type - Start -->

            <!-- Property ID - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-210px col-xl-60px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property ID - End -->

            <div class="col-12 d-xl-none"></div>

            <!-- Property location - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property location - End -->

            <!-- Building condition - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-210px col-xl-150px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Building condition - End -->

        </div>
        <div class="border-bottom d-lg-none"></div>
    </div>
</script>

<script> @minify
    (function( $, io, document, window, undefined ){
        // ----------------------------------------------------------------------
        // Result placeholder
        // ----------------------------------------------------------------------
        Vue.component( 'PlaceholderItem', {
            // ------------------------------------------------------------------
            props: [ 'value', 'index' ],
            template: '#tablelike-placeholder-item-tpl',
            // ------------------------------------------------------------------
            data: function(){ return {}},
            // ------------------------------------------------------------------
        });
        // ----------------------------------------------------------------------
    }( jQuery, _, document, window ));
@endminify </script>

