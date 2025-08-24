<script type="text/x-template" id="tablelike-placeholder-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0 glimmer">
        <div class="row mx-0">

            <!-- Date column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md col-lg col-xl-150px">
                <placeholder-column></placeholder-column>
            </div>
            <!-- Date column - End -->

            <!-- Customer name column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl">
                <div class="border-top d-md-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Customer name column - End -->

            <!-- Flag column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl-60px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Flag column - End -->

            <!-- Company column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md col-lg col-xl-150px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Company column - End -->

            <!-- Person in charge column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl-150px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Person in charge column - End -->

            <!-- Action type column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md col-lg col-xl-100px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Action type column - End -->

            <!-- Property Type - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-xl-100px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property Type - End -->

            <!-- Property ID column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl-80px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property ID column - End -->

            <!-- Property location column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md-6 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property location column - End -->

            <!-- Building condition column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-md col-lg col-xl-120px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Building condition column - End -->

        </div>
        <div class="border-bottom d-xl-none"></div>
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

