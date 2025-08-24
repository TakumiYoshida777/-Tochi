<script type="text/x-template" id="tablelike-placeholder-item-tpl">
    <div class="tablelike-item border-top border-right mt-3 mt-xl-0 glimmer">
        <div class="row mx-0">

            <!-- updated_at column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-150px">
                <placeholder-column></placeholder-column>
            </div>
            <!-- updated_at column - End -->

            <!-- Building condition column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-120px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Building condition column - End -->

            <!-- property id column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-100px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- property id column - End -->

            <!-- Location column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Location column - End -->

            <!-- Separator on medium layout - Start -->
            <div class="col-12 d-xl-none"></div>
            <!-- Separator on medium layout - End -->

            <!-- Selling Price column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-80px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Selling Price column - End -->

            <!-- Land Area column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-80px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Land Area column - End -->

            <!-- Building condition column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg col-xl-80px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Building condition column - End -->

            <!-- Property Status column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-xl-90px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property Status column - End -->

            <!-- Property Building Age column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-12 col-xl-70px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property Photo column - Start -->

            <!-- Property Flyer column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-12 col-xl-80px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property Flyer column - Start -->

            <!-- Property Flyer column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-12 col-xl-80px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property Flyer column - Start -->
            
            <!-- Property Flyer column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-12 col-xl-90px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Property Flyer column - Start -->

            <!-- Control column - Start -->
            <div class="px-0 d-flex flex-column border-left col-12 col-lg-12 col-xl-50px">
                <div class="border-top d-xl-none"></div>
                <placeholder-column></placeholder-column>
            </div>
            <!-- Control column - End -->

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

