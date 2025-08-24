<script type="text/x-template" id="tablelike-placeholder-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0 glimmer">
        <div class="row mx-0">

            <!-- Flag column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-80px">
                <placeholder-column></placeholder-column>
            </div>
            <!-- Flag column - End -->

            <!-- Customer name column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-150px">
                <div class="border-top d-lg-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Customer name column - End -->

            <!-- Company column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-150px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Company column - End -->

            <!-- In charge staff column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-150px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- In charge staff  column - End -->

            <!-- Registration date and time column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-150px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Registration date and time  column - End -->

            <!-- Last use date column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-120px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Last use date column - End -->

            <!-- Favorite property number column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Favorite property number  column - End -->

            <!-- Property number checked recent 2 weeks column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property number checked recent 2 weeks column - End -->

            <!-- Active status column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-12 col-xl-90px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Active status column - End -->

           <!-- Company edit button - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-70px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Company edit button - End -->  

            <!-- Company user button - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-6 col-xl-70px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Company user button - End -->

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

